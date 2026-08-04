<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationAmountOption;
use App\Models\PaymentTransaction;
use App\Models\RecurrenceOption;
use App\Services\CybersourceRestClient;
use App\Services\DonationNotificationService;
use App\Support\AppSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $donation = $this->currentDonation($request);

        if ($request->boolean('nueva') || ($donation && $this->donationIsLocked($donation))) {
            $request->session()->forget('donation_id');
            $donation = null;
        }

        return view('welcome', [
            'donation' => $donation,
            'amountOptions' => DonationAmountOption::ordered()->get(),
            'recurrenceOptions' => RecurrenceOption::ordered()->get(),
        ]);
    }

    public function checkout(Request $request, CybersourceRestClient $cybersource)
    {
        $donation = $this->currentDonation($request);

        if (! $donation || ! $this->isCompleteForCheckout($donation)) {
            return redirect()
                ->route('donations.index')
                ->with('checkout_error', 'Completa el formulario antes de continuar al pago.');
        }

        return view('checkout', [
            'donation' => $donation,
            'durationLabel' => $this->durationLabel($donation->donation_duration),
            'savedCards' => $this->savedPaymentMethods($donation, $cybersource),
            'cybersourceConfigured' => $this->cybersourceIsConfigured(),
            'cybersourceEnvironment' => $this->cybersourceEnvironment(),
            'cybersourceFlexUrl' => AppSettings::flexLibraryUrl(),
            'cybersourceUnifiedCheckoutUrl' => AppSettings::unifiedCheckoutLibraryUrl(),
            'cybersourceCheckoutFlow' => $this->cybersourceCheckoutFlow(),
            'countries' => $this->countries(),
            'bankTransferInstructions' => $this->bankTransferInstructions(),
        ]);
    }

    public function thankYou(Request $request)
    {
        $donation = $this->currentDonation($request);

        if (! $donation) {
            return redirect()
                ->route('donations.index')
                ->with('checkout_error', 'No encontramos una donación para mostrar el resumen.');
        }

        $transaction = PaymentTransaction::query()
            ->where('donation_id', $donation->id)
            ->whereNotIn('provider', ['cybersource_tokenization'])
            ->latest('id')
            ->first();

        return view('thank-you', [
            'donation' => $donation,
            'transaction' => $transaction,
            'durationLabel' => $this->durationLabel($donation->donation_duration),
            'countryName' => $this->countries()[$donation->billing_country ?: 'GT'] ?? ($donation->billing_country ?: 'Guatemala'),
            'bankTransferInstructions' => $this->bankTransferInstructions(),
            'cancelRecurringUrl' => $this->publicRecurringCancelUrl($donation),
        ]);
    }

    public function customDonationLink(Request $request, string $token)
    {
        $donation = Donation::query()
            ->where('custom_token', $token)
            ->first();

        if (! $donation || $this->donationIsLocked($donation)) {
            return redirect()
                ->route('donations.index', ['nueva' => 1])
                ->with('checkout_error', 'Este enlace de donación personalizada ya no está disponible.');
        }

        $request->session()->put('donation_id', $donation->id);

        return redirect()->route('donations.checkout');
    }

    public function cancelRecurringCharges(Request $request, Donation $donation)
    {
        if ($donation->donation_type !== 'monthly' || $donation->donation_duration !== 'until_cancelled') {
            return view('recurring-cancelled', [
                'title' => 'No hay cobros automáticos',
                'message' => 'Esta donación no tiene cobros automáticos hasta cancelar disponibles para cancelar desde este enlace.',
            ]);
        }

        if ($donation->recurring_status === 'cancelled') {
            return view('recurring-cancelled', [
                'title' => 'Cobros automáticos ya cancelados',
                'message' => 'Los cobros automáticos de esta donación ya estaban cancelados.',
            ]);
        }

        $previousStatus = $donation->recurring_status ?: 'Sin agenda';

        $donation->forceFill([
            'recurring_status' => 'cancelled',
            'next_recurring_charge_at' => null,
            'recurring_retry_at' => null,
            'recurring_last_error' => null,
        ])->save();

        $transaction = PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'donor_recurring_cancel',
            'environment' => 'public',
            'status' => 'cancelled',
            'decision' => 'DONOR_RECURRING_CANCEL',
            'transaction_id' => null,
            'reference_code' => 'DONOR-CAN-' . $donation->id . '-' . now()->format('YmdHis'),
            'amount' => 0,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Recurrencia cancelada por el donante desde enlace firmado. Estado anterior: ' . $previousStatus,
            'request_payload' => [
                'previous_recurring_status' => $previousStatus,
                'new_recurring_status' => 'cancelled',
                'ip' => $request->ip(),
            ],
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        return view('recurring-cancelled', [
            'title' => 'Cobros automáticos cancelados',
            'message' => 'Tu recurrencia fue cancelada correctamente. No se realizarán nuevos cobros automáticos para esta donación.',
        ]);
    }

    public function captureContext(Request $request, CybersourceRestClient $cybersource): JsonResponse
    {
        $donation = $this->currentDonation($request);

        if (! $donation || ! $this->isCompleteForCheckout($donation)) {
            return response()->json([
                'message' => 'Completa el formulario antes de continuar al pago.',
            ], 422);
        }

        if (! $this->cybersourceIsConfigured()) {
            return response()->json([
                'message' => 'CyberSource no tiene credenciales configuradas para este entorno.',
            ], 422);
        }

        $response = $cybersource->post('/microform/v2/sessions', [
            'targetOrigins' => [$this->cybersourceTargetOrigin()],
            'clientVersion' => 'v2',
            'allowedCardNetworks' => ['VISA', 'MASTERCARD'],
            'allowedPaymentTypes' => ['CARD'],
            'country' => $donation->billing_country ?: 'GT',
            'locale' => 'es_GT',
            'captureMandate' => [
                'billingType' => 'FULL',
                'requestEmail' => false,
                'requestPhone' => false,
                'requestShipping' => false,
                'showAcceptedNetworkIcons' => true,
            ],
        ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'No se pudo iniciar el formulario seguro de tarjeta.',
                'cybersource' => $response->json() ?: $response->body(),
            ], 422);
        }

        $body = trim($response->body());
        $json = $response->json();
        $captureContext = is_array($json) ? ($json['captureContext'] ?? $json['capture_context'] ?? $body) : $body;

        return response()->json([
            'captureContext' => $captureContext,
            'clientLibrary' => $this->microformClientLibrary($captureContext),
        ]);
    }

    public function unifiedCaptureContext(Request $request, CybersourceRestClient $cybersource): JsonResponse
    {
        $donation = $this->currentDonation($request);

        if (! $donation || ! $this->isCompleteForCheckout($donation)) {
            return response()->json([
                'message' => 'Completa el formulario antes de continuar al pago.',
            ], 422);
        }

        if (! $this->cybersourceIsConfigured()) {
            return response()->json([
                'message' => 'CyberSource no tiene credenciales configuradas para Unified Checkout.',
            ], 422);
        }

        $data = $this->validateCheckoutBilling($request, $donation);
        $this->ensurePaymentMethodConsent($donation, $data);
        $this->persistCheckoutBilling($donation, $data);
        $savePaymentMethod = $this->shouldSavePaymentMethod($donation, $data);

        $response = $cybersource->postJwt('/up/v1/capture-contexts', $this->unifiedCaptureContextPayload($donation, $savePaymentMethod));

        if ($response->failed()) {
            $responsePayload = $this->cybersourceResponsePayload($response);

            return response()->json([
                'message' => $this->cybersourceCaptureContextErrorMessage($responsePayload, $response->status()),
                'cybersource' => $responsePayload,
            ], 422);
        }

        $captureContext = trim($response->body());

        return response()->json([
            'captureContext' => $captureContext,
            'clientLibrary' => $this->microformClientLibrary($captureContext)
                ?: AppSettings::unifiedCheckoutLibraryUrl(),
        ]);
    }

    public function pay(Request $request, CybersourceRestClient $cybersource)
    {
        $donation = $this->currentDonation($request);

        if (! $donation || ! $this->isCompleteForCheckout($donation)) {
            return redirect()
                ->route('donations.index')
                ->with('checkout_error', 'Completa el formulario antes de continuar al pago.');
        }

        $paymentMethod = $this->checkoutPaymentMethod($request, $donation);
        $checkoutFlow = $this->cybersourceCheckoutFlow();
        $usesSavedCard = $paymentMethod === 'card' && filled($request->input('saved_payment_instrument_id'));
        $requiresTransientToken = $paymentMethod === 'card' && ! $usesSavedCard && in_array($checkoutFlow, ['flex', 'unified_checkout'], true);

        $data = $this->validateCheckoutBilling($request, $donation, $requiresTransientToken);
        $this->persistCheckoutBilling($donation, $data);
        $savedCard = $usesSavedCard ? $this->savedPaymentMethodFor($donation, $data['saved_payment_instrument_id'] ?? null) : null;

        if ($usesSavedCard && ! $savedCard) {
            return Redirect::route('donations.checkout')
                ->with('payment_error', 'La tarjeta guardada seleccionada no está disponible para este donante.');
        }

        $this->ensurePaymentMethodConsent($donation, $data, (bool) $savedCard);

        if ($paymentMethod === 'bank_transfer') {
            return $this->processBankTransferPayment($donation);
        }

        if (! $this->cybersourceIsConfigured()) {
            return Redirect::route('donations.checkout')
                ->with('payment_error', 'CyberSource aún no tiene credenciales configuradas.');
        }

        if ($checkoutFlow === 'secure_acceptance') {
            return $this->beginSecureAcceptanceCheckout($donation);
        }

        $paymentEndpoint = $this->cybersourcePaymentEndpoint();
        $savePaymentMethod = $savedCard ? false : $this->shouldSavePaymentMethod($donation, $data);
        $paymentPayload = $savedCard
            ? $this->savedCardPaymentPayload($donation, $savedCard, $data['saved_card_cvv'] ?? null)
            : $this->paymentPayload($donation, $data['transient_token'], $savePaymentMethod);
        $response = $cybersource->post($paymentEndpoint, $paymentPayload);
        $responsePayload = $this->cybersourceResponsePayload($response);
        $responsePayload['_payment_endpoint'] = $paymentEndpoint;
        $status = $response->successful() ? 'approved' : 'failed';
        $decision = data_get($responsePayload, 'status') ?: data_get($responsePayload, 'decision');
        $responseMessage = $response->successful()
            ? 'Pago aprobado por CyberSource.'
            : $this->cybersourceErrorMessage($responsePayload);
        $recurringTokenData = $this->cybersourceRecurringTokenData($responsePayload);

        $transaction = PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cybersource',
            'environment' => $this->cybersourceEnvironment(),
            'status' => $status,
            'decision' => $decision,
            'transaction_id' => data_get($responsePayload, 'id'),
            'reference_code' => data_get($paymentPayload, 'clientReferenceInformation.code'),
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => data_get($responsePayload, 'processorInformation.responseCode'),
            'response_message' => $responseMessage,
            'request_payload' => $this->redactPaymentPayload($paymentPayload),
            'response_payload' => $responsePayload,
            'processed_at' => now(),
        ]);

        $donationUpdate = [
            'status' => $response->successful() ? 'paid' : 'payment_failed',
        ];

        if ($response->successful() && $savePaymentMethod && ! $this->hasRecurringTokenIds($recurringTokenData)) {
            $recurringTokenData = $this->createRecurringPaymentMethodToken($donation, $data['transient_token'], $cybersource);
        }

        if ($response->successful() && $savedCard) {
            $recurringTokenData = $this->tokenDataFromSavedCard($savedCard);
        }

        if ($response->successful() && $recurringTokenData !== []) {
            $donationUpdate = array_merge($donationUpdate, $recurringTokenData, [
                'cybersource_tokenized_at' => now(),
            ]);
        }

        $donation->forceFill($donationUpdate)->save();

        if ($response->successful()) {
            $this->activateRecurringSchedule($donation, $this->recurringTokenizationError($donation));
            app(DonationNotificationService::class)->sendInitialDonationNotifications($donation->fresh(), $transaction);
        }

        if ($response->failed()) {
            return Redirect::route('donations.checkout')
                ->with('payment_error', $responseMessage);
        }

        return Redirect::route('donations.thank-you')
            ->with('payment_notice', 'Pago procesado correctamente. Transacción: ' . data_get($responsePayload, 'id'));
    }

    public function prepareSecureAcceptance(Request $request): JsonResponse
    {
        $donation = $this->currentDonation($request);

        if (! $donation || ! $this->isCompleteForCheckout($donation)) {
            return response()->json([
                'message' => 'Completa el formulario antes de continuar al pago.',
            ], 422);
        }

        if (! $this->cybersourceIsConfigured()) {
            return response()->json([
                'message' => 'Visa Secure Acceptance aún no tiene credenciales configuradas.',
            ], 422);
        }

        $data = $this->validateCheckoutBilling($request, $donation);
        $this->persistCheckoutBilling($donation, $data);
        $fields = $this->secureAcceptanceFields($donation, [
            'card_type',
            'card_number',
            'card_expiry_date',
            'card_cvn',
        ]);

        $transaction = PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cybersource_secure_acceptance',
            'environment' => $this->cybersourceEnvironment(),
            'status' => 'prepared',
            'decision' => null,
            'transaction_id' => null,
            'reference_code' => $fields['reference_number'],
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Formulario embebido preparado para Visa Secure Acceptance.',
            'request_payload' => $this->redactSecureAcceptancePayload($fields),
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        return response()->json([
            'endpoint' => $this->secureAcceptanceEndpoint(),
            'fields' => $fields,
        ]);
    }

    public function secureAcceptanceResponse(Request $request)
    {
        $payload = $request->all();
        $donation = $this->donationFromSecureAcceptanceResponse($payload) ?? $this->currentDonation($request);
        $isSignatureValid = $this->secureAcceptanceSignatureIsValid($payload);

        if ($donation) {
            $request->session()->put('donation_id', $donation->id);
        }

        if (! $donation) {
            if ($request->boolean('frame')) {
                return view('secure-acceptance-result', [
                    'status' => 'failed',
                    'message' => 'No pudimos relacionar la respuesta de pago con una donación.',
                ]);
            }

            return Redirect::route('donations.index')
                ->with('checkout_error', 'No pudimos relacionar la respuesta de pago con una donación.');
        }

        $decision = data_get($payload, 'decision');
        $isCancelled = $request->boolean('cancelled') || strtoupper((string) $decision) === 'CANCEL';
        $status = $isCancelled ? 'cancelled' : $this->secureAcceptanceTransactionStatus($decision, $isSignatureValid);
        $message = $isCancelled ? 'El pago fue cancelado.' : $this->secureAcceptanceResponseMessage($payload, $isSignatureValid);

        $transaction = PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cybersource_secure_acceptance',
            'environment' => $this->cybersourceEnvironment(),
            'status' => $status,
            'decision' => $decision,
            'transaction_id' => data_get($payload, 'transaction_id') ?: data_get($payload, 'request_id'),
            'reference_code' => data_get($payload, 'req_reference_number') ?: data_get($payload, 'reference_number'),
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => data_get($payload, 'reason_code') ?: data_get($payload, 'auth_response'),
            'response_message' => $message,
            'request_payload' => null,
            'response_payload' => $this->redactSecureAcceptancePayload($payload),
            'processed_at' => now(),
        ]);

        $donation->forceFill([
            'status' => $status === 'approved' ? 'paid' : 'payment_failed',
        ])->save();

        if ($status === 'approved') {
            app(DonationNotificationService::class)->sendInitialDonationNotifications($donation->fresh(), $transaction);
        }

        if ($request->boolean('frame')) {
            return view('secure-acceptance-result', [
                'status' => $status,
                'message' => $message,
            ]);
        }

        if ($status !== 'approved') {
            return Redirect::route('donations.checkout')
                ->with('payment_error', $message);
        }

        return Redirect::route('donations.thank-you')
            ->with('payment_notice', 'Pago procesado correctamente. Transacción: ' . (data_get($payload, 'transaction_id') ?: data_get($payload, 'request_id')));
    }

    public function save(Request $request): JsonResponse
    {
        $data = Validator::make($request->all(), [
            'step' => ['required', 'integer', 'between:1,3'],
            'status' => ['nullable', 'in:draft,pending_payment'],
            'validate_step' => ['nullable', 'boolean'],
            'validation_step' => ['nullable', 'integer', 'between:1,3'],
            'donation_type' => ['nullable', 'in:single,monthly'],
            'donation_duration' => ['nullable', 'in:' . RecurrenceOption::ordered()->pluck('key')->implode(',')],
            'amount' => ['nullable', 'numeric', 'min:1', 'max:999999.99'],
            'first_name' => ['nullable', 'string', 'max:120'],
            'first_last_name' => ['nullable', 'string', 'max:120'],
            'second_last_name' => ['nullable', 'string', 'max:120'],
            'nit' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'billing_country' => ['nullable', 'string', 'size:2'],
            'billing_department' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ])->validate();

        $shouldValidateStep = (bool) ($data['validate_step'] ?? false);
        $validationStep = (int) ($data['validation_step'] ?? $data['step']);

        if ($shouldValidateStep && $validationStep >= 1 && (empty($data['donation_type']) || empty($data['amount']))) {
            throw ValidationException::withMessages([
                'amount' => 'Selecciona un monto válido para continuar.',
            ]);
        }

        if (
            $shouldValidateStep
            && $validationStep >= 1
            && ($data['donation_type'] ?? null) === 'monthly'
            && empty($data['donation_duration'])
        ) {
            throw ValidationException::withMessages([
                'donation_duration' => 'Selecciona por cuántos meses quieres donar.',
            ]);
        }

        if ($shouldValidateStep && $validationStep >= 2) {
            $requiredFields = [
                'first_name' => 'Ingresa tu nombre.',
                'first_last_name' => 'Ingresa tu primer apellido.',
                'second_last_name' => 'Ingresa tu segundo apellido.',
                'nit' => 'Ingresa tu NIT o CF.',
                'email' => 'Ingresa un correo válido.',
                'phone' => 'Ingresa tu teléfono.',
                'address' => 'Ingresa tu dirección.',
                'city' => 'Ingresa tu ciudad.',
                'postal_code' => 'Ingresa tu código postal.',
            ];

            $messages = [];

            foreach ($requiredFields as $field => $message) {
                if (empty($data[$field])) {
                    $messages[$field] = $message;
                }
            }

            if ($messages !== []) {
                throw ValidationException::withMessages($messages);
            }
        }

        $donation = $this->currentDonation($request);

        if (! $donation || $this->donationIsLocked($donation)) {
            $donation = new Donation([
                'session_id' => $request->session()->getId(),
            ]);
        }

        $donation->fill([
            'status' => $data['status'] ?? 'draft',
            'current_step' => $data['step'],
            'donation_type' => $data['donation_type'] ?? $donation->donation_type ?? 'single',
            'donation_duration' => ($data['donation_type'] ?? $donation->donation_type) === 'monthly'
                ? ($data['donation_duration'] ?? $donation->donation_duration ?? 'until_cancelled')
                : null,
            'amount' => $data['amount'] ?? $donation->amount ?? 50,
            'first_name' => $data['first_name'] ?? $donation->first_name,
            'first_last_name' => $data['first_last_name'] ?? $donation->first_last_name,
            'second_last_name' => $data['second_last_name'] ?? $donation->second_last_name,
            'nit' => $data['nit'] ?? $donation->nit,
            'email' => $data['email'] ?? $donation->email,
            'phone' => $data['phone'] ?? $donation->phone,
            'address' => $data['address'] ?? $donation->address,
            'city' => $data['city'] ?? $donation->city,
            'billing_country' => $data['billing_country'] ?? $donation->billing_country ?? 'GT',
            'billing_department' => $data['billing_department'] ?? $donation->billing_department,
            'postal_code' => $data['postal_code'] ?? $donation->postal_code,
            'submitted_at' => ($data['status'] ?? null) === 'pending_payment' ? now() : $donation->submitted_at,
        ]);

        $donation->save();
        $request->session()->put('donation_id', $donation->id);

        return response()->json([
            'ok' => true,
            'donation_id' => $donation->id,
            'donation' => $donation,
        ]);
    }

    private function currentDonation(Request $request): ?Donation
    {
        $donationId = $request->session()->get('donation_id');

        if ($donationId) {
            return Donation::query()->whereKey($donationId)->first();
        }

        return null;
    }

    private function validateCheckoutBilling(Request $request, ?Donation $donation = null, bool $requireTransientToken = false): array
    {
        $countries = $this->countries();
        $paymentMethods = $donation?->donation_type === 'monthly'
            ? ['card']
            : ['card', 'bank_transfer'];
        $rules = [
            'email' => ['required', 'email', 'max:190'],
            'first_name' => ['required', 'string', 'max:120'],
            'first_last_name' => ['required', 'string', 'max:120'],
            'second_last_name' => ['nullable', 'string', 'max:120'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'billing_country' => ['required', 'string', 'size:2', 'in:' . implode(',', array_keys($countries))],
            'billing_department' => ['nullable', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:30'],
            'save_payment_method' => ['nullable', 'in:yes'],
            'payment_method' => ['nullable', 'in:' . implode(',', $paymentMethods)],
            'saved_payment_instrument_id' => ['nullable', 'string', 'max:190'],
            'saved_card_cvv' => ['nullable', 'digits_between:3,4'],
        ];

        if ($requireTransientToken) {
            $rules['transient_token'] = ['required', 'string'];
        }

        if ($request->filled('saved_payment_instrument_id')) {
            $rules['saved_card_cvv'] = ['required', 'digits_between:3,4'];
        }

        return Validator::make($request->all(), $rules)->validate();
    }

    private function checkoutPaymentMethod(Request $request, Donation $donation): string
    {
        if ($donation->donation_type === 'monthly') {
            return 'card';
        }

        return $request->input('payment_method') === 'bank_transfer'
            ? 'bank_transfer'
            : 'card';
    }

    private function processBankTransferPayment(Donation $donation)
    {
        $transaction = PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'bank_transfer',
            'environment' => 'manual',
            'status' => 'pending',
            'decision' => 'PENDING_BANK_TRANSFER',
            'transaction_id' => null,
            'reference_code' => 'TRF-' . $donation->id . '-' . now()->format('YmdHis'),
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Donación pendiente de confirmación por transferencia bancaria.',
            'request_payload' => [
                'payment_method' => 'bank_transfer',
                'bank' => $this->bankTransferInstructions(),
            ],
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        $donation->forceFill([
            'status' => 'pending_bank_transfer',
        ])->save();

        app(DonationNotificationService::class)->sendInitialDonationNotifications($donation->fresh(), $transaction);

        return Redirect::route('donations.thank-you')
            ->with('payment_notice', 'Tu donación quedó pendiente por transferencia bancaria. Usa los datos bancarios indicados y coloca tu nombre o NIT como referencia.');
    }

    private function activateRecurringSchedule(Donation $donation, ?string $tokenizationError = null): void
    {
        if ($donation->donation_type !== 'monthly') {
            return;
        }

        if (blank($donation->cybersource_customer_id) || blank($donation->cybersource_payment_instrument_id)) {
            $donation->forceFill([
                'recurring_status' => 'tokenization_failed',
                'next_recurring_charge_at' => null,
                'recurring_retry_at' => null,
                'recurring_failed_attempts' => 1,
                'recurring_last_error' => $tokenizationError
                    ?: 'El pago inicial fue aprobado, pero no se pudo guardar la tarjeta para cobros recurrentes. El donante debe ingresar nuevamente su tarjeta.',
            ])->save();

            return;
        }

        $firstCharge = now();

        $donation->forceFill([
            'recurring_status' => 'active',
            'last_recurring_charge_at' => $firstCharge,
            'next_recurring_charge_at' => RecurrenceOption::nextChargeFor($donation->donation_duration, $firstCharge->copy()),
            'recurring_retry_at' => null,
            'recurring_failed_attempts' => 0,
            'recurring_last_error' => null,
        ])->save();
    }

    private function recurringTokenizationError(Donation $donation): ?string
    {
        return $donation->transactions()
            ->where('provider', 'cybersource_tokenization')
            ->where('status', 'failed')
            ->latest('id')
            ->value('response_message');
    }

    private function bankTransferInstructions(): array
    {
        return AppSettings::bankTransferInstructions();
    }

    private function persistCheckoutBilling(Donation $donation, array $data): void
    {
        $status = $this->donationIsLocked($donation)
            ? $donation->status
            : 'pending_payment';

        $donation->fill([
            'email' => $data['email'],
            'first_name' => $data['first_name'],
            'first_last_name' => $data['first_last_name'],
            'second_last_name' => $data['second_last_name'] ?? '',
            'address' => $data['address'],
            'city' => $data['city'],
            'billing_country' => $data['billing_country'],
            'billing_department' => $data['billing_department'] ?? null,
            'postal_code' => $data['postal_code'],
            'phone' => $data['phone'],
            'status' => $status,
            'submitted_at' => $donation->submitted_at ?? now(),
        ])->save();
    }

    private function shouldSavePaymentMethod(Donation $donation, array $data): bool
    {
        return $donation->donation_type === 'monthly'
            || ($data['save_payment_method'] ?? null) === 'yes';
    }

    private function ensurePaymentMethodConsent(Donation $donation, array $data, bool $usesSavedCard = false): void
    {
        if ($donation->donation_type === 'monthly' && ! $usesSavedCard && ($data['save_payment_method'] ?? null) !== 'yes') {
            throw ValidationException::withMessages([
                'save_payment_method' => 'Debes autorizar guardar la información tokenizada para activar la donación mensual.',
            ]);
        }
    }

    private function unifiedCaptureContextPayload(Donation $donation, bool $savePaymentMethod): array
    {
        return [
            'targetOrigins' => [$this->cybersourceTargetOrigin()],
            'allowedCardNetworks' => ['VISA', 'MASTERCARD'],
            'allowedPaymentTypes' => ['PANENTRY'],
            'country' => $donation->billing_country ?: 'GT',
            'locale' => AppSettings::locale(),
            'captureMandate' => [
                'billingType' => 'NONE',
                'requestEmail' => false,
                'requestPhone' => false,
                'requestShipping' => false,
                'showAcceptedNetworkIcons' => true,
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => number_format((float) $donation->amount, 2, '.', ''),
                    'currency' => AppSettings::currency(),
                ],
                'billTo' => [
                    'firstName' => $donation->first_name,
                    'lastName' => trim($donation->first_last_name . ' ' . $donation->second_last_name),
                    'email' => $donation->email,
                ],
            ],
            'clientVersion' => '0.34',
            'transientTokenResponseOptions' => [
                'includeCardPrefix' => false,
            ],
        ];
    }

    private function beginSecureAcceptanceCheckout(Donation $donation)
    {
        $fields = $this->secureAcceptanceFields($donation);

        PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cybersource_secure_acceptance',
            'environment' => $this->cybersourceEnvironment(),
            'status' => 'redirected',
            'decision' => null,
            'transaction_id' => null,
            'reference_code' => $fields['reference_number'],
            'amount' => $donation->amount,
            'currency' => AppSettings::currency(),
            'response_code' => null,
            'response_message' => 'Redirigido a Visa Secure Acceptance.',
            'request_payload' => $this->redactSecureAcceptancePayload($fields),
            'response_payload' => null,
            'processed_at' => now(),
        ]);

        return view('secure-acceptance-redirect', [
            'endpoint' => $this->secureAcceptanceEndpoint(),
            'fields' => $fields,
            'donation' => $donation,
        ]);
    }

    private function secureAcceptanceFields(Donation $donation, array $unsignedFieldNames = []): array
    {
        $credentials = $this->secureAcceptanceCredentials();
        $signedFieldNames = [
            'access_key',
            'profile_id',
            'transaction_uuid',
            'signed_field_names',
            'unsigned_field_names',
            'signed_date_time',
            'locale',
            'transaction_type',
            'reference_number',
            'amount',
            'currency',
            'payment_method',
            'bill_to_forename',
            'bill_to_surname',
            'bill_to_email',
            'bill_to_phone',
            'bill_to_address_line1',
            'bill_to_address_city',
            'bill_to_address_state',
            'bill_to_address_country',
            'bill_to_address_postal_code',
            'merchant_defined_data1',
            'merchant_defined_data2',
            'merchant_defined_data3',
            'override_custom_receipt_page',
            'override_custom_cancel_page',
        ];

        $fields = [
            'access_key' => $credentials['access_key'],
            'profile_id' => $credentials['profile_id'],
            'transaction_uuid' => (string) Str::uuid(),
            'signed_field_names' => implode(',', $signedFieldNames),
            'unsigned_field_names' => implode(',', $unsignedFieldNames),
            'signed_date_time' => gmdate('Y-m-d\TH:i:s\Z'),
            'locale' => AppSettings::locale(),
            'transaction_type' => AppSettings::transactionType(),
            'reference_number' => 'DON-' . $donation->id . '-' . now()->format('YmdHis'),
            'amount' => number_format((float) $donation->amount, 2, '.', ''),
            'currency' => AppSettings::currency(),
            'payment_method' => AppSettings::paymentMethod(),
            'bill_to_forename' => $donation->first_name,
            'bill_to_surname' => trim($donation->first_last_name . ' ' . $donation->second_last_name),
            'bill_to_email' => $donation->email,
            'bill_to_phone' => $donation->phone,
            'bill_to_address_line1' => $donation->address,
            'bill_to_address_city' => $donation->city,
            'bill_to_address_state' => $donation->billing_department ?: $donation->city,
            'bill_to_address_country' => $donation->billing_country ?: 'GT',
            'bill_to_address_postal_code' => $donation->postal_code,
            'merchant_defined_data1' => (string) $donation->id,
            'merchant_defined_data2' => $donation->donation_type,
            'merchant_defined_data3' => $donation->donation_duration ?: 'unica',
            'override_custom_receipt_page' => route('donations.secure-acceptance.response', ['frame' => 1]),
            'override_custom_cancel_page' => route('donations.secure-acceptance.response', ['frame' => 1, 'cancelled' => 1]),
        ];

        $fields['signature'] = $this->secureAcceptanceSignature($fields, $signedFieldNames, $credentials['secret_key']);

        return $fields;
    }

    private function secureAcceptanceSignature(array $fields, array $signedFieldNames, string $secretKey): string
    {
        $data = collect($signedFieldNames)
            ->map(fn (string $field): string => $field . '=' . ($fields[$field] ?? ''))
            ->implode(',');

        return base64_encode(hash_hmac('sha256', $data, $secretKey, true));
    }

    private function secureAcceptanceSignatureIsValid(array $payload): bool
    {
        $signature = $payload['signature'] ?? null;
        $signedFieldNames = isset($payload['signed_field_names'])
            ? explode(',', $payload['signed_field_names'])
            : [];
        $secretKey = $this->secureAcceptanceCredentials()['secret_key'] ?? null;

        if (! $signature || $signedFieldNames === [] || blank($secretKey)) {
            return false;
        }

        return hash_equals($signature, $this->secureAcceptanceSignature($payload, $signedFieldNames, $secretKey));
    }

    private function donationFromSecureAcceptanceResponse(array $payload): ?Donation
    {
        $donationId = data_get($payload, 'req_merchant_defined_data1') ?: data_get($payload, 'merchant_defined_data1');

        if (! $donationId) {
            $reference = data_get($payload, 'req_reference_number') ?: data_get($payload, 'reference_number');

            if (is_string($reference) && preg_match('/DON-(\d+)-/', $reference, $matches)) {
                $donationId = $matches[1];
            }
        }

        return $donationId ? Donation::query()->find($donationId) : null;
    }

    private function secureAcceptanceTransactionStatus(?string $decision, bool $isSignatureValid): string
    {
        if (! $isSignatureValid) {
            return 'failed';
        }

        return match (strtoupper((string) $decision)) {
            'ACCEPT' => 'approved',
            'REVIEW' => 'review',
            'CANCEL' => 'cancelled',
            default => 'failed',
        };
    }

    private function secureAcceptanceResponseMessage(array $payload, bool $isSignatureValid): string
    {
        if (! $isSignatureValid) {
            return 'La respuesta de Visa Secure Acceptance no pudo verificarse.';
        }

        return data_get($payload, 'message')
            ?: data_get($payload, 'decision')
            ?: 'Visa Secure Acceptance devolvió una respuesta sin mensaje.';
    }

    private function redactSecureAcceptancePayload(array $payload): array
    {
        foreach (['signature', 'card_number', 'card_cvn', 'req_card_number', 'req_card_cvn'] as $field) {
            if (array_key_exists($field, $payload)) {
                $payload[$field] = '[REDACTADO]';
            }
        }

        return $payload;
    }

    private function cybersourceIsConfigured(): bool
    {
        $credentials = $this->cybersourceCheckoutFlow() === 'secure_acceptance'
            ? $this->secureAcceptanceCredentials()
            : $this->cybersourceCredentials();

        if ($this->cybersourceCheckoutFlow() === 'secure_acceptance') {
            return filled($credentials['profile_id'] ?? null)
                && filled($credentials['access_key'] ?? null)
                && filled($credentials['secret_key'] ?? null);
        }

        return filled($credentials['merchant_id'] ?? null)
            && filled($credentials['api_key_id'] ?? null)
            && filled($credentials['shared_secret_key'] ?? null);
    }

    private function savedPaymentMethods(Donation $donation, ?CybersourceRestClient $cybersource = null)
    {
        if (blank($donation->email)) {
            return collect();
        }

        return Donation::query()
            ->where('email', $donation->email)
            ->whereNotNull('cybersource_customer_id')
            ->whereNotNull('cybersource_payment_instrument_id')
            ->latest('cybersource_tokenized_at')
            ->latest('id')
            ->get()
            ->unique('cybersource_payment_instrument_id')
            ->map(function (Donation $savedDonation) use ($cybersource): array {
                $savedDonation = $this->enrichSavedCardMetadata($savedDonation, $cybersource);
                $brand = $savedDonation->cybersource_card_brand ?: 'Visa';
                $lastFour = $savedDonation->cybersource_card_last_four
                    ?: ($savedDonation->cybersource_instrument_identifier_id ? substr($savedDonation->cybersource_instrument_identifier_id, -4) : 'pendiente');
                $expiration = $savedDonation->cybersource_card_exp_month && $savedDonation->cybersource_card_exp_year
                    ? $savedDonation->cybersource_card_exp_month . '/' . $savedDonation->cybersource_card_exp_year
                    : 'pendiente';

                return [
                    'payment_instrument_id' => $savedDonation->cybersource_payment_instrument_id,
                    'label' => sprintf('%s con terminación %s (Expiración %s)', $brand, $lastFour, $expiration),
                ];
            })
            ->values();
    }

    private function savedPaymentMethodFor(Donation $donation, ?string $paymentInstrumentId): ?Donation
    {
        if (blank($paymentInstrumentId) || blank($donation->email)) {
            return null;
        }

        return Donation::query()
            ->where('email', $donation->email)
            ->where('cybersource_payment_instrument_id', $paymentInstrumentId)
            ->whereNotNull('cybersource_customer_id')
            ->latest('cybersource_tokenized_at')
            ->latest('id')
            ->first();
    }

    private function enrichSavedCardMetadata(Donation $savedDonation, ?CybersourceRestClient $cybersource): Donation
    {
        if (
            ! $cybersource
            || ! $this->cybersourceIsConfigured()
            || (filled($savedDonation->cybersource_card_last_four)
                && filled($savedDonation->cybersource_card_exp_month)
                && filled($savedDonation->cybersource_card_exp_year))
        ) {
            return $savedDonation;
        }

        $metadata = [];

        if (filled($savedDonation->cybersource_customer_id) && filled($savedDonation->cybersource_payment_instrument_id)) {
            $paymentInstrumentResponse = $cybersource->get(sprintf(
                '/tms/v2/customers/%s/payment-instruments/%s',
                rawurlencode($savedDonation->cybersource_customer_id),
                rawurlencode($savedDonation->cybersource_payment_instrument_id)
            ));

            if ($paymentInstrumentResponse->successful()) {
                $metadata = array_merge($metadata, $this->cybersourceCardMetadata($this->cybersourceResponsePayload($paymentInstrumentResponse)));
            }
        }

        if (
            (! isset($metadata['cybersource_card_last_four'])
                || ! isset($metadata['cybersource_card_exp_month'])
                || ! isset($metadata['cybersource_card_exp_year']))
            && filled($savedDonation->cybersource_instrument_identifier_id)
        ) {
            $instrumentResponse = $cybersource->get('/tms/v2/instrumentidentifiers/' . rawurlencode($savedDonation->cybersource_instrument_identifier_id));

            if ($instrumentResponse->successful()) {
                $metadata = array_merge($metadata, $this->cybersourceCardMetadata($this->cybersourceResponsePayload($instrumentResponse)));
            }
        }

        if ($metadata !== []) {
            $savedDonation->forceFill($metadata)->save();
            $savedDonation->refresh();
        }

        return $savedDonation;
    }

    private function paymentPayload(Donation $donation, string $transientToken, bool $savePaymentMethod): array
    {
        $payload = [
            'clientReferenceInformation' => [
                'code' => 'DON-' . $donation->id . '-' . now()->format('YmdHis'),
                'partner' => [
                    'developerId' => '999',
                    'solutionId' => 'TDVTYOLT',
                ],
                'applicationName' => 'WooCommerce (REST)',
                'applicationVersion' => '2.2.2',
            ],
            'processingInformation' => [
                'capture' => true,
                'commerceIndicator' => 'internet',
            ],
            'buyerInformation' => [
                'merchantCustomerId' => 'DONOR-' . ($donation->getKey() ?: $donation->session_id),
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => number_format((float) $donation->amount, 2, '.', ''),
                    'currency' => AppSettings::currency(),
                ],
                'billTo' => [
                    'firstName' => $donation->first_name,
                    'lastName' => trim($donation->first_last_name . ' ' . $donation->second_last_name),
                    'address1' => $donation->address,
                    'locality' => $donation->city,
                    'administrativeArea' => $donation->billing_department ?: $donation->city,
                    'postalCode' => $donation->postal_code,
                    'country' => $donation->billing_country ?: 'GT',
                    'email' => $donation->email,
                    'phoneNumber' => $donation->phone,
                ],
            ],
        ];

        if ($savePaymentMethod) {
            $payload['processingInformation']['actionTokenTypes'] = [
                'customer',
                'paymentInstrument',
                'instrumentIdentifier',
            ];
            $payload['processingInformation']['authorizationOptions'] = [
                'initiator' => [
                    'credentialStoredOnFile' => true,
                    'type' => 'customer',
                ],
            ];
        }

        if ($donation->donation_type === 'monthly') {
            $payload['processingInformation']['recurringOptions'] = [
                'firstRecurringPayment' => true,
            ];

            if (filled($donation->cybersource_customer_id)) {
                $payload['paymentInformation']['customer']['id'] = $donation->cybersource_customer_id;
            }
        }

        if ($this->cybersourceTokenField() === 'fluid_data') {
            $payload['paymentInformation'] = [
                'fluidData' => [
                    'value' => $transientToken,
                    'descriptor' => 'COMMON.ACCEPT.INAPP.PAYMENT',
                ],
            ];

            return $payload;
        }

        $payload['tokenInformation'] = [
            'transientTokenJwt' => $transientToken,
        ];

        return $payload;
    }

    private function savedCardPaymentPayload(Donation $donation, Donation $savedCard, ?string $cvv): array
    {
        $payload = [
            'clientReferenceInformation' => [
                'code' => 'DON-' . $donation->id . '-' . now()->format('YmdHis'),
                'partner' => [
                    'developerId' => '999',
                    'solutionId' => 'TDVTYOLT',
                ],
                'applicationName' => 'WooCommerce (REST)',
                'applicationVersion' => '2.2.2',
            ],
            'processingInformation' => [
                'capture' => true,
                'commerceIndicator' => 'internet',
                'authorizationOptions' => [
                    'initiator' => [
                        'credentialStoredOnFile' => true,
                        'type' => 'customer',
                    ],
                ],
            ],
            'buyerInformation' => [
                'merchantCustomerId' => 'DONOR-' . ($donation->getKey() ?: $donation->session_id),
            ],
            'paymentInformation' => [
                'customer' => [
                    'id' => $savedCard->cybersource_customer_id,
                ],
                'paymentInstrument' => [
                    'id' => $savedCard->cybersource_payment_instrument_id,
                ],
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => number_format((float) $donation->amount, 2, '.', ''),
                    'currency' => AppSettings::currency(),
                ],
                'billTo' => [
                    'firstName' => $donation->first_name,
                    'lastName' => trim($donation->first_last_name . ' ' . $donation->second_last_name),
                    'address1' => $donation->address,
                    'locality' => $donation->city,
                    'administrativeArea' => $donation->billing_department ?: $donation->city,
                    'postalCode' => $donation->postal_code,
                    'country' => $donation->billing_country ?: 'GT',
                    'email' => $donation->email,
                    'phoneNumber' => $donation->phone,
                ],
            ],
        ];

        if (filled($cvv)) {
            $payload['paymentInformation']['card']['securityCode'] = $cvv;
        }

        if ($donation->donation_type === 'monthly') {
            $payload['processingInformation']['recurringOptions'] = [
                'firstRecurringPayment' => true,
            ];
        }

        return $payload;
    }

    private function createRecurringPaymentMethodToken(Donation $donation, string $transientToken, CybersourceRestClient $cybersource): array
    {
        $tokenizationPayload = $this->recurringTokenizationPayload($donation, $transientToken);
        $paymentEndpoint = $this->cybersourcePaymentEndpoint();
        $response = $cybersource->post($paymentEndpoint, $tokenizationPayload);
        $responsePayload = $this->cybersourceResponsePayload($response);
        $responsePayload['_payment_endpoint'] = $paymentEndpoint;
        $responseMessage = $this->cybersourceErrorMessage($responsePayload);
        $recurringTokenData = $this->cybersourceRecurringTokenData($responsePayload);

        PaymentTransaction::create([
            'donation_id' => $donation->id,
            'provider' => 'cybersource_tokenization',
            'environment' => $this->cybersourceEnvironment(),
            'status' => $response->successful() && $recurringTokenData !== [] ? 'approved' : 'failed',
            'decision' => data_get($responsePayload, 'status') ?: data_get($responsePayload, 'decision'),
            'transaction_id' => data_get($responsePayload, 'id'),
            'reference_code' => data_get($tokenizationPayload, 'clientReferenceInformation.code'),
            'amount' => data_get($tokenizationPayload, 'orderInformation.amountDetails.totalAmount', 0),
            'currency' => AppSettings::currency(),
            'response_code' => data_get($responsePayload, 'processorInformation.responseCode'),
            'response_message' => $response->successful() && $recurringTokenData !== []
                ? 'Método de pago tokenizado para recurrencia.'
                : $responseMessage,
            'request_payload' => $this->redactPaymentPayload($tokenizationPayload),
            'response_payload' => $responsePayload,
            'processed_at' => now(),
        ]);

        return $response->successful() ? $recurringTokenData : [];
    }

    private function recurringTokenizationPayload(Donation $donation, string $transientToken): array
    {
        $payload = [
            'clientReferenceInformation' => [
                'code' => 'TOK-' . $donation->id . '-' . now()->format('YmdHis'),
                'partner' => [
                    'developerId' => '999',
                    'solutionId' => 'TDVTYOLT',
                ],
                'applicationName' => 'WooCommerce (REST)',
                'applicationVersion' => '2.2.2',
            ],
            'processingInformation' => [
                'actionList' => [
                    'DECISION_SKIP',
                    'TOKEN_CREATE',
                ],
                'actionTokenTypes' => [
                    'customer',
                    'paymentInstrument',
                    'instrumentIdentifier',
                ],
                'authorizationOptions' => [
                    'initiator' => [
                        'credentialStoredOnFile' => true,
                        'type' => 'customer',
                    ],
                ],
            ],
            'buyerInformation' => [
                'merchantCustomerId' => 'DONOR-' . ($donation->getKey() ?: $donation->session_id),
            ],
            'orderInformation' => [
                'amountDetails' => [
                    'totalAmount' => '0.00',
                    'currency' => AppSettings::currency(),
                ],
                'billTo' => [
                    'firstName' => $donation->first_name,
                    'lastName' => trim($donation->first_last_name . ' ' . $donation->second_last_name),
                    'address1' => $donation->address,
                    'locality' => $donation->city,
                    'administrativeArea' => $donation->billing_department ?: $donation->city,
                    'postalCode' => $donation->postal_code,
                    'country' => $donation->billing_country ?: 'GT',
                    'email' => $donation->email,
                    'phoneNumber' => $donation->phone,
                ],
            ],
        ];

        if (filled($donation->cybersource_customer_id)) {
            $payload['paymentInformation']['customer']['id'] = $donation->cybersource_customer_id;
        }

        if ($this->cybersourceTokenField() === 'fluid_data') {
            $payload['paymentInformation']['fluidData'] = [
                'value' => $transientToken,
                'descriptor' => 'COMMON.ACCEPT.INAPP.PAYMENT',
            ];

            return $payload;
        }

        $payload['tokenInformation'] = [
            'transientTokenJwt' => $transientToken,
        ];

        return $payload;
    }

    private function redactPaymentPayload(array $payload): array
    {
        if (data_get($payload, 'paymentInformation.fluidData.value')) {
            data_set($payload, 'paymentInformation.fluidData.value', '[TOKEN_TRANSITORIO_REDACTADO]');
        }

        if (data_get($payload, 'tokenInformation.transientTokenJwt')) {
            data_set($payload, 'tokenInformation.transientTokenJwt', '[TOKEN_TRANSITORIO_REDACTADO]');
        }

        if (data_get($payload, 'paymentInformation.card.securityCode')) {
            data_set($payload, 'paymentInformation.card.securityCode', '[CVV_REDACTADO]');
        }

        return $payload;
    }

    private function cybersourceResponsePayload($response): array
    {
        $payload = $response->json();

        if (! is_array($payload)) {
            $payload = ['raw' => trim($response->body())];
        }

        $payload['_http_status'] = $response->status();
        $payload['_correlation_id'] = $response->header('v-c-correlation-id');

        return $payload;
    }

    private function cybersourceErrorMessage(array $payload): string
    {
        $message = data_get($payload, 'message')
            ?: data_get($payload, 'errorInformation.message')
            ?: data_get($payload, 'details.0.message')
            ?: data_get($payload, 'raw');

        if ((int) data_get($payload, '_http_status') === 404 && str_contains(strtolower((string) $message), 'resource not found')) {
            return 'CyberSource respondió 404 Resource not found. El formulario seguro sí tokeniza, pero el merchant o entorno configurado no tiene disponible el endpoint REST de cobro ' . data_get($payload, '_payment_endpoint', '/pts/v2/payments') . '.';
        }

        return $message ?: 'CyberSource rechazó o no pudo procesar el pago.';
    }

    private function cybersourceRecurringTokenData(array $payload): array
    {
        $customerId = data_get($payload, 'tokenInformation.customer.id')
            ?: data_get($payload, 'paymentInformation.customer.id');
        $paymentInstrumentId = data_get($payload, 'tokenInformation.paymentInstrument.id')
            ?: data_get($payload, 'paymentInformation.paymentInstrument.id');
        $instrumentIdentifierId = data_get($payload, 'tokenInformation.instrumentIdentifier.id')
            ?: data_get($payload, 'paymentInformation.instrumentIdentifier.id');
        $paymentAccountReference = data_get($payload, 'processorInformation.paymentAccountReferenceNumber')
            ?: data_get($payload, 'paymentInformation.paymentAccountReference.id')
            ?: data_get($payload, 'paymentInformation.paymentAccountReference.number')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.paymentAccountReference')
            ?: data_get($payload, '_embedded.instrumentIdentifier.issuer.paymentAccountReference');

        return array_filter([
            'cybersource_token_id' => data_get($payload, 'tokenInformation.id') ?: $customerId,
            'cybersource_customer_id' => $customerId,
            'cybersource_payment_instrument_id' => $paymentInstrumentId,
            'cybersource_instrument_identifier_id' => $instrumentIdentifierId,
            'cybersource_payment_account_reference' => $paymentAccountReference,
        ] + $this->cybersourceCardMetadata($payload), filled(...));
    }

    private function hasRecurringTokenIds(array $tokenData): bool
    {
        return filled($tokenData['cybersource_customer_id'] ?? null)
            && filled($tokenData['cybersource_payment_instrument_id'] ?? null);
    }

    private function donationIsLocked(Donation $donation): bool
    {
        if (in_array($donation->status, ['paid', 'pending_bank_transfer', 'payment_failed', 'cancelled'], true)) {
            return true;
        }

        return $donation->transactions()
            ->whereNotIn('provider', ['cybersource_tokenization'])
            ->whereIn('status', ['approved', 'paid'])
            ->where('amount', '>', 0)
            ->exists();
    }

    private function tokenDataFromSavedCard(Donation $savedCard): array
    {
        return array_filter([
            'cybersource_token_id' => $savedCard->cybersource_token_id,
            'cybersource_customer_id' => $savedCard->cybersource_customer_id,
            'cybersource_payment_instrument_id' => $savedCard->cybersource_payment_instrument_id,
            'cybersource_instrument_identifier_id' => $savedCard->cybersource_instrument_identifier_id,
            'cybersource_payment_account_reference' => $savedCard->cybersource_payment_account_reference,
            'cybersource_card_brand' => $savedCard->cybersource_card_brand,
            'cybersource_card_last_four' => $savedCard->cybersource_card_last_four,
            'cybersource_card_exp_month' => $savedCard->cybersource_card_exp_month,
            'cybersource_card_exp_year' => $savedCard->cybersource_card_exp_year,
        ], filled(...));
    }

    private function cybersourceCardMetadata(array $payload): array
    {
        $brand = data_get($payload, 'paymentInformation.card.brand')
            ?: data_get($payload, 'paymentInformation.card.type')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.brand')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.type')
            ?: data_get($payload, 'card.brand')
            ?: data_get($payload, 'card.type')
            ?: data_get($payload, 'instrumentIdentifier.card.brand')
            ?: data_get($payload, 'instrumentIdentifier.card.type')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.brand')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.type')
            ?: data_get($payload, 'paymentAccountInformation.card.type');
        $lastFour = data_get($payload, 'paymentInformation.card.suffix')
            ?: data_get($payload, 'paymentInformation.card.lastFourDigits')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.suffix')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.lastFourDigits')
            ?: data_get($payload, 'card.suffix')
            ?: data_get($payload, 'card.lastFourDigits')
            ?: data_get($payload, 'card.number')
            ?: data_get($payload, 'instrumentIdentifier.card.suffix')
            ?: data_get($payload, 'instrumentIdentifier.card.lastFourDigits')
            ?: data_get($payload, 'instrumentIdentifier.card.number')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.suffix')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.lastFourDigits')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.number');
        $expirationMonth = data_get($payload, 'paymentInformation.card.expirationMonth')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.expirationMonth')
            ?: data_get($payload, 'card.expirationMonth')
            ?: data_get($payload, 'instrumentIdentifier.card.expirationMonth')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.expirationMonth');
        $expirationYear = data_get($payload, 'paymentInformation.card.expirationYear')
            ?: data_get($payload, 'tokenInformation.instrumentIdentifier.card.expirationYear')
            ?: data_get($payload, 'card.expirationYear')
            ?: data_get($payload, 'instrumentIdentifier.card.expirationYear')
            ?: data_get($payload, '_embedded.instrumentIdentifier.card.expirationYear');

        return array_filter([
            'cybersource_card_brand' => $this->cardBrandLabel($brand),
            'cybersource_card_last_four' => $this->cardLastFour($lastFour),
            'cybersource_card_exp_month' => $expirationMonth ? str_pad((string) $expirationMonth, 2, '0', STR_PAD_LEFT) : null,
            'cybersource_card_exp_year' => $expirationYear ? (string) $expirationYear : null,
        ], filled(...));
    }

    private function cardBrandLabel(?string $brand): ?string
    {
        if (blank($brand)) {
            return null;
        }

        return match (strtolower((string) $brand)) {
            '001', 'visa' => 'Visa',
            '002', 'mastercard', 'master card' => 'Mastercard',
            default => Str::headline((string) $brand),
        };
    }

    private function cardLastFour(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $digits = preg_replace('/\D/', '', (string) $value);

        return strlen($digits) >= 4 ? substr($digits, -4) : null;
    }

    private function cybersourceCaptureContextErrorMessage(array $payload, ?int $status = null): string
    {
        $detailLocation = (string) data_get($payload, 'details.0.location');
        $detailMessage = data_get($payload, 'details.0.message');
        $responseMessage = data_get($payload, 'response.rmsg');

        if ($status === 401 || str_contains(strtolower((string) $responseMessage), 'authentication failed')) {
            return 'Visa rechazó las credenciales de producción. Verifica que el Merchant ID, API Key ID y API Shared Secret sean del mismo merchant y del ambiente de producción.';
        }

        if (str_contains($detailLocation, 'targetOrigins')) {
            return 'CyberSource rechazó el origen del sitio. Para Visa Unified Checkout usa un CYBERSOURCE_TARGET_ORIGIN HTTPS válido y exactamente igual al dominio desde donde abres el checkout.';
        }

        return $detailMessage
            ?: data_get($payload, 'message')
            ?: $responseMessage
            ?: 'No se pudo iniciar Visa Unified Checkout.';
    }

    private function microformClientLibrary(string $captureContext): ?string
    {
        $parts = explode('.', $captureContext);

        if (count($parts) < 2) {
            return null;
        }

        $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);

        return data_get($payload, 'ctx.0.data.clientLibrary');
    }

    private function cybersourceCredentials(): array
    {
        return AppSettings::cybersourceCredentials($this->cybersourceEnvironment());
    }

    private function secureAcceptanceCredentials(): array
    {
        return AppSettings::secureAcceptanceCredentials($this->cybersourceEnvironment());
    }

    private function secureAcceptanceEndpoint(): string
    {
        return $this->secureAcceptanceCredentials()['endpoint'] ?? 'https://testsecureacceptance.cybersource.com/pay';
    }

    private function cybersourcePaymentEndpoint(): string
    {
        $endpoint = AppSettings::paymentEndpoint();

        return str_starts_with($endpoint, '/') ? $endpoint : '/' . $endpoint;
    }

    private function cybersourceTokenField(): string
    {
        return AppSettings::tokenField() === 'fluid_data'
            ? 'fluid_data'
            : 'token_information';
    }

    private function cybersourceCheckoutFlow(): string
    {
        return AppSettings::checkoutFlow();
    }

    private function cybersourceTargetOrigin(): string
    {
        return AppSettings::targetOrigin();
    }

    private function cybersourceEnvironment(): string
    {
        return AppSettings::environment();
    }

    private function isCompleteForCheckout(Donation $donation): bool
    {
        foreach (['amount', 'donation_type', 'first_name', 'first_last_name', 'nit', 'email', 'phone', 'address', 'city', 'postal_code'] as $field) {
            if (blank($donation->{$field})) {
                return false;
            }
        }

        return $donation->donation_type !== 'monthly' || filled($donation->donation_duration);
    }

    private function durationLabel(?string $duration): string
    {
        return RecurrenceOption::labelFor($duration);
    }

    private function publicRecurringCancelUrl(Donation $donation): ?string
    {
        if ($donation->donation_type !== 'monthly' || $donation->donation_duration !== 'until_cancelled') {
            return null;
        }

        if (! in_array($donation->recurring_status, ['active', 'retrying', 'processing'], true)) {
            return null;
        }

        return URL::signedRoute('donations.recurring.cancel-public', $donation, absolute: false);
    }

    private function countries(): array
    {
        $codes = [
            'AF', 'AX', 'AL', 'DE', 'AD', 'AO', 'AI', 'AQ', 'AG', 'SA', 'DZ', 'AR', 'AM', 'AW', 'AU', 'AT', 'AZ',
            'BS', 'BH', 'BD', 'BB', 'BE', 'BZ', 'BJ', 'BM', 'BY', 'BO', 'BQ', 'BA', 'BW', 'BR', 'BN', 'BG', 'BF',
            'BI', 'BT', 'CV', 'KH', 'CM', 'CA', 'TD', 'CL', 'CN', 'CY', 'CO', 'KM', 'CG', 'CD', 'KP', 'KR', 'CI',
            'CR', 'HR', 'CU', 'CW', 'DK', 'DM', 'EC', 'EG', 'SV', 'AE', 'ER', 'SK', 'SI', 'ES', 'US', 'EE', 'SZ',
            'ET', 'PH', 'FI', 'FJ', 'FR', 'GA', 'GM', 'GE', 'GH', 'GI', 'GD', 'GR', 'GL', 'GP', 'GU', 'GT', 'GF',
            'GG', 'GN', 'GQ', 'GW', 'GY', 'HT', 'HN', 'HK', 'HU', 'IN', 'ID', 'IQ', 'IR', 'IE', 'BV', 'IM', 'CX',
            'NF', 'IS', 'KY', 'CC', 'CK', 'FO', 'GS', 'FK', 'MP', 'MH', 'UM', 'PN', 'SB', 'TC', 'VG', 'VI', 'IL',
            'IT', 'JM', 'JP', 'JE', 'JO', 'KZ', 'KE', 'KG', 'KI', 'KW', 'LA', 'LS', 'LV', 'LB', 'LR', 'LY', 'LI',
            'LT', 'LU', 'MO', 'MG', 'MY', 'MW', 'MV', 'ML', 'MT', 'MA', 'MQ', 'MU', 'MR', 'YT', 'MX', 'FM', 'MD',
            'MC', 'MN', 'ME', 'MS', 'MZ', 'MM', 'NA', 'NR', 'NP', 'NI', 'NE', 'NG', 'NU', 'NO', 'NC', 'NZ', 'OM',
            'NL', 'PK', 'PW', 'PS', 'PA', 'PG', 'PY', 'PE', 'PF', 'PL', 'PT', 'PR', 'QA', 'GB', 'CF', 'CZ', 'MK',
            'DO', 'RE', 'RW', 'RO', 'RU', 'EH', 'WS', 'AS', 'BL', 'KN', 'SM', 'MF', 'PM', 'VC', 'SH', 'LC', 'ST',
            'SN', 'RS', 'SC', 'SL', 'SG', 'SX', 'SY', 'SO', 'LK', 'ZA', 'SD', 'SS', 'SE', 'CH', 'SR', 'SJ', 'TH',
            'TW', 'TZ', 'TJ', 'IO', 'TF', 'TL', 'TG', 'TK', 'TO', 'TT', 'TN', 'TM', 'TR', 'TV', 'UA', 'UG', 'UY',
            'UZ', 'VU', 'VA', 'VE', 'VN', 'WF', 'YE', 'DJ', 'ZM', 'ZW',
        ];

        $countries = [];

        foreach ($codes as $code) {
            $countries[$code] = \Locale::getDisplayRegion('-' . $code, 'es') ?: $code;
        }

        asort($countries, SORT_LOCALE_STRING);

        return $countries;
    }
}

<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\PaymentTransaction;
use App\Models\RecurrenceOption;
use App\Support\AppSettings;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Throwable;

class RecurringDonationProcessor
{
    public function __construct(
        private readonly CybersourceRestClient $cybersource,
        private readonly DonationNotificationService $notifications,
    )
    {
    }

    public function process(int $limit = 50): array
    {
        $now = now();
        $summary = [
            'processed' => 0,
            'approved' => 0,
            'failed' => 0,
            'completed' => 0,
            'skipped' => 0,
        ];

        $this->initializeMissingSchedules($now);

        $donations = Donation::query()
            ->where('donation_type', 'monthly')
            ->where('status', 'paid')
            ->whereIn('recurring_status', ['active', 'retrying'])
            ->whereNotNull('cybersource_customer_id')
            ->whereNotNull('cybersource_payment_instrument_id')
            ->whereNotNull('next_recurring_charge_at')
            ->where('next_recurring_charge_at', '<=', $now)
            ->orderBy('next_recurring_charge_at')
            ->limit($limit)
            ->get();

        foreach ($donations as $donation) {
            $summary['processed']++;
            $result = $this->processDonation($donation, $now);
            $summary[$result]++;
        }

        return $summary;
    }

    private function initializeMissingSchedules(Carbon $now): void
    {
        Donation::query()
            ->where('donation_type', 'monthly')
            ->where('status', 'paid')
            ->whereNull('recurring_status')
            ->where(function ($query) {
                $query->whereNull('cybersource_customer_id')
                    ->orWhereNull('cybersource_payment_instrument_id');
            })
            ->chunkById(100, function ($donations) {
                foreach ($donations as $donation) {
                    $donation->forceFill([
                        'recurring_status' => 'tokenization_failed',
                        'next_recurring_charge_at' => null,
                        'recurring_retry_at' => null,
                        'recurring_failed_attempts' => max(1, (int) $donation->recurring_failed_attempts),
                        'recurring_last_error' => $this->latestTokenizationError($donation)
                            ?: 'El pago inicial fue aprobado, pero no hay tarjeta tokenizada para cobros recurrentes.',
                    ])->save();
                }
            });

        Donation::query()
            ->where('donation_type', 'monthly')
            ->where('status', 'paid')
            ->whereNull('recurring_status')
            ->whereNotNull('cybersource_customer_id')
            ->whereNotNull('cybersource_payment_instrument_id')
            ->chunkById(100, function ($donations) use ($now) {
                foreach ($donations as $donation) {
                    $firstCharge = $this->firstSuccessfulChargeAt($donation) ?: $donation->cybersource_tokenized_at ?: $donation->updated_at ?: $now;
                    $nextCharge = RecurrenceOption::nextChargeFor($donation->donation_duration, $firstCharge->copy());

                    $donation->forceFill([
                        'recurring_status' => 'active',
                        'last_recurring_charge_at' => $firstCharge,
                        'next_recurring_charge_at' => $nextCharge,
                        'recurring_retry_at' => null,
                        'recurring_failed_attempts' => 0,
                        'recurring_last_error' => null,
                    ])->save();
                }
            });
    }

    private function latestTokenizationError(Donation $donation): ?string
    {
        return $donation->transactions()
            ->where('provider', 'cybersource_tokenization')
            ->where('status', 'failed')
            ->latest('id')
            ->value('response_message');
    }

    private function processDonation(Donation $donation, Carbon $now): string
    {
        $firstCharge = $this->firstSuccessfulChargeAt($donation) ?: $donation->last_recurring_charge_at ?: $donation->updated_at ?: $now;
        $lastAllowedCharge = RecurrenceOption::lastChargeFor($donation->donation_duration, $firstCharge->copy());

        if ($lastAllowedCharge && $donation->next_recurring_charge_at?->gt($lastAllowedCharge)) {
            $donation->forceFill([
                'recurring_status' => 'completed',
                'next_recurring_charge_at' => null,
                'recurring_retry_at' => null,
            ])->save();

            return 'completed';
        }

        if (! $this->claimDonation($donation)) {
            return 'skipped';
        }

        $donation->refresh();

        try {
            $payload = $this->paymentPayload($donation);
            $response = $this->cybersource->post(AppSettings::paymentEndpoint(), $payload);
            $responsePayload = $this->responsePayload($response);
            $responsePayload['_payment_endpoint'] = AppSettings::paymentEndpoint();
            $isApproved = $response->successful();
            $message = $isApproved
                ? 'Cobro recurrente aprobado por CyberSource.'
                : $this->errorMessage($responsePayload);

            $transaction = PaymentTransaction::create([
                'donation_id' => $donation->id,
                'provider' => 'cybersource_recurring',
                'environment' => AppSettings::environment(),
                'status' => $isApproved ? 'approved' : 'failed',
                'decision' => data_get($responsePayload, 'status') ?: data_get($responsePayload, 'decision'),
                'transaction_id' => data_get($responsePayload, 'id'),
                'reference_code' => data_get($payload, 'clientReferenceInformation.code'),
                'amount' => $donation->amount,
                'currency' => AppSettings::currency(),
                'response_code' => data_get($responsePayload, 'processorInformation.responseCode'),
                'response_message' => $message,
                'request_payload' => $this->redactPayload($payload),
                'response_payload' => $responsePayload,
                'processed_at' => now(),
            ]);

            if ($isApproved) {
                $nextCharge = RecurrenceOption::nextChargeFor($donation->donation_duration, now());

                $donation->forceFill([
                    'recurring_status' => 'active',
                    'last_recurring_charge_at' => now(),
                    'next_recurring_charge_at' => $nextCharge,
                    'recurring_retry_at' => null,
                    'recurring_failed_attempts' => 0,
                    'recurring_last_error' => null,
                ])->save();

                $this->notifications->sendRecurringChargeNotifications($donation->fresh(), $transaction);

                return 'approved';
            }

            $this->scheduleRetry($donation, $message);

            return 'failed';
        } catch (Throwable $exception) {
            Log::error('Recurring donation charge failed before CyberSource response.', [
                'donation_id' => $donation->id,
                'message' => $exception->getMessage(),
            ]);

            PaymentTransaction::create([
                'donation_id' => $donation->id,
                'provider' => 'cybersource_recurring',
                'environment' => AppSettings::environment(),
                'status' => 'failed',
                'decision' => 'EXCEPTION',
                'transaction_id' => null,
                'reference_code' => 'REC-' . $donation->id . '-' . now()->format('YmdHis'),
                'amount' => $donation->amount,
                'currency' => AppSettings::currency(),
                'response_code' => null,
                'response_message' => $exception->getMessage(),
                'request_payload' => null,
                'response_payload' => ['exception' => $exception::class],
                'processed_at' => now(),
            ]);

            $this->scheduleRetry($donation, $exception->getMessage());

            return 'failed';
        }
    }

    private function claimDonation(Donation $donation): bool
    {
        return Donation::query()
            ->whereKey($donation->id)
            ->whereIn('recurring_status', ['active', 'retrying'])
            ->update([
                'recurring_status' => 'processing',
                'updated_at' => now(),
            ]) === 1;
    }

    private function scheduleRetry(Donation $donation, string $message): void
    {
        $retryAt = now()->addDay();

        $donation->refresh();
        $donation->forceFill([
            'recurring_status' => 'retrying',
            'next_recurring_charge_at' => $retryAt,
            'recurring_retry_at' => $retryAt,
            'recurring_failed_attempts' => (int) $donation->recurring_failed_attempts + 1,
            'recurring_last_error' => mb_substr($message, 0, 2000),
        ])->save();
    }

    private function firstSuccessfulChargeAt(Donation $donation): ?Carbon
    {
        $transaction = $donation->transactions()
            ->whereNotIn('provider', ['cybersource_tokenization'])
            ->where('status', 'approved')
            ->where('amount', '>', 0)
            ->orderBy('processed_at')
            ->orderBy('id')
            ->first(['processed_at', 'created_at']);

        return ($transaction?->processed_at ?: $transaction?->created_at)?->copy();
    }

    private function paymentPayload(Donation $donation): array
    {
        return [
            'clientReferenceInformation' => [
                'code' => 'REC-' . $donation->id . '-' . now()->format('YmdHis'),
                'partner' => [
                    'developerId' => '999',
                    'solutionId' => 'TDVTYOLT',
                ],
                'applicationName' => 'WooCommerce (REST)',
                'applicationVersion' => '2.2.2',
            ],
            'processingInformation' => [
                'capture' => true,
                'commerceIndicator' => 'recurring',
                'recurringOptions' => [
                    'firstRecurringPayment' => false,
                ],
                'authorizationOptions' => [
                    'initiator' => [
                        'type' => 'merchant',
                        'storedCredentialUsed' => true,
                    ],
                ],
            ],
            'buyerInformation' => [
                'merchantCustomerId' => 'DONOR-' . ($donation->getKey() ?: $donation->session_id),
            ],
            'paymentInformation' => [
                'customer' => [
                    'id' => $donation->cybersource_customer_id,
                ],
                'paymentInstrument' => [
                    'id' => $donation->cybersource_payment_instrument_id,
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
    }

    private function redactPayload(array $payload): array
    {
        if (data_get($payload, 'paymentInformation.card.securityCode')) {
            data_set($payload, 'paymentInformation.card.securityCode', '[CVV_REDACTADO]');
        }

        return $payload;
    }

    private function responsePayload($response): array
    {
        $payload = $response->json();

        if (! is_array($payload)) {
            $payload = ['raw' => trim($response->body())];
        }

        $payload['_http_status'] = $response->status();
        $payload['_correlation_id'] = $response->header('v-c-correlation-id');

        return $payload;
    }

    private function errorMessage(array $payload): string
    {
        return data_get($payload, 'message')
            ?: data_get($payload, 'errorInformation.message')
            ?: data_get($payload, 'details.0.message')
            ?: data_get($payload, 'raw')
            ?: 'CyberSource rechazó o no pudo procesar el cobro recurrente.';
    }
}

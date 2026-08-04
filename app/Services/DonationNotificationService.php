<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\PaymentTransaction;
use App\Models\RecurrenceOption;
use App\Support\AppSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Throwable;

class DonationNotificationService
{
    public function sendInitialDonationNotifications(Donation $donation, ?PaymentTransaction $transaction = null): void
    {
        $this->sendFoundationNotification($donation, $transaction, 'Nueva donación registrada', false);
        $this->sendDonorNotification($donation, $transaction, 'Resumen de tu donación', false);
    }

    public function sendRecurringChargeNotifications(Donation $donation, PaymentTransaction $transaction): void
    {
        $this->sendFoundationNotification($donation, $transaction, 'Cobro recurrente registrado', true);
        $this->sendDonorNotification($donation, $transaction, 'Resumen de tu cobro recurrente', true);
    }

    public function foundationViewData(Donation $donation, ?PaymentTransaction $transaction, bool $isRecurringCharge = false): array
    {
        return [
            'donation' => $donation,
            'transaction' => $transaction,
            'isRecurringCharge' => $isRecurringCharge,
            'summary' => $this->summary($donation, $transaction),
        ];
    }

    public function donorViewData(Donation $donation, ?PaymentTransaction $transaction, bool $isRecurringCharge = false): array
    {
        return [
            'donation' => $donation,
            'transaction' => $transaction,
            'isRecurringCharge' => $isRecurringCharge,
            'summary' => $this->summary($donation, $transaction),
            'cardSummary' => $this->cardSummary($donation, $transaction),
            'cancelRecurringUrl' => $this->cancelRecurringUrl($donation),
        ];
    }

    private function sendFoundationNotification(Donation $donation, ?PaymentTransaction $transaction, string $subject, bool $isRecurringCharge): void
    {
        $emails = AppSettings::foundationNotificationEmails();

        if ($emails === []) {
            return;
        }

        foreach ($emails as $email) {
            $this->send($email, $subject, 'emails.foundation-donation', $this->foundationViewData($donation, $transaction, $isRecurringCharge));
        }
    }

    private function sendDonorNotification(Donation $donation, ?PaymentTransaction $transaction, string $subject, bool $isRecurringCharge): void
    {
        if (blank($donation->email)) {
            return;
        }

        $this->send($donation->email, $subject, 'emails.donor-donation', $this->donorViewData($donation, $transaction, $isRecurringCharge));
    }

    private function send(string $to, string $subject, string $view, array $data): void
    {
        try {
            $this->configureMailer();

            Mail::send($view, $data, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });
        } catch (Throwable $exception) {
            Log::warning('No se pudo enviar correo de donación.', [
                'to' => $to,
                'subject' => $subject,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    private function configureMailer(): void
    {
        $settings = AppSettings::mailSettings();

        config([
            'mail.default' => $settings['mailer'],
            'mail.from.address' => $settings['from_address'],
            'mail.from.name' => $settings['from_name'],
            'mail.mailers.smtp.host' => $settings['host'],
            'mail.mailers.smtp.port' => $settings['port'],
            'mail.mailers.smtp.username' => $settings['username'],
            'mail.mailers.smtp.password' => $settings['password'],
            'mail.mailers.smtp.scheme' => $this->smtpScheme($settings),
        ]);

        app('mail.manager')->forgetMailers();
    }

    private function smtpScheme(array $settings): string
    {
        $encryption = strtolower((string) ($settings['encryption'] ?? ''));

        if (in_array($encryption, ['ssl', 'smtps'], true) || (int) ($settings['port'] ?? 0) === 465) {
            return 'smtps';
        }

        return 'smtp';
    }

    private function summary(Donation $donation, ?PaymentTransaction $transaction): array
    {
        $displayTimezone = config('app.display_timezone', 'America/Guatemala');
        $date = ($transaction?->processed_at ?: $transaction?->created_at ?: $donation->submitted_at ?: $donation->updated_at ?: now())
            ->copy()
            ->timezone($displayTimezone);
        $fullName = trim($donation->first_name . ' ' . $donation->first_last_name . ' ' . $donation->second_last_name);

        return [
            'amount' => 'Q' . number_format((float) ($transaction?->amount ?: $donation->amount), 2),
            'currency' => $transaction?->currency ?: AppSettings::currency(),
            'type' => $donation->donation_type === 'monthly' ? 'Mensual' : 'Única',
            'duration' => $donation->donation_type === 'monthly' ? RecurrenceOption::labelFor($donation->donation_duration) : 'Única',
            'status' => $this->statusLabel($donation, $transaction),
            'payment_method' => $this->paymentMethodLabel($transaction),
            'reference' => $transaction?->reference_code ?: 'Sin referencia',
            'transaction_id' => $transaction?->transaction_id ?: 'Sin ID',
            'date' => $date->format('d/m/Y H:i') . ' GT',
            'donor_name' => $fullName ?: 'Donante sin nombre',
            'email' => $donation->email ?: 'Sin correo',
            'phone' => $donation->phone ?: 'Sin teléfono',
            'nit' => $donation->nit ?: 'CF',
            'address' => trim(implode(', ', array_filter([
                $donation->address,
                $donation->city,
                $donation->billing_department,
                $donation->billing_country,
                $donation->postal_code,
            ]))) ?: 'Sin dirección',
        ];
    }

    private function statusLabel(Donation $donation, ?PaymentTransaction $transaction): string
    {
        if ($transaction?->status === 'approved' || $donation->status === 'paid') {
            return 'Pagado';
        }

        if ($donation->status === 'pending_bank_transfer') {
            return 'Pendiente de transferencia';
        }

        return str_replace('_', ' ', $donation->status ?: ($transaction?->status ?: 'Pendiente'));
    }

    private function paymentMethodLabel(?PaymentTransaction $transaction): string
    {
        return match ($transaction?->provider) {
            'bank_transfer' => 'Transferencia bancaria',
            'cybersource_recurring' => 'Tarjeta guardada',
            'cybersource_secure_acceptance', 'cybersource' => 'Tarjeta Visa o Mastercard',
            default => 'Tarjeta Visa o Mastercard',
        };
    }

    private function cardSummary(Donation $donation, ?PaymentTransaction $transaction): ?string
    {
        if ($transaction?->provider === 'bank_transfer') {
            return null;
        }

        $brand = $donation->cybersource_card_brand ?: 'Tarjeta';
        $lastFour = $donation->cybersource_card_last_four;
        $expiration = $donation->cybersource_card_exp_month && $donation->cybersource_card_exp_year
            ? str_pad((string) $donation->cybersource_card_exp_month, 2, '0', STR_PAD_LEFT) . '/' . $donation->cybersource_card_exp_year
            : null;

        if (! $lastFour) {
            return 'Tarjeta registrada. Casa Ronald McDonald Guatemala no almacena números de tarjeta ni códigos de seguridad.';
        }

        return trim($brand . ' con terminación ' . $lastFour . ($expiration ? ' (Expiración ' . $expiration . ')' : ''));
    }

    private function cancelRecurringUrl(Donation $donation): ?string
    {
        if (! $donation->exists || $donation->donation_type !== 'monthly' || $donation->donation_duration !== 'until_cancelled') {
            return null;
        }

        if (! in_array($donation->recurring_status, ['active', 'retrying', 'processing'], true)) {
            return null;
        }

        return rtrim(config('app.url'), '/') . URL::signedRoute('donations.recurring.cancel-public', $donation, absolute: false);
    }
}

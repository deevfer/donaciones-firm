<?php

namespace App\Support;

use App\Models\AppSetting;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

class AppSettings
{
    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            if (! Schema::hasTable('app_settings')) {
                return $default;
            }

            $setting = AppSetting::query()->where('key', $key)->first();

            return filled($setting?->value) ? $setting->value : $default;
        } catch (QueryException) {
            return $default;
        }
    }

    public static function set(string $key, mixed $value): void
    {
        AppSetting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => filled($value) ? (string) $value : null],
        );
    }

    public static function environment(): string
    {
        return self::get('cybersource.environment', config('services.cybersource.environment', 'test')) === 'production'
            ? 'production'
            : 'test';
    }

    public static function checkoutFlow(): string
    {
        return match (self::get('cybersource.checkout_flow', config('services.cybersource.checkout_flow', 'secure_acceptance'))) {
            'flex' => 'flex',
            'unified_checkout' => 'unified_checkout',
            default => 'secure_acceptance',
        };
    }

    public static function currency(): string
    {
        return self::get('cybersource.currency', config('services.cybersource.currency', 'GTQ')) ?: 'GTQ';
    }

    public static function locale(): string
    {
        return self::get('cybersource.locale', config('services.cybersource.locale', 'es')) ?: 'es';
    }

    public static function transactionType(): string
    {
        return self::get('cybersource.transaction_type', config('services.cybersource.transaction_type', 'sale')) ?: 'sale';
    }

    public static function paymentMethod(): string
    {
        return self::get('cybersource.payment_method', config('services.cybersource.payment_method', 'card')) ?: 'card';
    }

    public static function paymentEndpoint(): string
    {
        return self::get('cybersource.payment_endpoint', config('services.cybersource.payment_endpoint', '/pts/v2/payments')) ?: '/pts/v2/payments';
    }

    public static function tokenField(): string
    {
        return self::get('cybersource.token_field', config('services.cybersource.token_field', 'token_information')) ?: 'token_information';
    }

    public static function flexLibraryUrl(): string
    {
        return self::get('cybersource.flex_library_url', config('services.cybersource.flex_library_url'));
    }

    public static function unifiedCheckoutLibraryUrl(): string
    {
        return self::get('cybersource.unified_checkout_library_url', config('services.cybersource.unified_checkout_library_url'));
    }

    public static function targetOrigin(): string
    {
        return rtrim(self::get('cybersource.target_origin', config('services.cybersource.target_origin') ?: config('app.url')), '/');
    }

    public static function cybersourceCredentials(?string $environment = null): array
    {
        $environment ??= self::environment();

        return [
            'merchant_id' => self::get("cybersource.{$environment}.merchant_id", config("services.cybersource.{$environment}.merchant_id")),
            'api_key_id' => self::get("cybersource.{$environment}.api_key_id", config("services.cybersource.{$environment}.api_key_id")),
            'shared_secret_key' => self::get("cybersource.{$environment}.shared_secret_key", config("services.cybersource.{$environment}.shared_secret_key")),
            'host' => self::get("cybersource.{$environment}.host", config("services.cybersource.{$environment}.host")),
        ];
    }

    public static function secureAcceptanceCredentials(?string $environment = null): array
    {
        $environment ??= self::environment();

        return [
            'profile_id' => self::get("cybersource.{$environment}.profile_id", config("services.cybersource.secure_acceptance.{$environment}.profile_id")),
            'access_key' => self::get("cybersource.{$environment}.access_key", config("services.cybersource.secure_acceptance.{$environment}.access_key")),
            'secret_key' => self::get("cybersource.{$environment}.secret_key", config("services.cybersource.secure_acceptance.{$environment}.secret_key")),
            'endpoint' => self::get("cybersource.{$environment}.secure_acceptance_endpoint", config("services.cybersource.secure_acceptance.{$environment}.endpoint")),
        ];
    }

    public static function bankTransferInstructions(): array
    {
        return [
            'bank_name' => self::get('bank.name', 'Banco de Prueba'),
            'account_type' => self::get('bank.account_type', 'Cuenta monetaria'),
            'account_number' => self::get('bank.account_number', '000-000000-0'),
            'account_name' => self::get('bank.account_name', 'Fundación Infantil Ronald McDonald Guatemala'),
            'currency' => self::get('bank.currency', self::currency()),
            'reference' => self::get('bank.reference', 'Nombre completo o NIT del donante'),
        ];
    }

    public static function foundationNotificationEmail(): ?string
    {
        return self::foundationNotificationEmails()[0] ?? null;
    }

    public static function foundationNotificationEmails(): array
    {
        $emails = preg_split('/\s*,\s*/', (string) self::mailSettings()['foundation_email'], -1, PREG_SPLIT_NO_EMPTY);

        return collect($emails)
            ->map(fn (string $email): string => trim($email))
            ->filter(fn (string $email): bool => filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->unique()
            ->values()
            ->all();
    }

    public static function mailSettings(): array
    {
        return [
            'mailer' => self::get('mail.mailer', config('mail.default', 'smtp')) ?: 'smtp',
            'host' => self::get('mail.host', config('mail.mailers.smtp.host', 'smtp.tudominio.com')) ?: 'smtp.tudominio.com',
            'port' => (int) (self::get('mail.port', config('mail.mailers.smtp.port', 587)) ?: 587),
            'username' => self::get('mail.username', config('mail.mailers.smtp.username', 'usuario@tudominio.com')) ?: 'usuario@tudominio.com',
            'password' => self::get('mail.password', config('mail.mailers.smtp.password', 'tu_password')) ?: 'tu_password',
            'encryption' => self::get('mail.encryption', config('mail.mailers.smtp.scheme', 'tls')) ?: 'tls',
            'from_address' => self::get('mail.from_address', config('mail.from.address', 'donaciones@tudominio.com')) ?: 'donaciones@tudominio.com',
            'from_name' => self::get('mail.from_name', config('mail.from.name', 'Casa Ronald McDonald Guatemala')) ?: 'Casa Ronald McDonald Guatemala',
            'foundation_email' => self::get('notifications.foundation_email', config('mail.from.address', 'donaciones@tudominio.com')) ?: 'donaciones@tudominio.com',
        ];
    }

    public static function masked(?string $value): string
    {
        if (blank($value)) {
            return 'Sin configurar';
        }

        $length = strlen($value);

        if ($length <= 8) {
            return str_repeat('•', $length);
        }

        return substr($value, 0, 4) . str_repeat('•', max(4, $length - 8)) . substr($value, -4);
    }
}

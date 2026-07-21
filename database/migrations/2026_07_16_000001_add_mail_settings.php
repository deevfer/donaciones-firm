<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $settings = [
            'mail.mailer' => 'smtp',
            'mail.host' => 'smtp.tudominio.com',
            'mail.port' => '587',
            'mail.username' => 'usuario@tudominio.com',
            'mail.password' => 'tu_password',
            'mail.encryption' => 'tls',
            'mail.from_address' => 'donaciones@tudominio.com',
            'mail.from_name' => 'Casa Ronald McDonald Guatemala',
            'notifications.foundation_email' => 'donaciones@tudominio.com',
        ];

        foreach ($settings as $key => $value) {
            DB::table('app_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => Crypt::encryptString($value),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }

    public function down(): void
    {
        DB::table('app_settings')
            ->whereIn('key', [
                'mail.mailer',
                'mail.host',
                'mail.port',
                'mail.username',
                'mail.password',
                'mail.encryption',
                'mail.from_address',
                'mail.from_name',
            ])
            ->delete();
    }
};

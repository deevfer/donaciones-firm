<?php

use App\Models\DonationAmountOption;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('donation_amount_options', 'impact_text')) {
            Schema::table('donation_amount_options', function (Blueprint $table) {
                $table->string('impact_text')->nullable()->after('label');
            });
        }

        if (! Schema::hasColumn('donation_amount_options', 'icon_path')) {
            Schema::table('donation_amount_options', function (Blueprint $table) {
                $table->string('icon_path')->nullable()->after('impact_text');
            });
        }

        foreach (DonationAmountOption::defaults() as $option) {
            DonationAmountOption::query()
                ->where('key', $option['key'])
                ->update([
                    'impact_text' => $option['impact_text'],
                    'icon_path' => $option['icon_path'],
                ]);
        }
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('donation_amount_options', 'impact_text')) {
            $columns[] = 'impact_text';
        }

        if (Schema::hasColumn('donation_amount_options', 'icon_path')) {
            $columns[] = 'icon_path';
        }

        if ($columns !== []) {
            Schema::table('donation_amount_options', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};

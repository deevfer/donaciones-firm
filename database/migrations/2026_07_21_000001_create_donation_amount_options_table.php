<?php

use App\Models\DonationAmountOption;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_amount_options', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->decimal('amount', 10, 2);
            $table->string('label');
            $table->string('impact_text')->nullable();
            $table->string('icon_path')->nullable();
            $table->boolean('is_protected')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        foreach (DonationAmountOption::defaults() as $option) {
            DonationAmountOption::query()->create($option + ['is_protected' => true]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_amount_options');
    }
};

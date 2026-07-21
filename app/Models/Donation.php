<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'session_id',
        'custom_token',
        'custom_created_by',
        'status',
        'current_step',
        'donation_type',
        'donation_duration',
        'amount',
        'first_name',
        'first_last_name',
        'second_last_name',
        'nit',
        'email',
        'phone',
        'address',
        'city',
        'billing_country',
        'billing_department',
        'postal_code',
        'cybersource_token_id',
        'cybersource_customer_id',
        'cybersource_payment_instrument_id',
        'cybersource_instrument_identifier_id',
        'cybersource_payment_account_reference',
        'cybersource_card_brand',
        'cybersource_card_last_four',
        'cybersource_card_exp_month',
        'cybersource_card_exp_year',
        'cybersource_tokenized_at',
        'recurring_status',
        'next_recurring_charge_at',
        'last_recurring_charge_at',
        'recurring_retry_at',
        'recurring_failed_attempts',
        'recurring_last_error',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'cybersource_tokenized_at' => 'datetime',
            'next_recurring_charge_at' => 'datetime',
            'last_recurring_charge_at' => 'datetime',
            'recurring_retry_at' => 'datetime',
            'recurring_failed_attempts' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }
}

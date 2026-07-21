<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable(['key', 'name', 'months', 'interval_count', 'interval_unit', 'is_protected', 'sort_order'])]
class RecurrenceOption extends Model
{
    protected function casts(): array
    {
        return [
            'months' => 'integer',
            'interval_count' => 'integer',
            'is_protected' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function ordered()
    {
        return static::query()->orderBy('sort_order')->orderBy('id');
    }

    public static function labelFor(?string $key): string
    {
        if (blank($key)) {
            return 'Única';
        }

        if (preg_match('/^custom_(\d{1,2})_months$/', (string) $key, $matches)) {
            $months = max(1, min(60, (int) $matches[1]));

            return $months === 1 ? '1 mes' : $months . ' meses';
        }

        return static::query()->where('key', $key)->value('name')
            ?: match ($key) {
                '3_months' => '3 meses',
                '6_months' => '6 meses',
                '12_months' => '12 meses',
                'until_cancelled' => 'Hasta cancelar',
                default => (string) $key,
            };
    }

    public static function monthsFor(?string $key): ?int
    {
        if (blank($key)) {
            return null;
        }

        $months = static::query()->where('key', $key)->value('months');

        if ($months !== null) {
            return (int) $months;
        }

        if (preg_match('/^custom_(\d{1,2})_months$/', (string) $key, $matches)) {
            return max(1, min(60, (int) $matches[1]));
        }

        return match ($key) {
            '3_months' => 3,
            '6_months' => 6,
            '12_months' => 12,
            default => null,
        };
    }

    public static function nextChargeFor(?string $key, Carbon $firstChargeDate): Carbon
    {
        $option = static::query()->where('key', $key)->first();
        $count = max(1, (int) ($option?->interval_count ?: 1));
        $unit = $option?->interval_unit ?: 'months';

        return match ($unit) {
            'minutes' => $firstChargeDate->copy()->addMinutes($count),
            default => $firstChargeDate->copy()->addMonthsNoOverflow($count),
        };
    }

    public static function lastChargeFor(?string $key, Carbon $firstChargeDate): ?Carbon
    {
        $option = static::query()->where('key', $key)->first();
        $durationMonths = $option?->months ?? static::monthsFor($key);

        if ($durationMonths === null) {
            return null;
        }

        return $firstChargeDate->copy()->addMonthsNoOverflow(max(0, (int) $durationMonths - 1));
    }

    public function frequencyText(): string
    {
        $count = max(1, (int) ($this->interval_count ?: 1));
        $unit = $this->interval_unit ?: 'months';

        $label = match ($unit) {
            'minutes' => $count === 1 ? 'minuto' : 'minutos',
            default => $count === 1 ? 'mes' : 'meses',
        };

        return 'Cada ' . $count . ' ' . $label;
    }

    public function endingText(): string
    {
        return $this->months ? 'Finaliza en ' . $this->months . ' meses' : 'Hasta cancelar';
    }
}

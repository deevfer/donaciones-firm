<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'amount', 'label', 'impact_text', 'icon_path', 'is_protected', 'sort_order'])]
class DonationAmountOption extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_protected' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public static function ordered()
    {
        return static::query()->orderBy('sort_order')->orderBy('id');
    }

    public static function labelFromAmount(float|int|string $amount): string
    {
        $numeric = round((float) $amount, 2);
        $hasCents = abs($numeric - floor($numeric)) > 0.00001;
        $formatted = number_format($numeric, $hasCents ? 2 : 0, '.', ',');

        return 'Q'.$formatted;
    }

    public static function defaults(): array
    {
        return [
            [
                'key' => 'amount_25',
                'amount' => 25,
                'label' => 'Q25',
                'impact_text' => 'Proporciona un tiempo de comida nutritiva para una familia.',
                'icon_path' => '/assets/donation-impact-icons/home-cooked-meals.png',
                'sort_order' => 10,
            ],
            [
                'key' => 'amount_50',
                'amount' => 50,
                'label' => 'Q50',
                'impact_text' => 'Brinda un kit de higiene personal para un huésped.',
                'icon_path' => '/assets/donation-impact-icons/dental-care.png',
                'sort_order' => 20,
            ],
            [
                'key' => 'amount_75',
                'amount' => 75,
                'label' => 'Q75',
                'impact_text' => 'Regala juguetes y momentos de alegría para los niños.',
                'icon_path' => '/assets/donation-impact-icons/playrooms.png',
                'sort_order' => 30,
            ],
            [
                'key' => 'amount_100',
                'amount' => 100,
                'label' => 'Q100',
                'impact_text' => 'Ofrece una noche de alojamiento cerca del hospital.',
                'icon_path' => '/assets/donation-impact-icons/private-bedrooms.png',
                'sort_order' => 40,
            ],
        ];
    }
}

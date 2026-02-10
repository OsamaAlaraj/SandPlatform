<?php

namespace App;

enum DonationCategory: string
{
    case FOOD = 'food';
    case EMERGENCY = 'emergency';
    case HOUSING = 'housing';
    case EDUCATION = 'education';
    case TREATMENT = 'treatment';

    /**
     * Get all categories as array.
     */
    public static function toArray(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }
}

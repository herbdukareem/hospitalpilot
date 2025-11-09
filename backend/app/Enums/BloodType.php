<?php

namespace App\Enums;

enum BloodType: int
{
    case O_POSITIVE = 1;
    case O_NEGATIVE = 2;
    case A_POSITIVE = 3;
    case A_NEGATIVE = 4;
    case B_POSITIVE = 5;
    case B_NEGATIVE = 6;
    case AB_POSITIVE = 7;
    case AB_NEGATIVE = 8;

    /**
     * Get the label for the enum value
     */
    public function getDescription(): string
    {
        return match ($this) {
            self::O_POSITIVE => 'O Positive',
            self::O_NEGATIVE => 'O Negative',
            self::A_POSITIVE => 'A Positive',
            self::A_NEGATIVE => 'A Negative',
            self::B_POSITIVE => 'B Positive',
            self::B_NEGATIVE => 'B Negative',
            self::AB_POSITIVE => 'AB Positive',
            self::AB_NEGATIVE => 'AB Negative',
        };
    }

    /**
     * Get all enum values with their labels
     */
    public static function toArray(): array
    {
        return [
            self::O_POSITIVE->value => 'O Positive',
            self::O_NEGATIVE->value => 'O Negative',
            self::A_POSITIVE->value => 'A Positive',
            self::A_NEGATIVE->value => 'A Negative',
            self::B_POSITIVE->value => 'B Positive',
            self::B_NEGATIVE->value => 'B Negative',
            self::AB_POSITIVE->value => 'AB Positive',
            self::AB_NEGATIVE->value => 'AB Negative',
        ];
    }

    /**
     * Get all enum values as options for select
     */
    public static function options(): array
    {
        return [
            ['value' => self::O_POSITIVE->value, 'label' => 'O Positive'],
            ['value' => self::O_NEGATIVE->value, 'label' => 'O Negative'],
            ['value' => self::A_POSITIVE->value, 'label' => 'A Positive'],
            ['value' => self::A_NEGATIVE->value, 'label' => 'A Negative'],
            ['value' => self::B_POSITIVE->value, 'label' => 'B Positive'],
            ['value' => self::B_NEGATIVE->value, 'label' => 'B Negative'],
            ['value' => self::AB_POSITIVE->value, 'label' => 'AB Positive'],
            ['value' => self::AB_NEGATIVE->value, 'label' => 'AB Negative'],
        ];
    }

    /**
     * Get label by value
     */
    public static function getLabel(int $value): string
    {
        return self::tryFrom($value)?->getDescription() ?? 'Unknown';
    }

    /**
     * Convert string value to enum integer
     * Accepts: 'O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'
     * Also accepts: 'O Positive', 'O Negative', etc.
     */
    public static function fromString(string $value): ?int
    {
        $normalized = strtoupper(str_replace(' ', '', $value));

        return match ($normalized) {
            'O+', 'OPOSITIVE' => self::O_POSITIVE->value,
            'O-', 'ONEGATIVE' => self::O_NEGATIVE->value,
            'A+', 'APOSITIVE' => self::A_POSITIVE->value,
            'A-', 'ANEGATIVE' => self::A_NEGATIVE->value,
            'B+', 'BPOSITIVE' => self::B_POSITIVE->value,
            'B-', 'BNEGATIVE' => self::B_NEGATIVE->value,
            'AB+', 'ABPOSITIVE' => self::AB_POSITIVE->value,
            'AB-', 'ABNEGATIVE' => self::AB_NEGATIVE->value,
            default => null,
        };
    }
}


<?php

namespace App\Enums;

enum PatientGender: int
{
    case MALE = 1;
    case FEMALE = 2;
    case OTHER = 3;

    /**
     * Get the label for the enum value
     */
    public function getDescription(): string
    {
        return match ($this) {
            self::MALE => 'Male',
            self::FEMALE => 'Female',
            self::OTHER => 'Other',
        };
    }

    /**
     * Get all enum values with their labels
     */
    public static function toArray(): array
    {
        return [
            self::MALE->value => 'Male',
            self::FEMALE->value => 'Female',
            self::OTHER->value => 'Other',
        ];
    }

    /**
     * Get all enum values as options for select
     */
    public static function options(): array
    {
        return [
            ['value' => self::MALE->value, 'label' => 'Male'],
            ['value' => self::FEMALE->value, 'label' => 'Female'],
            ['value' => self::OTHER->value, 'label' => 'Other'],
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
     * Accepts: 'male', 'female', 'other' (case-insensitive)
     */
    public static function fromString(string $value): ?int
    {
        return match (strtolower($value)) {
            'male', 'm' => self::MALE->value,
            'female', 'f' => self::FEMALE->value,
            'other', 'o' => self::OTHER->value,
            default => null,
        };
    }
}


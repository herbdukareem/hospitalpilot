<?php

namespace App\Enums;

enum PatientStatus: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
    case ARCHIVED = 3;

    /**
     * Get the label for the enum value
     */
    public function getDescription(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::ARCHIVED => 'Archived',
        };
    }

    /**
     * Get all enum values with their labels
     */
    public static function toArray(): array
    {
        return [
            self::ACTIVE->value => 'Active',
            self::INACTIVE->value => 'Inactive',
            self::ARCHIVED->value => 'Archived',
        ];
    }

    /**
     * Get all enum values as options for select
     */
    public static function options(): array
    {
        return [
            ['value' => self::ACTIVE->value, 'label' => 'Active'],
            ['value' => self::INACTIVE->value, 'label' => 'Inactive'],
            ['value' => self::ARCHIVED->value, 'label' => 'Archived'],
        ];
    }

    /**
     * Get color for status (for UI)
     */
    public function getColor(): string
    {
        return match ($this) {
            self::ACTIVE => 'success',
            self::INACTIVE => 'warning',
            self::ARCHIVED => 'error',
        };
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
     * Accepts: 'active', 'inactive', 'archived' (case-insensitive)
     */
    public static function fromString(string $value): ?int
    {
        return match (strtolower($value)) {
            'active' => self::ACTIVE->value,
            'inactive' => self::INACTIVE->value,
            'archived' => self::ARCHIVED->value,
            default => null,
        };
    }
}


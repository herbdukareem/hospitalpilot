<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PatientVerificationCode extends Model
{
    protected $fillable = [
        'code',
        'patient_id',
        'mrn',
        'expires_at',
        'verified_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Generate a unique short verification code
     *
     * @return string
     */
    public static function generateUniqueCode(): string
    {
        do {
            // Generate a random 10-character alphanumeric code (uppercase)
            $code = strtoupper(Str::random(10));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Check if the verification code is expired
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if the verification code is valid (not expired and not verified)
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return !$this->isExpired() && is_null($this->verified_at);
    }

    /**
     * Mark the verification code as verified
     *
     * @return void
     */
    public function markAsVerified(): void
    {
        $this->verified_at = now();
        $this->save();
    }
}

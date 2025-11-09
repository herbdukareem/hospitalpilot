<?php

namespace App\Models;

use App\Enums\BloodType;
use App\Enums\PatientGender;
use App\Enums\PatientStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Patient extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mrn',
        'name',
        'email',
        'passport_photo',
        'phone',
        'date_of_birth',
        'gender',
        'blood_type',
        'address',
        'city',
        'state_id',
        'postal_code',
        'country_id',
        'emergency_contact_name',
        'emergency_contact_relationship',
        'emergency_contact_phone',
        'allergies',
        'chronic_conditions',
        'current_medications',
        'medical_history',
        'status',
        'last_visit',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'last_visit' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'gender' => PatientGender::class,
        'blood_type' => BloodType::class,
        'status' => PatientStatus::class,
    ];

    /**
     * Get the country this patient belongs to
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Get the state this patient belongs to
     */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    /**
     * Generate MRN if not provided
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->mrn) {
                $model->mrn = 'MRN-' . date('Y') . '-' . str_pad(
                    static::count() + 1,
                    6,
                    '0',
                    STR_PAD_LEFT
                );
            }
        });
    }

    /**
     * Get patient age
     */
    public function getAgeAttribute()
    {
        if (!$this->date_of_birth) {
            return null;
        }

        return $this->date_of_birth->age;
    }

    /**
     * Get the full URL for the passport photo
     */
    public function getPassportPhotoUrlAttribute()
    {
        if (!$this->passport_photo) {
            return null;
        }

        return Storage::url($this->passport_photo);
    }
}

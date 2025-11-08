<?php

namespace App\Shared\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait InstitutionScoped
{
    /**
     * Boot the institution scoped trait for a model.
     */
    protected static function bootInstitutionScoped(): void
    {
        // Automatically scope queries to the current institution
        static::addGlobalScope('institution', function (Builder $builder) {
            if (auth()->check() && auth()->user()->institution_id) {
                $builder->where('institution_id', auth()->user()->institution_id);
            }
        });

        // Automatically set institution_id when creating
        static::creating(function (Model $model) {
            if (auth()->check() && !$model->institution_id) {
                $model->institution_id = auth()->user()->institution_id;
            }
        });
    }
}


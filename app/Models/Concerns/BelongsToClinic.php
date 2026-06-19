<?php

namespace App\Models\Concerns;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait BelongsToClinic
{
    protected static function bootBelongsToClinic(): void
    {
        static::addGlobalScope('clinic', function (Builder $builder) {
            if (Auth::check() && Auth::user()->clinic_id) {
                $builder->where($builder->getModel()->getTable() . '.clinic_id', Auth::user()->clinic_id);
            }
        });

        static::creating(function (Model $model) {
            if (!$model->clinic_id && Auth::check() && Auth::user()->clinic_id) {
                $model->clinic_id = Auth::user()->clinic_id;
            }
        });
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }
}

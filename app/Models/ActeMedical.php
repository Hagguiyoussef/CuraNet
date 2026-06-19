<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClinic;
use Illuminate\Database\Eloquent\Model;

class ActeMedical extends Model
{
    use BelongsToClinic;

    protected $table = 'actes_medicaux';

    protected $fillable = [
        'clinic_id', 'code', 'libelle', 'categorie',
        'tarif_total', 'tarif_cnam', 'tarif_patient', 'is_active',
    ];

    protected $casts = [
        'tarif_total'   => 'decimal:3',
        'tarif_cnam'    => 'decimal:3',
        'tarif_patient' => 'decimal:3',
        'is_active'     => 'boolean',
    ];
}

<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClinic;
use Illuminate\Database\Eloquent\Model;

class BordereauCnam extends Model
{
    use BelongsToClinic;

    protected $table = 'bordereaux_cnam';

    protected $fillable = [
        'clinic_id', 'doctor_id', 'periode_debut', 'periode_fin',
        'nb_actes', 'montant_total', 'montant_cnam', 'montant_patient',
        'statut', 'date_soumission', 'reference_cnam', 'notes',
    ];

    protected $casts = [
        'periode_debut'   => 'date',
        'periode_fin'     => 'date',
        'date_soumission' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}

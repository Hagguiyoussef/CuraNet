<?php

namespace App\Models;

use App\Models\Appointment;
use App\Models\Concerns\BelongsToClinic;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model {
    use BelongsToClinic;

    protected $fillable = [
        'clinic_id','patient_id','appointment_id','user_id','amount','status','issued_at',
        'is_tiers_payant','code_acte','montant_cnam','montant_patient',
        'timbre_fiscal','retenue_source','cnam_declared','cnam_declared_at',
    ];

    public function patient()     { return $this->belongsTo(Patient::class); }
    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function user()        { return $this->belongsTo(User::class); }
}

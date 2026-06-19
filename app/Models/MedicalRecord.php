<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','patient_id','doctor_id','diagnosis','notes','visit_date'];

    public function patient()       { return $this->belongsTo(Patient::class); }
    public function doctor()        { return $this->belongsTo(Doctor::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class, 'record_id'); }
}

<?php

namespace App\Models;

use App\Models\Doctor;
use App\Models\Concerns\BelongsToClinic;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','patient_id','doctor_id','scheduled_at','status','notes'];

    public function patient()  { return $this->belongsTo(Patient::class); }
    public function doctor()   { return $this->belongsTo(Doctor::class); }
    public function invoice()  { return $this->hasOne(Invoice::class); }
}

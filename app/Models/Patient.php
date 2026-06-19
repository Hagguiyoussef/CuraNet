<?php

namespace App\Models;

use App\Models\Appointment;
use App\Models\Concerns\BelongsToClinic;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','full_name','birth_date','gender','phone','address','blood_type','is_cnam','cnam_number','cnam_regime'];

    public function appointments()    { return $this->hasMany(Appointment::class); }
    public function medicalRecords()  { return $this->hasMany(MedicalRecord::class); }
    public function invoices()        { return $this->hasMany(Invoice::class); }
}

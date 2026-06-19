<?php

namespace App\Models;

use App\Models\Appointment;
use App\Models\Concerns\BelongsToClinic;
use App\Models\MedicalRecord;
use App\Models\Schedule;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','user_id','specialty_id','full_name','phone','bio','code_conventionnel','specialite_cnam'];

    public function user()            { return $this->belongsTo(User::class); }
    public function specialty()       { return $this->belongsTo(Specialty::class); }
    public function appointments()    { return $this->hasMany(Appointment::class); }
    public function schedules()       { return $this->hasMany(Schedule::class); }
    public function medicalRecords()  { return $this->hasMany(MedicalRecord::class); }
}

<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClinic;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','record_id','medicine_id','dosage','duration'];

    public function record()   { return $this->belongsTo(MedicalRecord::class, 'record_id'); }
    public function medicine() { return $this->belongsTo(Medicine::class); }
}

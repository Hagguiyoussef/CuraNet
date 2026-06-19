<?php

namespace App\Models;

use App\Models\Concerns\BelongsToClinic;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\Model;

class Medicine extends Model {
    use BelongsToClinic;

    protected $fillable = ['clinic_id','name','category','quantity','min_stock','price'];

    public function prescriptions() { return $this->hasMany(Prescription::class); }

    public function isLowStock(): bool { return $this->quantity <= $this->min_stock; }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clinic extends Model
{
    protected $fillable = [
        'name',
        'brand_name',
        'mail_domain',
        'slug',
        'plan',
        'trial_ends_at',
        'billing_status',
        'billing_email',
        'phone',
        'address',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public function displayName(): string
    {
        return $this->brand_name ?: $this->name;
    }

    public function emailFor(string $localPart): string
    {
        $domain = $this->mail_domain ?: ($this->slug ?: 'clinic') . '.hannibal.curanet.com';

        return "{$localPart}@{$domain}";
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class);
    }
}

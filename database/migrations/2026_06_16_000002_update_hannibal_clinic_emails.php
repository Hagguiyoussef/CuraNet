<?php

use App\Models\Clinic;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'hannibal-clinic')
            ->orWhere('name', 'Hannibal')
            ->orWhere('brand_name', 'Hannibal')
            ->orWhere('mail_domain', 'hannibal.curanet.com')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'mail_domain' => 'hannibal.curanet.com',
        ])->save();

        if ($clinic->billing_email && Str::endsWith($clinic->billing_email, '@curanet.com')) {
            $localPart = Str::before($clinic->billing_email, '@');
            $clinic->forceFill([
                'billing_email' => "{$localPart}@hannibal.curanet.com",
            ])->save();
        }

        $clinic->users()->get()->each(function ($user) {
            if (!Str::endsWith($user->email, '@curanet.com')) {
                return;
            }

            $localPart = Str::before($user->email, '@');
            $user->forceFill([
                'email' => "{$localPart}@hannibal.curanet.com",
            ])->save();
        });
    }

    public function down(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'hannibal-clinic')
            ->orWhere('name', 'Hannibal')
            ->orWhere('brand_name', 'Hannibal')
            ->orWhere('mail_domain', 'hannibal.curanet.com')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'mail_domain' => 'curanet.com',
        ])->save();

        if ($clinic->billing_email && Str::endsWith($clinic->billing_email, '@hannibal.curanet.com')) {
            $localPart = Str::before($clinic->billing_email, '@');
            $clinic->forceFill([
                'billing_email' => "{$localPart}@curanet.com",
            ])->save();
        }

        $clinic->users()->get()->each(function ($user) {
            if (!Str::endsWith($user->email, '@hannibal.curanet.com')) {
                return;
            }

            $localPart = Str::before($user->email, '@');
            $user->forceFill([
                'email' => "{$localPart}@curanet.com",
            ])->save();
        });
    }
};

<?php

use App\Models\Clinic;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'clinique-hannibal')
            ->orWhere('name', 'like', '%Hannibal%')
            ->orWhere('brand_name', 'like', '%Hannibal%')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'mail_domain' => 'hannibal.curanet.com',
        ])->save();

        if ($clinic->billing_email && Str::endsWith($clinic->billing_email, '@curanet.com')) {
            $clinic->forceFill([
                'billing_email' => Str::before($clinic->billing_email, '@') . '@hannibal.curanet.com',
            ])->save();
        }

        $clinic->users()->get()->each(function ($user) {
            $localPart = Str::before($user->email, '@');

            if (!$localPart || Str::endsWith($user->email, '@hannibal.curanet.com')) {
                return;
            }

            $user->forceFill([
                'email' => "{$localPart}@hannibal.curanet.com",
            ])->save();
        });
    }

    public function down(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'clinique-hannibal')
            ->orWhere('name', 'like', '%Hannibal%')
            ->orWhere('brand_name', 'like', '%Hannibal%')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'mail_domain' => 'curanet.com',
        ])->save();

        if ($clinic->billing_email && Str::endsWith($clinic->billing_email, '@hannibal.curanet.com')) {
            $clinic->forceFill([
                'billing_email' => Str::before($clinic->billing_email, '@') . '@curanet.com',
            ])->save();
        }

        $clinic->users()->get()->each(function ($user) {
            $localPart = Str::before($user->email, '@');

            if (!$localPart || Str::endsWith($user->email, '@curanet.com')) {
                return;
            }

            $user->forceFill([
                'email' => "{$localPart}@curanet.com",
            ])->save();
        });
    }
};

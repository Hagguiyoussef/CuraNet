<?php

use App\Models\Clinic;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'curanet-clinic')
            ->orWhere('name', 'CuraNet Clinic')
            ->orWhere('brand_name', 'CuraNet Clinic')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'name' => 'Hannibal',
            'brand_name' => 'Hannibal',
            'slug' => $this->uniqueSlug('Hannibal', $clinic->id),
            'mail_domain' => 'hannibal.curanet.com',
        ])->save();

        $clinic->users()->get()->each(function ($user) {
            $localPart = Str::before($user->email, '@');

            if ($localPart === $user->email) {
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
            ->where('slug', 'hannibal-clinic')
            ->orWhere('name', 'Hannibal')
            ->orWhere('brand_name', 'Hannibal')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->forceFill([
            'name' => 'CuraNet Clinic',
            'brand_name' => 'CuraNet Clinic',
            'slug' => $this->uniqueSlug('CuraNet Clinic', $clinic->id),
            'mail_domain' => 'curanet.com',
        ])->save();

        $clinic->users()->get()->each(function ($user) {
            $localPart = Str::before($user->email, '@');

            if ($localPart === $user->email) {
                return;
            }

            $user->forceFill([
                'email' => "{$localPart}@curanet.com",
            ])->save();
        });
    }

    private function uniqueSlug(string $name, ?int $clinicId = null): string
    {
        $base = Str::slug($name) ?: 'clinic';
        $slug = $base;
        $counter = 2;

        while (
            Clinic::query()
                ->where('slug', $slug)
                ->when($clinicId, fn ($query) => $query->whereKeyNot($clinicId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
};

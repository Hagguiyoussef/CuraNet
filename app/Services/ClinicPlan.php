<?php

namespace App\Services;

use App\Models\Clinic;

class ClinicPlan
{
    private const LIMITS = [
        'trial' => [
            'users' => 5,
            'doctors' => 3,
            'patients' => 50,
        ],
        'starter' => [
            'users' => 10,
            'doctors' => 5,
            'patients' => 500,
        ],
        'pro' => [
            'users' => 30,
            'doctors' => 15,
            'patients' => 5000,
        ],
        'enterprise' => [
            'users' => null,
            'doctors' => null,
            'patients' => null,
        ],
    ];

    public static function limit(Clinic $clinic, string $resource): ?int
    {
        return self::LIMITS[$clinic->plan][$resource] ?? self::LIMITS['trial'][$resource] ?? null;
    }

    public static function usage(Clinic $clinic, string $resource): int
    {
        return match ($resource) {
            'users' => $clinic->users()->count(),
            'doctors' => $clinic->doctors()->count(),
            'patients' => $clinic->patients()->count(),
            default => 0,
        };
    }

    public static function canAdd(Clinic $clinic, string $resource, int $amount = 1): bool
    {
        $limit = self::limit($clinic, $resource);

        return $limit === null || self::usage($clinic, $resource) + $amount <= $limit;
    }

    public static function limitMessage(Clinic $clinic, string $resource): string
    {
        $limit = self::limit($clinic, $resource);
        $label = str_replace('_', ' ', $resource);

        return $limit === null
            ? ''
            : "Your {$clinic->plan} plan allows up to {$limit} {$label}. Upgrade the clinic plan to add more.";
    }

    public static function plans(): array
    {
        return self::LIMITS;
    }
}

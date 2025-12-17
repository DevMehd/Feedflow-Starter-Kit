<?php

namespace App\Services;

use App\Models\Organization;

class OrganizationService
{
    /**
     * Get the current organization from session.
     */
    public static function current(): ?Organization
    {
        if (!auth()->check()) {
            return null;
        }

        $organizationId = session('current_organization_id');

        if (!$organizationId) {
            return null;
        }

        return auth()->user()->organizations()
            ->where('organizations.id', $organizationId)
            ->first();
    }

    /**
     * Set the current organization.
     */
    public static function setCurrent(Organization $organization): void
    {
        session(['current_organization_id' => $organization->id]);
    }

    /**
     * Clear the current organization.
     */
    public static function clear(): void
    {
        session()->forget('current_organization_id');
    }

    /**
     * Check if user is admin of the current organization.
     */
    public static function isCurrentAdmin(): bool
    {
        $organization = self::current();

        if (!$organization) {
            return false;
        }

        $user = auth()->user();

        if ($user->id === $organization->user_id) {
            return true;
        }

        return $user->organizations()
            ->where('organizations.id', $organization->id)
            ->wherePivot('role', 'admin')
            ->exists();
    }
}

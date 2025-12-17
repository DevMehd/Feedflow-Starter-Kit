<?php

use App\Models\Organization;
use App\Services\OrganizationService;

if (!function_exists('currentOrganization')) {
    /**
     * Get the current organization.
     */
    function currentOrganization(): ?Organization
    {
        return OrganizationService::current();
    }
}

if (!function_exists('isCurrentOrganizationAdmin')) {
    /**
     * Check if the authenticated user is admin of the current organization.
     */
    function isCurrentOrganizationAdmin(): bool
    {
        return OrganizationService::isCurrentAdmin();
    }
}

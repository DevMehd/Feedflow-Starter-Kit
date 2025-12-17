<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SurveyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Survey $survey): bool
    {
        // Owner or member of the organization
        return $this->isMemberOfOrganization($user, $survey);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Survey $survey): bool
    {
        // Only the creator or admin of the organization
        return $user->id === $survey->user_id || $this->isAdminOfOrganization($user, $survey);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Survey $survey): bool
    {
        // Only the creator or admin of the organization
        return $user->id === $survey->user_id || $this->isAdminOfOrganization($user, $survey);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Survey $survey): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Survey $survey): bool
    {
        return false;
    }

    protected function isMemberOfOrganization(User $user, Survey $survey): bool
    {
        if ($user->id === $survey->organization->user_id) {
            return true;
        }

        return $user->organizations()
            ->where('organizations.id', $survey->organization_id)
            ->exists();
    }

    protected function isAdminOfOrganization(User $user, Survey $survey): bool
    {
        if ($user->id === $survey->organization->user_id) {
            return true;
        }

        return $user->organizations()
            ->where('organizations.id', $survey->organization_id)
            ->wherePivot('role', 'admin')
            ->exists();
    }
}


<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentOrganization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            $currentOrganizationId = session('current_organization_id');
            $currentOrganization = null;

            if ($currentOrganizationId) {
                // Verify user still has access to this organization
                $currentOrganization = $user->organizations()
                    ->where('organizations.id', $currentOrganizationId)
                    ->first();
            }

            // If no valid organization in session, select the first one
            if (!$currentOrganization) {
                $currentOrganization = $user->organizations()->first();
                
                if ($currentOrganization) {
                    session(['current_organization_id' => $currentOrganization->id]);
                }
            }

            // Share the current organization with all views
            View::share('currentOrganization', $currentOrganization);
            
            // Also make it available via the request
            $request->merge(['currentOrganization' => $currentOrganization]);
        }

        return $next($request);
    }
}

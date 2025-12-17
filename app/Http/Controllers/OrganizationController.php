<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\User;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = auth()->user()->organizations()
            ->with('owner')
            ->withCount('users')
            ->get();

        return view('organizations.index', [
            'organizations' => $organizations,
        ]);
    }

    public function create()
    {
        return view('organizations.create');
    }

    public function show(Organization $organization)
    {
        $this->authorize('view', $organization);

        $organization->load(['users', 'owner']);
        $membership = $organization->users->firstWhere('id', auth()->id());
        $isAdmin = $organization->user_id === auth()->id() 
            || ($membership && ($membership->pivot->role ?? null) === 'admin');

        return view('organizations.show', [
            'organization' => $organization,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $organization = Organization::create([
            'name'    => $validated['name'],
            'user_id' => auth()->id(),
        ]);

        // Link creator to the organization with admin role.
        $request->user()
            ->organizations()
            ->syncWithoutDetaching([$organization->id => ['role' => 'admin']]);

        // Set as current organization
        session(['current_organization_id' => $organization->id]);

        return redirect()->route('organizations.show', $organization)->with('success', 'Organization created successfully.');
    }

    public function update(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $organization->update([
            'name' => $validated['name'],
        ]);

        return redirect()->back()->with('success', 'Organization updated successfully.');
    }

    public function addMember(Request $request, Organization $organization)
    {
        $this->authorize('update', $organization);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'nullable|in:admin,member',
        ]);

        $user = User::where('email', $validated['email'])->first();
        $role = $validated['role'] ?? 'member';

        $alreadyMember = $organization->users()->where('user_id', $user->id)->exists();

        if ($alreadyMember) {
            $organization->users()->updateExistingPivot($user->id, ['role' => $role]);
        } else {
            $organization->users()->attach($user->id, ['role' => $role]);
        }

        return redirect()->back()->with('success', 'Member added successfully.');
    }

    public function removeMember(Organization $organization, User $user)
    {
        $this->authorize('update', $organization);

        // Cannot remove the owner
        if ($user->id === $organization->user_id) {
            return redirect()->back()->with('error', 'Cannot remove the owner of the organization.');
        }

        $organization->users()->detach($user->id);

        return redirect()->back()->with('success', 'Member removed successfully.');
    }

    public function edit(Organization $organization)
    {
        $this->authorize('update', $organization);

        return view('organizations.edit', [
            'organization' => $organization,
        ]);
    }

    public function switchTo(Organization $organization)
    {
        $this->authorize('view', $organization);

        session(['current_organization_id' => $organization->id]);

        return redirect()->back()->with('success', "Switched to {$organization->name}.");
    }

    public function destroy(Organization $organization)
    {
        $this->authorize('delete', $organization);

        // If deleting the current organization, clear the session
        if (session('current_organization_id') === $organization->id) {
            session()->forget('current_organization_id');
        }

        $organization->delete();

        return redirect()->route('dashboard')->with('success', 'Organization deleted successfully.');
    }
}

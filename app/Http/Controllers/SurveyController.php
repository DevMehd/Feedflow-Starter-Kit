<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        $organization = currentOrganization();

        if (!$organization) {
            return redirect()->route('organizations.index')
                ->with('error', 'Veuillez sélectionner une organisation.');
        }

        $surveys = Survey::where('organization_id', $organization->id)
            ->with(['user', 'questions'])
            ->latest()
            ->get();

        return view('surveys.index', [
            'surveys' => $surveys,
            'organization' => $organization,
        ]);
    }

    public function create()
    {
        $organization = currentOrganization();

        if (!$organization) {
            return redirect()->route('organizations.index')
                ->with('error', 'Veuillez sélectionner une organisation.');
        }

        return view('surveys.create', [
            'organization' => $organization,
        ]);
    }

    public function store(Request $request)
    {
        $organization = currentOrganization();

        if (!$organization) {
            return redirect()->route('organizations.index')
                ->with('error', 'Veuillez sélectionner une organisation.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_anonymous' => 'boolean',
        ]);

        $survey = Survey::create([
            'organization_id' => $organization->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
        ]);

        return redirect()->route('surveys.show', $survey)
            ->with('success', 'Sondage créé avec succès.');
    }

    public function show(Survey $survey)
    {
        $this->authorize('view', $survey);

        $survey->load(['questions', 'user', 'organization']);

        $canEdit = auth()->user()->can('update', $survey);

        return view('surveys.show', [
            'survey' => $survey,
            'canEdit' => $canEdit,
        ]);
    }

    public function edit(Survey $survey)
    {
        $this->authorize('update', $survey);

        return view('surveys.edit', [
            'survey' => $survey,
        ]);
    }

    public function update(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_anonymous' => 'boolean',
        ]);

        $survey->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'is_anonymous' => $validated['is_anonymous'] ?? false,
        ]);

        return redirect()->route('surveys.show', $survey)
            ->with('success', 'Sondage modifié avec succès.');
    }

    public function destroy(Survey $survey)
    {
        $this->authorize('delete', $survey);

        $survey->delete();

        return redirect()->route('surveys.index')
            ->with('success', 'Sondage supprimé avec succès.');
    }
}


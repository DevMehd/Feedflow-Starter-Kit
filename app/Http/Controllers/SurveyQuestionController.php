<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class SurveyQuestionController extends Controller
{
    public function create(Survey $survey)
    {
        // Verify user can manage this survey
        $this->authorize('update', $survey);

        return view('surveys.questions.create', [
            'survey' => $survey,
            'questionTypes' => SurveyQuestion::TYPES,
        ]);
    }

    public function store(Request $request, Survey $survey)
    {
        $this->authorize('update', $survey);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'question_type' => 'required|in:' . implode(',', array_keys(SurveyQuestion::TYPES)),
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:255',
        ]);

        // Clean options array (remove empty values)
        if (isset($validated['options'])) {
            $validated['options'] = array_values(array_filter($validated['options'], function ($option) {
                return !empty(trim($option));
            }));
        } else {
            $validated['options'] = [];
        }

        // Validate that choice questions have options
        if (in_array($validated['question_type'], [SurveyQuestion::TYPE_SINGLE_CHOICE, SurveyQuestion::TYPE_MULTIPLE_CHOICE])) {
            if (empty($validated['options']) || count($validated['options']) < 2) {
                return redirect()->back()
                    ->withErrors(['options' => 'Les questions à choix doivent avoir au moins 2 options.'])
                    ->withInput();
            }
        }

        $survey->questions()->create([
            'title' => $validated['title'],
            'question_type' => $validated['question_type'],
            'options' => $validated['options'],
            'is_required' => $validated['is_required'] ?? false,
        ]);

        return redirect()->route('surveys.show', $survey)
            ->with('success', 'Question ajoutée avec succès.');
    }

    public function edit(Survey $survey, SurveyQuestion $question)
    {
        $this->authorize('update', $survey);

        // Verify the question belongs to this survey
        if ($question->survey_id !== $survey->id) {
            abort(404);
        }

        return view('surveys.questions.edit', [
            'survey' => $survey,
            'question' => $question,
            'questionTypes' => SurveyQuestion::TYPES,
        ]);
    }

    public function update(Request $request, Survey $survey, SurveyQuestion $question)
    {
        $this->authorize('update', $survey);

        // Verify the question belongs to this survey
        if ($question->survey_id !== $survey->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'question_type' => 'required|in:' . implode(',', array_keys(SurveyQuestion::TYPES)),
            'is_required' => 'boolean',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string|max:255',
        ]);

        // Clean options array (remove empty values)
        if (isset($validated['options'])) {
            $validated['options'] = array_values(array_filter($validated['options'], function ($option) {
                return !empty(trim($option));
            }));
        } else {
            $validated['options'] = [];
        }

        // Validate that choice questions have options
        if (in_array($validated['question_type'], [SurveyQuestion::TYPE_SINGLE_CHOICE, SurveyQuestion::TYPE_MULTIPLE_CHOICE])) {
            if (empty($validated['options']) || count($validated['options']) < 2) {
                return redirect()->back()
                    ->withErrors(['options' => 'Les questions à choix doivent avoir au moins 2 options.'])
                    ->withInput();
            }
        }

        $question->update([
            'title' => $validated['title'],
            'question_type' => $validated['question_type'],
            'options' => $validated['options'],
            'is_required' => $validated['is_required'] ?? false,
        ]);

        return redirect()->route('surveys.show', $survey)
            ->with('success', 'Question modifiée avec succès.');
    }

    public function destroy(Survey $survey, SurveyQuestion $question)
    {
        $this->authorize('update', $survey);

        // Verify the question belongs to this survey
        if ($question->survey_id !== $survey->id) {
            abort(404);
        }

        $question->delete();

        return redirect()->route('surveys.show', $survey)
            ->with('success', 'Question supprimée avec succès.');
    }
}

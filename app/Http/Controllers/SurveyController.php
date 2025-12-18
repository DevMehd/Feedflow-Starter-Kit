<?php

namespace App\Http\Controllers;

use App\Actions\Survey\StoreSurveyQuestionAction;
use App\DTOs\SurveyQuestionDTO;
use App\DTOs\SurveyDTO;
use App\Http\Requests\Survey\StoreSurveyQuestionRequest;
use App\Models\Survey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Actions\Survey\StoreSurveyAction;
use App\Http\Requests\Survey\StoreSurveyRequest;

class SurveyController extends Controller
{

    public function create(Request $request)
    {
        $organization = null;

        if ($request->filled('organization_id')) {
            $organization = $request->user()?->organizations()->find($request->input('organization_id'));
        }

        return view('surveys.create', compact('organization'));
    }

    public function store(StoreSurveyRequest $request, StoreSurveyAction $action) : JsonResponse
    {
        // Build DTO from the validated request and call the action
        $dto = SurveyDTO::fromRequest($request);

        $survey = $action->handle($dto);

        return response()->json([
            'message' => 'Survey created successfully.',
            'data'    => $survey,
        ], 201);
    }
    
    public function storeQuestion(Survey $survey, StoreSurveyQuestionRequest $request, StoreSurveyQuestionAction $action): RedirectResponse
    {
        // Build a SurveyQuestionDTO from the validated request and the parent survey id
        $dto = SurveyQuestionDTO::fromRequest($request, $survey->id);
        $action->handle($dto);

        return redirect()->back()->with('success', 'Question ajoutée.');
    }
    
}
<?php

namespace App\Http\Controllers;

use App\Actions\Survey\StoreSurveyAction;
use App\Http\Requests\Survey\StoreSurveyRequest;
use App\DTOs\SurveyDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    /**
     * Show survey creation form. If `organization_id` is present in the query
     * string we try to load the organization for pre-filling the form.
     */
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
}

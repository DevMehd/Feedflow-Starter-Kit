<?php

namespace App\Http\Controllers;

use App\Actions\Survey\StoreSurveyAction;
use App\Http\Requests\Survey\StoreSurveyRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function store(StoreSurveyRequest $request, StoreSurveyAction $action) : JsonResponse
    {
        $survey = $action->execute($request);

        return response()->json([
            'message' => 'Survey created successfully.',
            'data'    => $survey,
        ], 201);
    }
}

<?php

namespace App\Http\Controllers;

use App\Actions\Survey\StoreSurveyQuestionAction;
use App\DTOs\SurveyDTO;
use App\Http\Requests\Survey\StoreSurveyQuestionRequest;
use App\Models\Survey;
use Illuminate\Http\RedirectResponse;

class SurveyController extends Controller
{
    public function storeQuestion(
        Survey $survey,
        StoreSurveyQuestionRequest $request,
        StoreSurveyQuestionAction $action
    ): RedirectResponse {

        

        $dto = SurveyDTO::fromRequest($request, $survey->id);
        $action->handle($dto);

        return redirect()->back()->with('success', 'Question ajoutée.');
    }
}

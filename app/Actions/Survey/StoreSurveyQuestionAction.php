<?php

namespace App\Actions\Survey;

use App\DTOs\SurveyDTO;
use App\Models\SurveyQuestion;
use Illuminate\Support\Facades\DB;

final class StoreSurveyQuestionAction
{
    public function handle(SurveyDTO $dto): SurveyQuestion
    {
        return DB::transaction(function () use ($dto) {
            return SurveyQuestion::create([
                'survey_id' => $dto->survey_id,
                'title' => $dto->title,
                'question_type' => $dto->question_type,
                'options' => $dto->options,
            ]);
        });
    }
}



<?php

namespace App\DTOs;

use App\Http\Requests\Survey\StoreSurveyQuestionRequest;

class SurveyDTO
{
    public function __construct(
        public readonly int $survey_id,
        public readonly string $title,
        public readonly string $question_type,
        public readonly ?array $options,
    ) {}

    public static function fromRequest(StoreSurveyQuestionRequest $request, int $surveyId): self
    {
        return new self(
            survey_id: $surveyId,
            title: $request->title,
            question_type: $request->question_type,
            options: $request->options,
        );
    }
}

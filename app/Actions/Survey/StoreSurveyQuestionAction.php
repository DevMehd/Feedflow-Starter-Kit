<?php

namespace App\Actions\Survey;

use App\DTOs\SurveyDTO;
use App\Models\SurveyQuestion;
use Illuminate\Support\Facades\DB;

final class StoreSurveyQuestionAction
{
    public function __construct()
    {
    }

    /**
     * Crée une question pour un sondage
     */
    public function handle(SurveyDTO $dto): SurveyQuestion
    {
        return DB::transaction(function () use ($dto) {

            // Création de la question liée au survey
            $question = SurveyQuestion::create([
                'survey_id' => $dto->survey_id,
                'label'     => $dto->label,
                'type'      => $dto->type,
                'data'      => $dto->data,
            ]);

            return $question;
        });
    }
}

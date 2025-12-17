<?php
namespace App\Actions\Survey;

use App\DTOs\SurveyDTO;
use Illuminate\Support\Facades\DB;
use App\Models\Survey;

final class StoreSurveyAction
{
    public function __construct() {}

    /**
     * Store a Survey
     * @param SurveyDTO $dto
     * @return array
     */
    public function handle(SurveyDTO $dto): array
    {
        return DB::transaction(function () use ($dto) {
            $survey = Survey::create([
                'user_id'        => $dto->user_id,
                'organization_id'=> $dto->organization_id,
                'title'          => $dto->title,
                'description'    => $dto->description,
                'start_date'     => $dto->start_date,
                'end_date'       => $dto->end_date,
                'is_anonymous'   => $dto->is_anonymous,
            ]);
            
            return $survey->toArray();
        });
    }
}

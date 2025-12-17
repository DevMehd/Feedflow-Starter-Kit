<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get first organization and user
        $organization = Organization::first();
        $user = User::first();

        if (!$organization || !$user) {
            $this->command->error('No organization or user found. Please seed organizations first.');
            return;
        }

        // Create a survey
        $survey = Survey::create([
            'organization_id' => $organization->id,
            'user_id' => $user->id,
            'title' => 'Sondage de satisfaction 2025',
            'description' => 'Nous aimerions connaître votre avis sur nos services afin de les améliorer.',
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'is_anonymous' => false,
        ]);

        // Add questions with different types

        // 1. Single choice question
        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'title' => 'Comment évaluez-vous notre service client ?',
            'question_type' => SurveyQuestion::TYPE_SINGLE_CHOICE,
            'options' => [
                'Excellent',
                'Bon',
                'Moyen',
                'Médiocre',
                'Très mauvais'
            ],
            'is_required' => true,
        ]);

        // 2. Multiple choice question
        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'title' => 'Quels services utilisez-vous régulièrement ? (plusieurs réponses possibles)',
            'question_type' => SurveyQuestion::TYPE_MULTIPLE_CHOICE,
            'options' => [
                'Support technique',
                'Formations',
                'Consultation',
                'Documentation en ligne',
                'Webinaires'
            ],
            'is_required' => false,
        ]);

        // 3. Text question
        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'title' => 'Quelles améliorations suggéreriez-vous ?',
            'question_type' => SurveyQuestion::TYPE_TEXT,
            'options' => [],
            'is_required' => false,
        ]);

        // 4. Scale question
        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'title' => 'Sur une échelle de 1 à 10, quelle est la probabilité que vous nous recommandiez ?',
            'question_type' => SurveyQuestion::TYPE_SCALE,
            'options' => [],
            'is_required' => true,
        ]);

        // 5. Another single choice
        SurveyQuestion::create([
            'survey_id' => $survey->id,
            'title' => 'Depuis combien de temps utilisez-vous nos services ?',
            'question_type' => SurveyQuestion::TYPE_SINGLE_CHOICE,
            'options' => [
                'Moins de 3 mois',
                '3 à 6 mois',
                '6 mois à 1 an',
                '1 à 2 ans',
                'Plus de 2 ans'
            ],
            'is_required' => true,
        ]);

        $this->command->info("✅ Survey created with {$survey->questions->count()} questions!");
    }
}

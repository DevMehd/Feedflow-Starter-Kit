<?php

namespace App\Http\Requests\Survey;

use Illuminate\Foundation\Http\FormRequest;

class DeleteSurveyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // If a survey route parameter exists, treat this as an update check
        $survey = $this->route('survey');
        if ($survey) {
            return $this->user()?->can('update', $survey);
        }

        // For store requests, determine organization from request input or session
        $organizationId = $this->input('organization_id') ?? session('organization_id');

        if (! $organizationId) {
            return false;
        }

        return $this->user()?->organizations()
            ->where('organizations.id', $organizationId)
            ->exists();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}

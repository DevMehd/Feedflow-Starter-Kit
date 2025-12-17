<?php

namespace App\Http\Requests\Survey;
use App\Models\Survey;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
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
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string'],
            'start_date'   => ['required', 'date'],
            'end_date'     => ['required', 'date', 'after:start_date'],
            'is_anonymous' => ['required', 'boolean'],
        ];
    }
}

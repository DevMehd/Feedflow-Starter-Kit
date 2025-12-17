<?php

namespace App\Http\Requests\Survey;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // On autorise la requête, la vraie sécurité se fera dans le Controller (Policy)
        // avec $this->authorize(...) sur le Survey.
        return true;
    }

    public function rules(): array
    {
        return [
            // Le texte de la question (à adapter si ton champ s'appelle "title" ou "question")
            'label' => ['required', 'string', 'max:255'],

            // Type de question demandé par le backlog
            'type'  => ['required', 'in:radio,checkbox,text,scale'],

            /**
             * data :
             * - checkbox / radio : options (JSON/array)
             * - text / scale : peut être null
             */
            'data'  => ['nullable', 'array'],

            // Chaque option doit être une string (ex: ["Très bien", "Bien", "Moyen", ...])
            'data.*' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Le libellé de la question est obligatoire.',
            'type.in' => 'Le type doit être : radio, checkbox, text ou scale.',
            'data.array' => 'Les options doivent être un tableau.',
            'data.*.required' => 'Chaque option doit être renseignée.',
        ];
    }
}

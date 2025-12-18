<?php

namespace App\Http\Requests\Survey;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // On autorise la requete la vraie securite se fera dans le Controller
    
        return true;
    }

    public function rules(): array
    {
        return [
            // Le texte de la question
            'label' => ['required', 'string', 'max:255'],

            // Type de question demande par le backlog
            'type'  => ['required', 'in:radio,checkbox,text,scale'],

            'data'  => ['nullable', 'array'],

            // Chaque option doit etre une string 
            'data.*' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Le libelle de la question est obligatoire.',
            'type.in' => 'Le type doit etre : radio, checkbox, text ou scale.',
            'data.array' => 'Les options doivent etre un tableau.',
            'data.*.required' => 'Chaque option doit etre renseignee.',
        ];
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyQuestion extends Model
{
    use HasFactory;

    // Types de questions disponibles
    public const TYPE_SINGLE_CHOICE = 'single_choice';
    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public const TYPE_TEXT = 'text';
    public const TYPE_SCALE = 'scale';

    public const TYPES = [
        self::TYPE_SINGLE_CHOICE => 'Choix unique (radio)',
        self::TYPE_MULTIPLE_CHOICE => 'Choix multiple (checkbox)',
        self::TYPE_TEXT => 'Texte libre',
        self::TYPE_SCALE => 'Échelle de 1 à 10',
    ];

    protected $table = 'survey_questions';
    public $timestamps = true;

    protected $fillable = [
        'survey_id',
        'title',
        'question_type',
        'options',
        'is_required',
    ];

    protected $casts = [
        'options' => 'array', // JSON <-> array automatiquement
        'is_required' => 'boolean',
    ];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Vérifie si la question nécessite des options (choix)
     */
    public function needsOptions(): bool
    {
        return in_array($this->question_type, [
            self::TYPE_SINGLE_CHOICE,
            self::TYPE_MULTIPLE_CHOICE,
        ]);
    }

    /**
     * Retourne le libellé du type de question
     */
    public function getTypeLabel(): string
    {
        return self::TYPES[$this->question_type] ?? 'Inconnu';
    }
}

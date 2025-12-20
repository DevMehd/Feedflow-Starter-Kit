<?php

namespace App\DTOs;

use Illuminate\Http\Request;

final class SurveyDTO
{
    private function __construct(
        public readonly int $user_id,
        public readonly int $organization_id,
        public readonly string $title,
        public readonly string $description,
        public readonly string $start_date,
        public readonly string $end_date,
        public readonly bool $is_anonymous,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->user()->id,
            organization_id: $request->input('organization_id'),
            title: $request->input('title'),
            description: $request->input('description'),
            start_date: $request->input('start_date'),
            end_date: $request->input('end_date'),
            is_anonymous: $request->input('is_anonymous'),
        );
    }
}

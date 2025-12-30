<?php

namespace App\Http\Requests\FeedAnalysis;

use Illuminate\Foundation\Http\FormRequest;

class FeedAnalysisRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'site_id' => ['required', 'integer', 'exists:sites,id'],
            'breakdown_as' => ['required', 'string'],
            'breakdown_number' => ['nullable', 'string'],
            'duration' => ['nullable', 'string'],
        ];
    }
}

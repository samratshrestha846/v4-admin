<?php

namespace App\Http\Requests\FeedAnalysis;

class FeedAnalysisRequestDTO
{
    public function __construct(
        public int $siteId,
        public string $breakdownAs,
        public ?int $breakdownNumber,
        public ?string $duration,
    ) {}
}

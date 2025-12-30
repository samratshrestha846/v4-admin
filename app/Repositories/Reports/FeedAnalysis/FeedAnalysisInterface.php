<?php

namespace App\Repositories\Reports\FeedAnalysis;

use App\Http\Requests\FeedAnalysis\FeedAnalysisRequestDTO;

/**
 * @FeedAnalysisInterface
 */
interface FeedAnalysisInterface
{
    public function get(FeedAnalysisRequestDTO $requestDTO);
}

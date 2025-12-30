<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Resources\EndOfRunResource;
use Modules\Horticulture\Repositories\EndOfRunMessage\EndOfRunRepositoryInterface;

class EndOfRunRequestService extends BaseRequestService
{
    public function __construct(private EndOfRunRepositoryInterface $endOfRunRepository)
    {
        $this->jsonResource = new EndOfRunResource([]);
    }

    public function getEndOfRunMessage(Request $request, int $udoseAgId, int $sessionId): Model|JsonResource
    {
        return $this->toJsonResource($this->endOfRunRepository->getEndOfRunWhere($request, $udoseAgId, $sessionId));
    }
}

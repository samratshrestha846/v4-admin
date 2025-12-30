<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Resources\StartMessageResource;
use Modules\Horticulture\Repositories\StartMessage\StartMessageRepositoryInterface;

class StartMessageRequestService extends BaseRequestService
{
    public function __construct(private StartMessageRepositoryInterface $startMessageRepository)
    {
        $this->jsonResource = new StartMessageResource([]);
    }

    public function getStartMessage(Request $request, int $udoseAgId, int $sessionId): Model|JsonResource
    {
        return $this->toJsonResource($this->startMessageRepository->getStartMessageWhere($request, $udoseAgId, $sessionId));
    }
}

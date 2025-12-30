<?php

namespace App\Services\RequestServices\CeresTag;

use App\Constants\Constants;
use App\Http\Requests\CeresTag\CeresTagAlertWebhookRequestDTO;
use App\Http\Resources\CeresTag\CeresTagAlertResource;
use App\Models\CeresTag\CeresTagDetail;
use App\Models\ErrorLog;
use App\Repositories\CeresTag\CeresTagAlertRepositoryInterface;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * @CeresTagRequestService
 */
class CeresTagAlertRequestService extends BaseRequestService
{
    public function __construct(protected CeresTagAlertRepositoryInterface $ceresTagAlertRepository, protected CeresTagRepositoryInterface $ceresTagRepository)
    {
        $this->jsonResource = new CeresTagAlertResource([]);
    }

    public function create(CeresTagAlertWebhookRequestDTO $ceresTagAlertData)
    {
        try {
            $customerPropertyId = CeresTagDetail::query()->where('esn',
                $ceresTagAlertData->esn)->first()->customer_property_id;
            $this->ceresTagAlertRepository->create($ceresTagAlertData->toArray() + ['customer_property_id' => $customerPropertyId]);
        } catch (Exception $exception) {
            ErrorLog::query()->create([
                'error' => 'Failed to create cerestag alert: '.json_encode($ceresTagAlertData).
                    ' with error: '.$exception->getMessage().' at '.$exception->getFile().' line '.
                    $exception->getLine(),
            ]);
        }
    }

    public function getListByCeresTagId(int $ceresTagId, ?string $asOfDateFrom = null, ?string $asOfDateTo = null): LengthAwarePaginator
    {
        /** @var CeresTagDetail $ceresTag */
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);

        return $this->paginationToResource($this->ceresTagAlertRepository->getPaginated(Constants::DEFAULT_PAGE_SIZE, function (Builder $builder) use ($ceresTag, $asOfDateFrom, $asOfDateTo) {
            $builder->where('esn', $ceresTag->esn)
                ->orderBy('id', 'DESC');
            if ($asOfDateFrom) {
                $builder->where('alert_timestamp', '>=', $asOfDateFrom);
            }
            if ($asOfDateTo) {
                $builder->where('alert_timestamp', '<=', $asOfDateTo);
            }
            if ($ceresTag->last_animal_updated_at) {
                $builder->where('alert_timestamp', '>=', $ceresTag->last_animal_updated_at);
            }
        }));
    }
}

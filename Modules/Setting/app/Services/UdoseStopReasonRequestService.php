<?php

declare(strict_types=1);

namespace Modules\Setting\Services;

use App\Exceptions\CustomException;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Setting\Enums\UdoseStopReasonStatus;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonListDTO;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonReportRequestDTO;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonRequest;
use Modules\Setting\Http\Requests\UdoseStopReason\UdoseStopReasonRequestDTO;
use Modules\Setting\Http\Resources\UdoseStopReason\UdoseStopReasonResource;
use Modules\Setting\Models\UdoseStopReason;
use Modules\Setting\Repositories\UdoseStopReason\UdoseStopReasonRepositoryInterface;
use Modules\Site\Repositories\Udose\UdoseRepository;

class UdoseStopReasonRequestService extends BaseRequestService
{
    public function __construct(
        private readonly UdoseStopReasonRepositoryInterface $udoseStopReasonRepository,
        private readonly UdoseRepository $udoseRepository
    ) {
        $this->jsonResource = new UdoseStopReasonResource([]);
    }

    /**
     * @throws CustomException
     */
    public function create(UdoseStopReasonRequest $request): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(closure: function () use ($request) {
                $udoseStopReasonDTO = $request->toDTO();

                if (! ($udoseStopReasonDTO->status === UdoseStopReasonStatus::MANUALLY_STOPPED)) {
                    $this->udoseRepository->updateSetting($request, $udoseStopReasonDTO->siteId);
                    $udoseStopReasonDTO->status = UdoseStopReasonStatus::PENDING;
                }

                return $this->udoseStopReasonRepository->create($udoseStopReasonDTO->toArray());
            }));
    }

    public function getList(UdoseStopReasonListDTO $listDto): LengthAwarePaginator
    {
        return $this->paginationToResource($this->udoseStopReasonRepository->getPaginated(
            pageSize: $listDto->pageSize,
            closure: function (Builder $builder) use ($listDto) {
                /** @var UdoseStopReason $builder */
                $builder->with(['user:id,first_name,last_name,email'])
                    ->forSite($listDto->siteId)
                    ->forCustomer($listDto->customerId)
                    ->forCustomerProperty($listDto->customerPropertyId)
                    ->sortBy($listDto->sort, $listDto->direction);
            }));
    }

    public function getDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->udoseStopReasonRepository->getById($id));
    }

    public function update(UdoseStopReasonRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->udoseStopReasonRepository->update($requestDTO->toArray(), $id));
    }

    public function destroy(int $id): void
    {
        $this->udoseStopReasonRepository->delete($id);
    }

    public function getExportData(UdoseStopReasonReportRequestDTO $requestDTO): Builder
    {
        return $this->udoseStopReasonRepository->getExportQuery(
            closure: function (Builder $builder) use ($requestDTO) {
                /** @var UdoseStopReason $builder */
                $builder->with([
                    'user:id,first_name,last_name',
                    'site:id,name,customer_property_id',
                    'site.customerProperty:id,name,customer_id',
                    'site.customerProperty.customer:id,business_name',
                ])
                    ->forSite($requestDTO->siteId)
                    ->forCustomer($requestDTO->customerId)
                    ->forCustomerProperty($requestDTO->customerPropertyId)
                    ->forCreatedDate($requestDTO->dateFrom, $requestDTO->dateTo);
            });
    }
}

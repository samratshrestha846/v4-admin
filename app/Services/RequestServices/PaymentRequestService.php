<?php

namespace App\Services\RequestServices;

use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Requests\Payment\PaymentRequestDTO;
use App\Http\Resources\Payment\PaymentResource;
use App\Repositories\Payment\PaymentRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

class PaymentRequestService extends BaseRequestService
{
    public function __construct(private PaymentRepositoryInterface $paymentRepository)
    {
        $this->jsonResource = new PaymentResource([]);
    }

    /**
     * @throws CustomException
     */
    public function create(PaymentRequestDTO $paymentRequestDTO): Model
    {
        return $this->paymentRepository->create($paymentRequestDTO->toArray());
    }

    /**
     * @throws CustomException
     */
    public function update(PaymentRequestDTO $paymentRequestDTO, int $id): Model
    {
        return $this->paymentRepository->update($paymentRequestDTO->toArray(), $id);
    }

    public function delete(Request $request, int $id): void
    {
        $this->paymentRepository->delete($id);
    }

    public function getPaymentList(Request $request): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->paymentRepository->getPaginated(
                $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
                function (Builder $builder) {
                    $builder->with('referrer')
                        ->orderBy('id', 'DESC');
                }
            )
        );
    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->paymentRepository->getById($id));
    }
}

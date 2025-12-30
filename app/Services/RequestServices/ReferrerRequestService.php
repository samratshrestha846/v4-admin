<?php

namespace App\Services\RequestServices;

use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Constants\Status;
use App\Criterias\CustomerListCriteria;
use App\Criterias\ReferrerContractListCriteria;
use App\Criterias\ReferrerListCriteria;
use App\Criterias\SaleListCriteria;
use App\Exceptions\CustomException;
use App\Http\Requests\Referrer\ReferrerContractListRequestDTO;
use App\Http\Requests\Referrer\ReferrerListRequestDTO;
use App\Http\Requests\Referrer\ReferrerRequestDTO;
use App\Http\Requests\Sale\SaleListRequestDTO;
use App\Http\Resources\Payment\PaymentResource;
use App\Http\Resources\Referrer\ReferrerContractResource;
use App\Http\Resources\Referrer\ReferrerResource;
use App\Http\Resources\Referrer\ReferrerShortResource;
use App\Http\Resources\Sale\SaleResource;
use App\Models\Referrer;
use App\Repositories\Customer\CustomerRepository;
use App\Repositories\Payment\PaymentRepositoryInterface;
use App\Repositories\Referrer\ReferrerContractRepositoryInterface;
use App\Repositories\Referrer\ReferrerRepositoryInterface;
use App\Repositories\Role\RoleRepository;
use App\Repositories\Sale\SaleRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepository;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Http\Responses\Customer\CustomerResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

class ReferrerRequestService extends BaseRequestService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly ReferrerRepositoryInterface $referrerRepository,
        private readonly ReferrerContractRepositoryInterface $referrerContractRepository,
        private readonly CustomerRepository $customerRepository,
        private readonly SaleRepository $saleRepository,
        private readonly PaymentRepositoryInterface $paymentRepository,
    ) {
        $this->jsonResource = new ReferrerResource([]);
    }

    public function getList(ReferrerListRequestDTO $listReferrerRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->referrerRepository->getPaginated(
                $listReferrerRequestDTO->pageSize,
                function (Builder $builder) {
                    $builder->with('user');
                },
                new ReferrerListCriteria($listReferrerRequestDTO)
            )
        );
    }

    public function getDropdownList(): AnonymousResourceCollection
    {
        return ReferrerShortResource::collection(
            $this->referrerRepository->getAll(function (Builder $query) {
                $query->with('user');
            })
        );
    }

    /**
     * @throws CustomException
     */
    public function create(
        ReferrerRequestDTO $referrerRequestDTO,
        array $userData,
        Request $request
    ): JsonResource|Model {
        $referrerRequestDTO->setContractFile($this->fileUploadInS3($request));

        return $this->jsonResource->make(
            $this->dbTransaction(function () use ($referrerRequestDTO, $userData) {
                $role = App::make(RoleRepository::class)->getRoleByName(RoleConstants::ROLE_REFERRER);
                $userData['password'] = Hash::make(Str::random(5));
                $userData['platforms'] = [Platform::UHUB->value];
                $userData['status'] = Status::ACTIVE;
                /** @var User $user */
                $user = $this->userRepository->create($userData);
                $user->roles()->attach($role);

                return $user->referrer()->create($referrerRequestDTO->toArray());
            })
        );
    }

    private function fileUploadInS3(Request $request): string
    {
        $file = $request->file('contract_file');
        if ($file) {
            $filename = time().$file->getClientOriginalName();
            $filePath = 'contract-files/'.$filename;
            Storage::disk('s3')->put($filePath, file_get_contents($file));

            return $filePath;
        }

        return '';
    }

    public function getDetail(int $id): JsonResource|Model
    {
        return $this->jsonResource->make($this->referrerRepository->getById($id));
    }

    /**
     * @throws CustomException
     */
    public function update(
        ReferrerRequestDTO $referrerRequestDTO,
        array $userData,
        Request $request,
        int $id
    ): JsonResource|Model {
        $referrerRequestDTO->setContractFile($this->fileUploadInS3($request));

        return $this->jsonResource->make(
            $this->dbTransaction(function () use ($referrerRequestDTO, $userData, $id) {
                /** @var Referrer $referrer */
                $referrer = $this->referrerRepository->update($referrerRequestDTO->toArray(), $id);
                $referrer->user()->update($userData);

                return $referrer;
            })
        );
    }

    public function getContractHistoryByReferrerId(ReferrerContractListRequestDTO $referrerContractListRequestDTO
    ): LengthAwarePaginator {
        $contractHistoryCollections = $this->referrerContractRepository->getPaginated(
            $referrerContractListRequestDTO->pageSize,
            null,
            new ReferrerContractListCriteria($referrerContractListRequestDTO)
        );
        $contractHistoryCollections->setCollection(
            $this->paginationItemsToResource(
                $contractHistoryCollections->items(),
                new ReferrerContractResource([])
            )
        );

        return $contractHistoryCollections;
    }

    public function getCustomerByReferrerId(CustomerListRequestDTO $requestDTO, int $id): LengthAwarePaginator
    {
        $customerList = $this->customerRepository->getAllCustomers($requestDTO, function ($query) use ($id) {
            $query->where(CustomerColumnConstant::REFERRER_ID, $id);
        }, (new CustomerListCriteria($requestDTO)));

        return $customerList->setCollection(
            $this->paginationItemsToResource(
                $customerList->items(),
                new CustomerResource([])
            )
        );
    }

    public function getCustomerCount(int $id): array
    {
        return [
            'active_customer' => $this->customerRepository->getCountByReferrerId($id, Status::ACTIVE),
            'inactive_customer' => $this->customerRepository->getCountByReferrerId($id, (bool) Status::INACTIVE),
        ];
    }

    public function getSaleList(SaleListRequestDTO $request, int $id): LengthAwarePaginator
    {
        $paginatedSales = ($this->saleRepository->getPaginated(
            $request->pageSize,
            function (Builder $query) use ($id) {
                $query->where('referrer_id', $id);
            },
            new SaleListCriteria($request)
        ));

        return $paginatedSales->setCollection(
            $this->paginationItemsToResource($paginatedSales->items(), new SaleResource([]))
        );
    }

    public function getPaymentList(Request $request, $id): LengthAwarePaginator
    {
        $paginatedPayments = ($this->paymentRepository->getAllByReferrerId(
            $id,
            $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            function (Builder $builder) {
                return $builder->orderBy('id', 'DESC');
            }
        )
        );

        return $paginatedPayments->setCollection(
            $this->paginationItemsToResource(
                $paginatedPayments->items(),
                new PaymentResource([])
            )
        );
    }
}

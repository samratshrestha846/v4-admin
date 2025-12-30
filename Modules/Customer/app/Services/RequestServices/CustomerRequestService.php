<?php

namespace Modules\Customer\Services\RequestServices;

use App\Constants\RoleConstants;
use App\Criterias\CustomerListCriteria;
use App\Exceptions\CustomException;
use App\Jobs\Mail\CustomerOnboardingMailJob;
use App\Repositories\Customer\CustomerInterface;
use App\Repositories\CustomerProperty\CustomerPropertyRepository;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Events\UserCreated;
use Modules\Auth\Http\Requests\User\UserRequestDTO;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepositoryInterface;
use Modules\Customer\Events\CustomerCreated;
use Modules\Customer\Events\CustomerUpdated;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Http\Requests\Customer\CustomerRequestDTO;
use Modules\Customer\Http\Requests\Customer\OnboardingEmailDTO;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyRequestDTO;
use Modules\Customer\Http\Responses\Customer\CustomerResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Spatie\Permission\Models\Role;

class CustomerRequestService extends BaseRequestService
{
    public function __construct(
        protected CustomerInterface $customerInterface,
        protected CustomerPropertyRepository $repository,
        protected UserRepositoryInterface $userRepository
    ) {
        $this->jsonResource = new CustomerResource([]);
    }

    public function getAllCustomers(CustomerListRequestDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->customerInterface->getAllCustomers($requestDTO, function (Builder $builder) {
                $builder->with('referrer', 'user', 'creditAccount')
                    ->orderByDesc(CustomerColumnConstant::ID);
            }, new CustomerListCriteria($requestDTO))
        );
    }

    public function getCustomerDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->customerInterface->getCustomerDetail($request, $id));
    }

    /**
     * @throws CustomException
     */
    public function customerOnBoarding(
        CustomerRequestDTO $customerRequestDTO,
        CustomerPropertyRequestDTO $customerPropertyRequestDTO,
        UserRequestDTO $userRequestDTO,
        array $notificationSettings,
        UserRequestDTO ...$siteManagerRequestDTOs
    ): Model|JsonResource {
        $roles = Role::all();

        return $this->toJsonResource(
            $this->dbTransaction(
                function () use (
                    $customerRequestDTO,
                    $customerPropertyRequestDTO,
                    $userRequestDTO,
                    $siteManagerRequestDTOs,
                    $roles,
                ) {
                    /** @var Customer $customer */
                    $customer = $this->store($customerRequestDTO);
                    /** @var CustomerProperty $customerProperty */
                    $customerProperty = $customer->customerProperties()->create($customerPropertyRequestDTO->toArray());
                    /** @var User $customerOwner */
                    $attributes = $userRequestDTO->toArray();
                    $tempPassword = $this->generateTemporaryPassword();
                    $attributes[UserColumnConstant::PASSWORD] = Hash::make($tempPassword);
                    $attributes[UserColumnConstant::CUSTOMER_ID] = $customer->id;
                    $attributes[UserColumnConstant::PLATFORMS] = [Platform::UHUB->value];

                    $customerRoleId = $roles->where('name', RoleConstants::ROLE_CUSTOMER)->first()->id;

                    /** @var User $customerUser */
                    $customerUser = $this->userRepository->create($attributes);

                    event(new UserCreated($customerUser, [$customerRoleId], $tempPassword, config('mail.customer_onboarding_mail')));

                    $siteManagerRoleId = $roles->where('name', RoleConstants::ROLE_STATION_MANAGER)->first()->id;
                    foreach ($siteManagerRequestDTOs as $siteManagerRequestDTO) {
                        $siteManagerAttributes = $siteManagerRequestDTO->toArray();

                        $tempPassword = $this->generateTemporaryPassword();
                        $siteManagerAttributes[UserColumnConstant::PASSWORD] = Hash::make($tempPassword);
                        $siteManagerAttributes[UserColumnConstant::CUSTOMER_ID] = $customer->id;
                        $siteManagerAttributes[UserColumnConstant::PLATFORMS] = [Platform::UHUB->value];

                        /** @var User $customerSiteManager */
                        $customerSiteManager = $this->userRepository->create($siteManagerAttributes);

                        event(new UserCreated($customerSiteManager, [$siteManagerRoleId], $tempPassword, config('mail.customer_onboarding_mail')));

                        $customerProperty->managers()->attach($customerSiteManager->id);
                    }

                    return $customer;
                }
            )
        );
    }

    public function store(CustomerRequestDTO $customerRequestDTO): Model|JsonResource
    {
        $customer = $this->customerInterface->store($customerRequestDTO->toArray());
        event(new CustomerCreated($customer));

        return $customer;
    }

    private function generateTemporaryPassword(): string
    {
        return Str::random(10);
    }

    public function sendOnboardingEmail(OnboardingEmailDTO $onboardingEmailDTO): Customer
    {
        $onboardingEmailDTO->senderSnapshot = $this->getUserSnapshot();
        CustomerOnboardingMailJob::dispatch($onboardingEmailDTO);

        /** @var Customer */
        return $this->customerInterface->getById($onboardingEmailDTO->customerId);
    }

    private function getUserSnapshot(): ?array
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => trim($user->first_name.' '.$user->last_name),
            'email' => $user->email,
        ];
    }

    /**
     * @throws CustomException
     */
    public function update(CustomerRequestDTO $customerRequestDTO, int $id): Model|JsonResource
    {

        return $this->dbTransaction(function () use ($customerRequestDTO, $id) {
            /** @var Customer $customer */
            $customer = $this->customerInterface->getById($id);
            $customerClone = $customer->replicate();
            $customer->update($customerRequestDTO->toArray());
            event(new CustomerUpdated($customer, $customerClone));

            return $customer;
        });
    }
}

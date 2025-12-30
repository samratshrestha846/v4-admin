<?php

namespace Modules\Customer\Services\RequestServices;

use App\Constants\Status;
use App\Criterias\CustomerPropertyCriteria;
use App\Exceptions\CustomException;
use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use App\Repositories\CustomerProperty\CustomerPropertyRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyListDTO;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyRequestDTO;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyCeresTagIdentifierResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyResource;
use Modules\Customer\Http\Responses\CustomerProperty\CustomerPropertyShortResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Customer\Models\CustomerProperty;
use Modules\Setting\Criterias\AgriwebbLivestockCriterias;
use Modules\Setting\Http\Requests\AgriwebbLivestock\AgriwebbLivestockListDTO;
use Modules\Setting\Models\Concerns\ColumnConstants\AgriwebbLivestockColumnConstants;
use Modules\Setting\Repositories\AgriwebbLivestock\AgriwebbLivestockRepositoryInterface;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use Modules\Site\Repositories\Site\SiteGeoLocation\SiteGeoPointRepositoryInterface;

class CustomerPropertyRequestService extends BaseRequestService
{
    public function __construct(
        protected CustomerPropertyRepositoryInterface $customerPropertyInterface,
        protected SiteGeoPointRepositoryInterface $siteGeoLocationRepository,
        protected AgriwebbLivestockRepositoryInterface $agriwebbLivestockRepository,
    ) {
        $this->jsonResource = new CustomerPropertyResource([]);
    }

    /**
     * @throws CustomException
     */
    public function create(CustomerPropertyRequestDTO $requestDTO, array $customerPropertyManagers, array $territoryManagers = [])
    {
        return $this->dbTransaction(function () use ($requestDTO, $customerPropertyManagers, $territoryManagers) {
            /** @var $customerProperty CustomerProperty */
            $customerProperty = $this->customerPropertyInterface->create($requestDTO->toArray());
            $customerProperty->managers()->attach($this->getPropertyUsersWithValues($customerPropertyManagers, 0));
            $customerProperty->territoryManagers()->attach($this->getPropertyUsersWithValues($territoryManagers, 1));

            return $customerProperty;
        });
    }

    private function getPropertyUsersWithValues($userIds, $mappingValue): array
    {
        $newArray = [];
        foreach ($userIds as $userId) {
            $newArray[] = ['user_id' => $userId, 'is_territory_manager' => $mappingValue];
        }

        return $newArray;
    }

    /**
     * @throws CustomException
     */
    public function update(CustomerPropertyRequestDTO $requestDTO, int $id, $customerPropertyManagers, array $territoryManagers = [])
    {
        return $this->dbTransaction(function () use ($requestDTO, $id, $customerPropertyManagers, $territoryManagers) {
            /** @var $customerProperty CustomerProperty */
            $customerProperty = $this->customerPropertyInterface->update($requestDTO->toArray(), $id);

            $customerProperty->managers()->detach($customerProperty->managers->pluck('id')->toArray());
            $customerProperty->managers()->attach($this->getPropertyUsersWithValues($customerPropertyManagers, 0));

            $customerProperty->territoryManagers()->detach($customerProperty->territoryManagers->pluck('id')->toArray());
            $customerProperty->territoryManagers()->attach($this->getPropertyUsersWithValues($territoryManagers, 1));

            return $customerProperty;
        });
    }

    public function updateCeresTagSettings(Request $request, int $id, array $settings): Model|CustomerProperty
    {
        /** @var $customerProperty CustomerProperty */
        $customerProperty = $this->customerPropertyInterface->getById($id);
        $customerProperty->settings = $settings;

        $customerProperty->save();

        return $customerProperty;
    }

    public function getAllCustomerPropertyDropdown(CustomerPropertyListDTO $customerPropertyRequestDTO): Collection|array|\Illuminate\Support\Collection
    {
        $customerProperties = $this->customerPropertyInterface->getAll(
            closure: function ($builder) {
                $builder->where(CustomerPropertyColumnConstant::IS_ACTIVE, Status::ACTIVE);
            },
            criterias: new CustomerPropertyCriteria($customerPropertyRequestDTO)
        );

        return $this->collectionToResource($customerProperties, new CustomerPropertyShortResource([]));
    }

    public function getCustomerPropertySites($customerPropertyId): Collection|array|\Illuminate\Support\Collection
    {
        $customerPropertySites = $this->customerPropertyInterface->getById($customerPropertyId)->sites;

        return $this->collectionToResource($customerPropertySites, new SiteShortResource([]));
    }

    public function getSiteGeoLocations(int $customerPropertyId): mixed
    {
        $this->customerPropertyInterface->getById($customerPropertyId);

        return $this->siteGeoLocationRepository->getGeolocationFormattedByCustomerPropertyId($customerPropertyId);
    }

    public function getLabResultList(Request $request, int $id): Model|JsonResource
    {
        $customerProperty = $this->customerPropertyInterface->getById($id);

        $customerProperty->load(['labSamples.labTestResult' => function ($query) {
            $query->where(LabTestResultColumnConstant::IS_PUBLISHED, true);
        }]);

        return $customerProperty;
    }

    public function getCeresTagIdentifiersByCustomerId($customerId): array|Collection|\Illuminate\Support\Collection
    {
        $ceresTagIdentifiers = $this->customerPropertyInterface->getAllByKey(
            key: 'customer_id',
            value: $customerId,
            closure: function ($builder) {
                $builder->whereNotNull(CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER);
            }
        );

        return $this->collectionToResource($ceresTagIdentifiers, new CustomerPropertyCeresTagIdentifierResource([]));
    }

    public function storeSettings(array $settings, $customerPropertyId): Collection
    {
        /** @var CustomerProperty $customerProperty */
        $customerProperty = $this->customerPropertyInterface->getById($customerPropertyId);
        $customerProperty->settings()->delete();

        return $customerProperty->settings()->createMany($settings);
    }

    public function getSettingKey(Request $request): array
    {
        return config('static-data.customer-properties-setting-key');
    }

    public function getCustomerDetails(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->customerPropertyInterface->getFirstByKey(
            key: 'id',
            value: $id,
            closure: function ($query) {
                $query->with([
                    'customer',
                    'region',
                    'customerPropertyManagers' => function ($builder) {
                        $builder->select('id', 'first_name', 'last_name', 'email');
                    },
                    'territoryManagers' => function ($builder) {
                        $builder->select('id', 'first_name', 'last_name', 'email');
                    },
                    'customerSubscription.supplement',
                ]);
            }
        ));
    }

    public function getAllCustomerProperties(CustomerPropertyListDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->customerPropertyInterface->getPaginated(
            pageSize: $requestDTO->pageSize,
            closure: function ($builder) {
                $builder->join('customers', 'customers.id', '=', 'customer_properties.customer_id')
                    ->select([
                        'customer_properties.id as id',
                        'customer_properties.customer_id',
                        'region_id',
                        'customer_properties.name as name',
                        'customer_properties.is_active as is_active',
                        'customer_properties.reason as reason',
                        'customer_properties.settings as settings',
                        'customer_properties.identifier as identifier',
                        'customers.business_name as business_name',
                        DB::raw('(SELECT JSON_ARRAYAGG(JSON_OBJECT("id", users.id, "name", concat(first_name, " ", last_name))) FROM users WHERE id in (SELECT user_id FROM customer_property_users WHERE customer_property_id = customer_properties.id) ) as territory_managers'),
                    ])
                    ->with([
                        'customerPropertyManagers' => function ($builder) {
                            $builder->select('id', 'first_name', 'last_name', 'email');
                        },
                        'territoryManagers' => function ($builder) {
                            $builder->select('id', 'first_name', 'last_name', 'email');
                        },
                        'region',
                    ]);
            },
            criterias: new CustomerPropertyCriteria($requestDTO)
        ));
    }

    public function getAgriWebbLivestockList(AgriwebbLivestockListDTO $requestDto, int $id): LengthAwarePaginator
    {
        return $this->agriwebbLivestockRepository->getPaginated(
            pageSize: $requestDto->pageSize,
            closure: function ($builder) use ($id) {
                $builder->where(AgriwebbLivestockColumnConstants::CUSTOMER_PROPERTY_ID, $id);
            },
            criterias: new AgriwebbLivestockCriterias($requestDto)
        );
    }

    public function getExportData(AgriwebbLivestockListDTO $requestDto, int $id): Builder
    {
        return $this->agriwebbLivestockRepository->getExportQuery(
            closure: function ($builder) use ($id) {
                $builder->where(AgriwebbLivestockColumnConstants::CUSTOMER_PROPERTY_ID, $id)
                    ->with('customerProperty');
            },
            criterias: new AgriwebbLivestockCriterias($requestDto)
        );
    }
}

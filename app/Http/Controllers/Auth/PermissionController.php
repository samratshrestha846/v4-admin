<?php

namespace App\Http\Controllers\Auth;

use App\Concerns\Response\ResponseHelper;
use App\Constants\PermissionConstants;
use App\Http\Controllers\Controller;
use App\Repositories\Role\RoleRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    use ResponseHelper;

    private $rolePermissions = null;

    public function __construct(private RoleRepository $roleRepository) {}

    public function index(Request $request, int $roleId): JsonResponse
    {
        $this->rolePermissions = $this->roleRepository->getById($roleId)->permissions;

        $permissionsByGroup = $this->permissionsByGroupByRole();

        return $this->responseOk($permissionsByGroup);
    }

    private function permissionsByGroupByRole()
    {
        $groupPermissions = $this->getPermissionsByGroup();
        $rolePermissionIds = $this->rolePermissions->pluck('id')->toArray();
        foreach ($groupPermissions as &$group) {
            foreach ($group['permissions'] as &$permission) {
                $permission['role_has_permission'] = array_search($permission['permission_id'], $rolePermissionIds, true) !== false;
            }
        }

        return $groupPermissions;
    }

    private function getPermissionsByGroup(): array
    {
        $permission = $this->getPermissions();

        return [
            [
                'module' => 'User',
                'permissions' => [
                    [
                        'label' => 'Create User',
                        'name' => PermissionConstants::PERMISSION_CREATE_USER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_USER)->first()?->id,
                    ],
                    [
                        'label' => 'List User',
                        'name' => PermissionConstants::PERMISSION_ACCESS_USER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_USER)->first()?->id,
                    ],
                    [
                        'label' => 'View User',
                        'name' => PermissionConstants::PERMISSION_READ_USER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_USER)->first()?->id,
                    ],
                    [
                        'label' => 'Update User',
                        'name' => PermissionConstants::PERMISSION_UPDATE_USER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_USER)->first()?->id,
                    ],
                    [
                        'label' => 'Reset Password of User',
                        'name' => PermissionConstants::PERMISSION_RESET_USER_PASSWORD,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_RESET_USER_PASSWORD)->first()?->id,
                    ],
                    [
                        'label' => 'Deactivate User',
                        'name' => PermissionConstants::PERMISSION_DEACTIVATE_USER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DEACTIVATE_USER)->first()?->id,
                    ],

                ],
            ],
            [
                'module' => 'UDose',
                'permissions' => [
                    [
                        'label' => 'Create UDose',
                        'name' => PermissionConstants::PERMISSION_CREATE_UDOSE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_UDOSE)->first()?->id,
                    ],
                    [
                        'label' => 'List UDose',
                        'name' => PermissionConstants::PERMISSION_ACCESS_UDOSE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_UDOSE)->first()?->id,
                    ],
                    [
                        'label' => 'View UDose',
                        'name' => PermissionConstants::PERMISSION_READ_UDOSE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_UDOSE)->first()?->id,
                    ],
                    [
                        'label' => 'Update UDose',
                        'name' => PermissionConstants::PERMISSION_UPDATE_UDOSE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_UDOSE)->first()?->id,
                    ],
                    [
                        'label' => 'Update UDose Setting',
                        'name' => PermissionConstants::PERMISSION_UPDATE_UDOSE_SETTING,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_UDOSE_SETTING)->first()?->id,
                    ],

                ],
            ],
            [
                'module' => 'UDose Mini',
                'permissions' => [
                    [
                        'label' => 'Create UDose Mini',
                        'name' => PermissionConstants::PERMISSION_CREATE_UDOSE_MINI,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_UDOSE_MINI)->first()?->id,
                    ],
                    [
                        'label' => 'List UDose Mini',
                        'name' => PermissionConstants::PERMISSION_ACCESS_UDOSE_MINI,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_UDOSE_MINI)->first()?->id,
                    ],
                    [
                        'label' => 'View UDose Mini',
                        'name' => PermissionConstants::PERMISSION_READ_UDOSE_MINI,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_UDOSE_MINI)->first()?->id,
                    ],
                    [
                        'label' => 'Update UDose Mini',
                        'name' => PermissionConstants::PERMISSION_UPDATE_UDOSE_MINI,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_UDOSE_MINI)->first()?->id,
                    ],

                ],
            ],
            [
                'module' => 'Device',
                'permissions' => [
                    [
                        'label' => 'Create Device',
                        'name' => PermissionConstants::PERMISSION_CREATE_DEVICE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_DEVICE)->first()?->id,
                    ],
                    [
                        'label' => 'List Device',
                        'name' => PermissionConstants::PERMISSION_ACCESS_DEVICE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_DEVICE)->first()?->id,
                    ],
                    [
                        'label' => 'View Device',
                        'name' => PermissionConstants::PERMISSION_READ_DEVICE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_DEVICE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Device',
                        'name' => PermissionConstants::PERMISSION_UPDATE_DEVICE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_DEVICE)->first()?->id,
                    ],
                    [
                        'label' => 'Export Device',
                        'name' => PermissionConstants::PERMISSION_EXPORT_DEVICE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_EXPORT_DEVICE)->first()?->id,
                    ],

                ],
            ],
            [
                'module' => 'Customer',
                'permissions' => [
                    [
                        'label' => 'Create Customer',
                        'name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_CUSTOMER)->first()?->id,
                    ],
                    [
                        'label' => 'List Customer',
                        'name' => PermissionConstants::PERMISSION_ACCESS_CUSTOMER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_CUSTOMER)->first()?->id,
                    ],
                    [
                        'label' => 'View Customer',
                        'name' => PermissionConstants::PERMISSION_READ_CUSTOMER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_CUSTOMER)->first()?->id,
                    ],
                    [
                        'label' => 'Update Customer',
                        'name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_CUSTOMER)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Customer Property',
                'permissions' => [
                    [
                        'label' => 'Create Customer Property',
                        'name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER_PROPERTY,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_CUSTOMER_PROPERTY)->first()?->id,
                    ],
                    [
                        'label' => 'List Customer Property',
                        'name' => PermissionConstants::PERMISSION_ACCESS_CUSTOMER_PROPERTY,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_CUSTOMER_PROPERTY)->first()?->id,
                    ],
                    [
                        'label' => 'View Customer Property',
                        'name' => PermissionConstants::PERMISSION_READ_CUSTOMER_PROPERTY,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_CUSTOMER_PROPERTY)->first()?->id,
                    ],
                    [
                        'label' => 'Update Customer Property',
                        'name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER_PROPERTY,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_CUSTOMER_PROPERTY)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Customer Subscription',
                'permissions' => [
                    [
                        'label' => 'Create Customer Subscription',
                        'name' => PermissionConstants::PERMISSION_CREATE_CUSTOMER_SUBSCRIPTION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_CUSTOMER_SUBSCRIPTION)->first()?->id,
                    ],
                    [
                        'label' => 'Update Customer Subscription',
                        'name' => PermissionConstants::PERMISSION_UPDATE_CUSTOMER_SUBSCRIPTION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_CUSTOMER_SUBSCRIPTION)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Lab Sample',
                'permissions' => [
                    [
                        'label' => 'Create Lab Sample',
                        'name' => PermissionConstants::PERMISSION_CREATE_LAB_SAMPLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_LAB_SAMPLE)->first()?->id,
                    ],
                    [
                        'label' => 'List Lab Sample',
                        'name' => PermissionConstants::PERMISSION_ACCESS_LAB_SAMPLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_LAB_SAMPLE)->first()?->id,
                    ],
                    [
                        'label' => 'View Lab Sample',
                        'name' => PermissionConstants::PERMISSION_READ_LAB_SAMPLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LAB_SAMPLE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Lab Sample',
                        'name' => PermissionConstants::PERMISSION_UPDATE_LAB_SAMPLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_LAB_SAMPLE)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Lab Test Result',
                'permissions' => [
                    [
                        'label' => 'Create Lab Test Result',
                        'name' => PermissionConstants::PERMISSION_CREATE_LAB_TEST_RESULT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_LAB_TEST_RESULT)->first()?->id,
                    ],
                    [
                        'label' => 'View Lab Test Result',
                        'name' => PermissionConstants::PERMISSION_UPDATE_LAB_TEST_RESULT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_LAB_TEST_RESULT)->first()?->id,
                    ],
                    [
                        'label' => 'Update Lab Test Result',
                        'name' => PermissionConstants::PERMISSION_READ_LAB_TEST_RESULT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LAB_TEST_RESULT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Lab Sample Type',
                'permissions' => [
                    [
                        'label' => 'List Lab Test Result',
                        'name' => PermissionConstants::PERMISSION_READ_LAB_SAMPLE_TYPE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LAB_SAMPLE_TYPE)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Lab Test Param',
                'permissions' => [
                    [
                        'label' => 'Lab Test Param',
                        'name' => PermissionConstants::PERMISSION_READ_LAB_TEST_PARAM,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LAB_TEST_PARAM)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Access Log',
                'permissions' => [
                    [
                        'label' => 'Access Log',
                        'name' => PermissionConstants::PERMISSION_ACCESS_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_LOG)->first()?->id,
                    ],
                    [
                        'label' => 'Read Log',
                        'name' => PermissionConstants::PERMISSION_READ_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LOG)->first()?->id,
                    ],
                    [
                        'label' => 'Create Log',
                        'name' => PermissionConstants::PERMISSION_CREATE_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_LOG)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Health Check',
                'permissions' => [
                    [
                        'label' => 'Access Health Check',
                        'name' => PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK)->first()?->id,
                    ],
                    [
                        'label' => 'Read Health Check',
                        'name' => PermissionConstants::PERMISSION_READ_HEALTH_CHECK,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_HEALTH_CHECK)->first()?->id,
                    ],
                    [
                        'label' => 'Create Health Check Setting',
                        'name' => PermissionConstants::PERMISSION_CREATE_HEALTH_CHECK_SETTING,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_HEALTH_CHECK_SETTING)->first()?->id,
                    ],
                    [
                        'label' => 'Read Health Check Setting',
                        'name' => PermissionConstants::PERMISSION_READ_HEALTH_CHECK_SETTING,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_HEALTH_CHECK_SETTING)->first()?->id,
                    ],
                    [
                        'label' => 'Read Health Check Setting',
                        'name' => PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK_SETTING,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_HEALTH_CHECK_SETTING)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'BT Admin',
                'permissions' => [
                    [
                        'label' => 'Access BT Admin',
                        'name' => PermissionConstants::PERMISSION_ACCESS_BT_ADMIN,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_BT_ADMIN)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Transport Emission',
                'permissions' => [
                    [
                        'label' => 'Create Transport Emission',
                        'name' => PermissionConstants::PERMISSION_CREATE_TRANSPORT_EMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_TRANSPORT_EMISSION)->first()?->id,
                    ],
                    [
                        'label' => 'List Transport Emission',
                        'name' => PermissionConstants::PERMISSION_ACCESS_TRANSPORT_EMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_TRANSPORT_EMISSION)->first()?->id,
                    ],
                    [
                        'label' => 'View Transport Emission',
                        'name' => PermissionConstants::PERMISSION_READ_TRANSPORT_EMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_TRANSPORT_EMISSION)->first()?->id,
                    ],
                    [
                        'label' => 'Update Transport Emission',
                        'name' => PermissionConstants::PERMISSION_UPDATE_TRANSPORT_EMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_TRANSPORT_EMISSION)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Supplement Logistic',
                'permissions' => [
                    [
                        'label' => 'Create Supplement Logistic',
                        'name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_LOGISTICS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_LOGISTICS)->first()?->id,
                    ],
                    [
                        'label' => 'List Supplement Logistic',
                        'name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_LOGISTICS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_LOGISTICS)->first()?->id,
                    ],
                    [
                        'label' => 'View Supplement Logistic',
                        'name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT_LOGISTICS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SUPPLEMENT_LOGISTICS)->first()?->id,
                    ],
                    [
                        'label' => 'Update Supplement Logistic',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_LOGISTICS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_LOGISTICS)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Report',
                'permissions' => [
                    [
                        'label' => 'Access Report',
                        'name' => PermissionConstants::PERMISSION_ACCESS_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_REPORT)->first()?->id,
                    ],
                    [
                        'label' => 'Download Report',
                        'name' => PermissionConstants::PERMISSION_DOWNLOAD_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DOWNLOAD_REPORT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'News',
                'permissions' => [
                    [
                        'label' => 'Create News',
                        'name' => PermissionConstants::PERMISSION_CREATE_NEWS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_NEWS)->first()?->id,
                    ],
                    [
                        'label' => 'List News',
                        'name' => PermissionConstants::PERMISSION_ACCESS_NEWS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_NEWS)->first()?->id,
                    ],
                    [
                        'label' => 'View News',
                        'name' => PermissionConstants::PERMISSION_READ_NEWS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_NEWS)->first()?->id,
                    ],
                    [
                        'label' => 'Update News',
                        'name' => PermissionConstants::PERMISSION_UPDATE_NEWS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_NEWS)->first()?->id,
                    ],
                    [
                        'label' => 'Delete News',
                        'name' => PermissionConstants::PERMISSION_DELETE_NEWS,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_NEWS)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Water Pressure',
                'permissions' => [
                    [
                        'label' => 'List Water Pressure',
                        'name' => PermissionConstants::PERMISSION_ACCESS_WATER_PRESSURE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_WATER_PRESSURE)->first()?->id,
                    ],
                    [
                        'label' => 'Create Water Pressure',
                        'name' => PermissionConstants::PERMISSION_CREATE_WATER_PRESSURE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_WATER_PRESSURE)->first()?->id,
                    ],
                    [
                        'label' => 'View Water Pressure',
                        'name' => PermissionConstants::PERMISSION_READ_WATER_PRESSURE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_WATER_PRESSURE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Water Pressure',
                        'name' => PermissionConstants::PERMISSION_UPDATE_WATER_PRESSURE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_WATER_PRESSURE)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Explicit Permission',
                'permissions' => [
                    [
                        'label' => 'Read Explicit Permission',
                        'name' => PermissionConstants::PERMISSION_READ_EXPLICIT_PERMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_EXPLICIT_PERMISSION)->first()?->id,
                    ],
                    [
                        'label' => 'Create Water Pressure',
                        'name' => PermissionConstants::PERMISSION_CREATE_EXPLICIT_PERMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_EXPLICIT_PERMISSION)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Role',
                'permissions' => [
                    [
                        'label' => 'Access Role',
                        'name' => PermissionConstants::PERMISSION_ACCESS_ROLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_ROLE)->first()?->id,
                    ],
                    [
                        'label' => 'Create Role',
                        'name' => PermissionConstants::PERMISSION_CREATE_ROLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_ROLE)->first()?->id,
                    ],
                    [
                        'label' => 'Read Role',
                        'name' => PermissionConstants::PERMISSION_READ_ROLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_ROLE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Role',
                        'name' => PermissionConstants::PERMISSION_UPDATE_ROLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_ROLE)->first()?->id,
                    ],
                    [
                        'label' => 'Read Role Permission',
                        'name' => PermissionConstants::PERMISSION_READ_ROLE_PERMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_ROLE_PERMISSION)->first()?->id,
                    ],
                    [
                        'label' => 'Update Role Permission',
                        'name' => PermissionConstants::PERMISSION_UPDATE_ROLE_PERMISSION,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_ROLE_PERMISSION)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Tag',
                'permissions' => [
                    [
                        'label' => 'List Tag',
                        'name' => PermissionConstants::PERMISSION_ACCESS_TAG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_TAG)->first()?->id,
                    ],
                    [
                        'label' => 'View Tag',
                        'name' => PermissionConstants::PERMISSION_READ_TAG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_TAG)->first()?->id,
                    ],
                    [
                        'label' => 'Create Tag',
                        'name' => PermissionConstants::PERMISSION_CREATE_TAG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_TAG)->first()?->id,
                    ],
                    [
                        'label' => 'Update Tag',
                        'name' => PermissionConstants::PERMISSION_UPDATE_TAG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_TAG)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Tag',
                        'name' => PermissionConstants::PERMISSION_DELETE_TAG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_TAG)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Referrer',
                'permissions' => [
                    [
                        'label' => 'List Referrer',
                        'name' => PermissionConstants::PERMISSION_ACCESS_REFERRER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_REFERRER)->first()?->id,
                    ],
                    [
                        'label' => 'View Referrer',
                        'name' => PermissionConstants::PERMISSION_READ_REFERRER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_REFERRER)->first()?->id,
                    ],
                    [
                        'label' => 'Create Referrer',
                        'name' => PermissionConstants::PERMISSION_CREATE_REFERRER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_REFERRER)->first()?->id,
                    ],
                    [
                        'label' => 'Update Referrer',
                        'name' => PermissionConstants::PERMISSION_UPDATE_REFERRER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_REFERRER)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Referrer',
                        'name' => PermissionConstants::PERMISSION_DELETE_REFERRER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_REFERRER)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Sale',
                'permissions' => [
                    [
                        'label' => 'List Sale',
                        'name' => PermissionConstants::PERMISSION_ACCESS_SALE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_SALE)->first()?->id,
                    ],
                    [
                        'label' => 'View Sale',
                        'name' => PermissionConstants::PERMISSION_READ_SALE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SALE)->first()?->id,
                    ],
                    [
                        'label' => 'Create Sale',
                        'name' => PermissionConstants::PERMISSION_CREATE_SALE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SALE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Sale',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SALE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SALE)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Sale',
                        'name' => PermissionConstants::PERMISSION_DELETE_SALE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_SALE)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Payment',
                'permissions' => [
                    [
                        'label' => 'List Payment',
                        'name' => PermissionConstants::PERMISSION_ACCESS_PAYMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_PAYMENT)->first()?->id,
                    ],
                    [
                        'label' => 'View Payment',
                        'name' => PermissionConstants::PERMISSION_READ_PAYMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_PAYMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Create Payment',
                        'name' => PermissionConstants::PERMISSION_CREATE_PAYMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_PAYMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Update Payment',
                        'name' => PermissionConstants::PERMISSION_UPDATE_PAYMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_PAYMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Payment',
                        'name' => PermissionConstants::PERMISSION_DELETE_PAYMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_PAYMENT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Supplement',
                'permissions' => [
                    [
                        'label' => 'List Supplement',
                        'name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT)->first()?->id,
                    ],
                    [
                        'label' => 'View Supplement',
                        'name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SUPPLEMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Create Supplement',
                        'name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SUPPLEMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Update Supplement',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Supplement',
                        'name' => PermissionConstants::PERMISSION_DELETE_SUPPLEMENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_SUPPLEMENT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'UBot',
                'permissions' => [
                    [
                        'label' => 'List UBot',
                        'name' => PermissionConstants::PERMISSION_ACCESS_UBOT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_UBOT)->first()?->id,
                    ],
                    [
                        'label' => 'View UBot',
                        'name' => PermissionConstants::PERMISSION_READ_UBOT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_UBOT)->first()?->id,
                    ],
                    [
                        'label' => 'Create UBot',
                        'name' => PermissionConstants::PERMISSION_CREATE_UBOT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_UBOT)->first()?->id,
                    ],
                    [
                        'label' => 'Update UBot',
                        'name' => PermissionConstants::PERMISSION_UPDATE_UBOT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_UBOT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Supplement Nutrient',
                'permissions' => [
                    [
                        'label' => 'List Supplement Nutrient',
                        'name' => PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_NUTRIENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_SUPPLEMENT_NUTRIENT)->first()?->id,
                    ],
                    [
                        'label' => 'View Supplement Nutrient',
                        'name' => PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SUPPLEMENT_NUTRIENT)->first()?->id,
                    ],
                    [
                        'label' => 'Create Supplement Nutrient',
                        'name' => PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_NUTRIENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SUPPLEMENT_NUTRIENT)->first()?->id,
                    ],
                    [
                        'label' => 'Update Supplement Nutrient',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_NUTRIENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SUPPLEMENT_NUTRIENT)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Supplement Nutrient',
                        'name' => PermissionConstants::PERMISSION_DELETE_SUPPLEMENT_NUTRIENT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_SUPPLEMENT_NUTRIENT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Lab Report',
                'permissions' => [
                    [
                        'label' => 'Access Lab Report',
                        'name' => PermissionConstants::PERMISSION_ACCESS_LAB_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_LAB_REPORT)->first()?->id,
                    ],
                    [
                        'label' => 'Update Lab Report',
                        'name' => PermissionConstants::PERMISSION_UPDATE_LAB_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_LAB_REPORT)->first()?->id,
                    ],
                    [
                        'label' => 'View Lab Report',
                        'name' => PermissionConstants::PERMISSION_READ_LAB_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_LAB_REPORT)->first()?->id,
                    ],
                    [
                        'label' => 'Create Lab Report',
                        'name' => PermissionConstants::PERMISSION_CREATE_LAB_REPORT,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_LAB_REPORT)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Custom Register',
                'permissions' => [
                    [
                        'label' => 'Send Custom Register',
                        'name' => PermissionConstants::PERMISSION_SEND_CUSTOM_REGISTER,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_SEND_CUSTOM_REGISTER)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'UDose Ag',
                'permissions' => [
                    [
                        'label' => 'Access Udose Ag',
                        'name' => PermissionConstants::ACCESS_UDOSE_AG,
                        'permission_id' => $permission->where('name', PermissionConstants::ACCESS_UDOSE_AG)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Site Service Log',
                'permissions' => [
                    [
                        'label' => 'Read Site Service Log',
                        'name' => PermissionConstants::PERMISSION_READ_SITE_SERVICE_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SITE_SERVICE_LOG)->first()?->id,
                    ],
                    [
                        'label' => 'Create Site Service Log',
                        'name' => PermissionConstants::PERMISSION_CREATE_SITE_SERVICE_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SITE_SERVICE_LOG)->first()?->id,
                    ],
                    [
                        'label' => 'Update Site Service Log',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SITE_SERVICE_LOG,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SITE_SERVICE_LOG)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Site Followup',
                'permissions' => [
                    [
                        'label' => 'Read Site Followup',
                        'name' => PermissionConstants::PERMISSION_READ_SITE_FOLLOWUP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SITE_FOLLOWUP)->first()?->id,
                    ],
                    [
                        'label' => 'Create Site Followup',
                        'name' => PermissionConstants::PERMISSION_CREATE_SITE_FOLLOWUP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SITE_FOLLOWUP)->first()?->id,
                    ],
                    [
                        'label' => 'Update Site Followup',
                        'name' => PermissionConstants::PERMISSION_UPDATE_SITE_FOLLOWUP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SITE_FOLLOWUP)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Crop',
                'permissions' => [
                    [
                        'label' => 'Read Crop',
                        'name' => PermissionConstants::PERMISSION_READ_CROP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_CROP)->first()?->id,
                    ],
                    [
                        'label' => 'Create Crop',
                        'name' => PermissionConstants::PERMISSION_CREATE_CROP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_CROP)->first()?->id,
                    ],
                    [
                        'label' => 'Update Crop',
                        'name' => PermissionConstants::PERMISSION_UPDATE_CROP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_CROP)->first()?->id,
                    ],
                    [
                        'label' => 'Access Crop',
                        'name' => PermissionConstants::PERMISSION_ACCESS_CROP,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_CROP)->first()?->id,
                    ],
                ],
            ],
            [
                'module' => 'Crop Life Cycle',
                'permissions' => [
                    [
                        'label' => 'Read Crop Life Cycle',
                        'name' => PermissionConstants::PERMISSION_READ_CROP_LIFE_CYCLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_CROP_LIFE_CYCLE)->first()?->id,
                    ],
                    [
                        'label' => 'Create Crop Life Cycle',
                        'name' => PermissionConstants::PERMISSION_CREATE_CROP_LIFE_CYCLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_CROP_LIFE_CYCLE)->first()?->id,
                    ],
                    [
                        'label' => 'Update Crop Life Cycle',
                        'name' => PermissionConstants::PERMISSION_UPDATE_CROP_LIFE_CYCLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_CROP_LIFE_CYCLE)->first()?->id,
                    ],
                    [
                        'label' => 'Delete Crop Life Cycle',
                        'name' => PermissionConstants::PERMISSION_DELETE_CROP_LIFE_CYCLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_DELETE_CROP_LIFE_CYCLE)->first()?->id,
                    ],
                    [
                        'label' => 'Access Crop Life Cycle',
                        'name' => PermissionConstants::PERMISSION_ACCESS_CROP_LIFE_CYCLE,
                        'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_CROP_LIFE_CYCLE)->first()?->id,
                    ],
                ],
            ],
            ['module' => 'Paddock', 'permissions' => [
                [
                    'label' => 'Read Paddock',
                    'name' => PermissionConstants::PERMISSION_READ_PADDOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_PADDOCK)->first()?->id,
                ],
                [
                    'label' => 'Create Paddock',
                    'name' => PermissionConstants::PERMISSION_CREATE_PADDOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_PADDOCK)->first()?->id,
                ],
                [
                    'label' => 'Update Paddock',
                    'name' => PermissionConstants::PERMISSION_UPDATE_PADDOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_PADDOCK)->first()?->id,
                ],
                [
                    'label' => 'Access Paddock',
                    'name' => PermissionConstants::PERMISSION_ACCESS_PADDOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_ACCESS_PADDOCK)->first()?->id,
                ],
            ]],
            ['module' => 'Block', 'permissions' => [
                [
                    'label' => 'Read Block',
                    'name' => PermissionConstants::PERMISSION_READ_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Create Block',
                    'name' => PermissionConstants::PERMISSION_CREATE_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Update Block',
                    'name' => PermissionConstants::PERMISSION_UPDATE_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_BLOCK)->first()?->id,
                ],
            ]],
            ['module' => 'Sub Block', 'permissions' => [
                [
                    'label' => 'Read Sub Block',
                    'name' => PermissionConstants::PERMISSION_READ_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_SUB_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Create Sub Block',
                    'name' => PermissionConstants::PERMISSION_CREATE_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_SUB_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Update Sub Block',
                    'name' => PermissionConstants::PERMISSION_UPDATE_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_SUB_BLOCK)->first()?->id,
                ],
            ]],
            ['module' => 'Assigning Crop to  Block', 'permissions' => [
                [
                    'label' => 'Read Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Create Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Update Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_BLOCK)->first()?->id,
                ],
            ]],

            ['module' => 'Assigning Crop to  Sub-Block', 'permissions' => [
                [
                    'label' => 'Read Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_READ_ASSIGNED_CROP_TO_SUB_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Create Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_CREATE_ASSIGNED_CROP_TO_SUB_BLOCK)->first()?->id,
                ],
                [
                    'label' => 'Update Assigned Crop To Block',
                    'name' => PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_SUB_BLOCK,
                    'permission_id' => $permission->where('name', PermissionConstants::PERMISSION_UPDATE_ASSIGNED_CROP_TO_SUB_BLOCK)->first()?->id,
                ],
            ]],
        ];
    }

    private function getPermissions(): Collection
    {
        return Permission::all();
    }
}

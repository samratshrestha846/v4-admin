<?php

namespace Modules\Customer\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Repositories\Customer\CustomerInterface;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Modules\Auth\Http\Requests\User\UserRequestDTO;
use Modules\Customer\Http\Requests\Customer\CustomerListRequest;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Http\Requests\Customer\CustomerRequest;
use Modules\Customer\Http\Requests\Customer\CustomerRequestDTO;
use Modules\Customer\Http\Requests\Customer\CustomerUpdateRequest;
use Modules\Customer\Http\Requests\Customer\OnboardingEmailDTO;
use Modules\Customer\Http\Requests\Customer\OnboardingEmailRequest;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyRequestDTO;
use Modules\Customer\Http\Responses\Customer\CustomerDetailResource;
use Modules\Customer\Services\RequestServices\CustomerRequestService;
use OpenApi\Annotations as OA;

class CustomerController extends Controller
{
    use ResponseHelper;

    public function __construct(
        protected CustomerInterface $customer,
        protected CustomerRequestService $customerRequestService
    ) {}

    /**
     * @return ResourceCollection
     */
    /**
     * Show Customer List
     *
     * @OA\Get(
     *     path="/api/customers/",
     *     tags={"Customer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="search",
     *         description="Search Customer by business_name",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="is_active",
     *         description="Search Customer by activeness",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="bool"
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         description="Page Number",
     *         in="query",
     *
     *         @OA\Schema(
     *             type="integer",
     *             minimum=1
     *         ),
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort_by",
     *         description="Specify the sorting column",
     *         in="query",
     *
     *         @OA\Schema (
     *              type="string",
     *          )
     *     ),
     *
     *     @OA\Parameter(
     *         name="sort_direction",
     *         description="Specify the sorting direction",
     *         in="query",
     *
     *         @OA\Schema (
     *              type="string",
     *              enum={"asc", "desc"}
     *          )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/CustomerListResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function index(CustomerListRequest $request): JsonResponse
    {
        $requestDTO = (new CustomerListRequestDTO)->fromRequest($request);

        return $this->responsePaginate($this->customerRequestService->getAllCustomers($requestDTO));
    }

    /**
     * @return CustomerDetailResource
     */
    /**
     * Show Customer detail
     *
     * @OA\Get(
     *     path="/api/customers/{id}",
     *     tags={"Customer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of a Customer",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer",
     *             example=1
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/CustomerResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function show(Request $request, int $id): JsonResponse
    {
        return $this->responseOk($this->customerRequestService->getCustomerDetail($request, $id));
    }

    /**
     * @return CustomerDetailResource
     */
    /**
     * Create a Customer
     *
     * @OA\Post(
     *     path="/api/customers",
     *     tags={"Customer"},
     *     security={{"bearer":{}}},
     *
     *      @OA\RequestBody(
     *        request="AddCustomer",
     *        description="Customer object to be stored",
     *
     *        @OA\JsonContent(ref="#/components/schemas/CustomerRequest")
     *     ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_CREATED,
     *      description="Successful",
     *
     *      @OA\JsonContent(ref="#/components/schemas/CustomerResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *       ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Forbidden Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *       ),
     *
     *      @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *       ),
     * )
     *
     * @throws CustomException
     */
    public function store(CustomerRequest $request): JsonResponse
    {
        $customerRequestDTO = (new CustomerRequestDTO)->fromRequest($request);
        $customerPropertyRequestDTO = (new CustomerPropertyRequestDTO)->fromRequest($request);
        $customerPropertyRequestDTO->setSettings($request->input('property_settings'));
        $userRequestDTO = (new UserRequestDTO)->fromRequest(new Request($request->input('owner')));
        $customerPropertyManagers = [];
        foreach ($request->input('site_managers') as $propertyManager) {
            $customerPropertyManagers[] = (new UserRequestDTO)->fromRequest(new Request($propertyManager));
        }

        return $this->responseCreated(
            $this->customerRequestService->customerOnBoarding(
                $customerRequestDTO,
                $customerPropertyRequestDTO,
                $userRequestDTO,
                (array) $request->input('notification_settings'),
                ...$customerPropertyManagers
            )
        );
    }

    /**
     * @return CustomerDetailResource
     */
    /**
     * Update Customer
     *
     * @OA\Put(
     *     path="/api/customers/{id}",
     *     tags={"Customer"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a Customer",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
     *
     *     @OA\RequestBody(
     *     request="UpdateCustomer",
     *     description="Customer object to be updated",
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerRequest")
     *    ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *     @OA\JsonContent(ref="#/components/schemas/CustomerResource")
     *     ),
     *
     *      @OA\Response(
     *        response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *        description="Forbidden Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     *      @OA\Response(
     *        response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *        description="Forbidden Error",
     *
     *        @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *        response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *        description="Validation failed which is unprocessable entity",
     *
     *        @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *      ),
     * )
     */
    public function update(CustomerUpdateRequest $request, int $id): JsonResponse
    {
        return $this->responseUpdated(
            $this->customerRequestService->update((new CustomerRequestDTO)->fromRequest($request), $id)
        );
    }

    /**
     * Show Customer Dropdown List
     *
     * @OA\Get (
     *     path="/api/dropdown/customers",
     *     tags={"Dropdown"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/CustomerShortResource")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     * )
     */
    public function dropdown(Request $request): JsonResponse
    {
        return $this->responseOk($this->customer->getCustomerListForDropdown($request));
    }

    /**
     * @OA\Post(
     *     path="/api/customers/{id}/send-onboarding-emails",
     *     tags={"Customer"},
     *     security={{"bearer":{}}},
     *
     *    @OA\Parameter (
     *      name="id",
     *      in="path",
     *      description="ID of a Customer",
     *      required=true,
     *
     *       @OA\Schema(
     *           type="integer"
     *       ),
     *      ),
     *
     *      @OA\RequestBody(
     *          required=false,
     *          description="Optional list of specific user IDs to send onboarding emails",
     *
     *          @OA\JsonContent(ref="#/components/schemas/OnboardingEmailRequest")
     *      ),
     *
     *     @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_OK,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *    ),
     *
     *    @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Forbidden Error",
     *
     *     @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *    ),
     * )
     */
    public function sendOnboardingEmail(OnboardingEmailRequest $request, int $id): JsonResponse
    {
        try {
            $onboardingEmailDTO = (new OnboardingEmailDTO)->fromRequest($request);

            return $this->responseOk($this->customerRequestService->sendOnboardingEmail($onboardingEmailDTO));
        } catch (Exception $exception) {
            logger($exception->getMessage());

            return $this->responseError(message: $exception->getMessage());
        }
    }
}

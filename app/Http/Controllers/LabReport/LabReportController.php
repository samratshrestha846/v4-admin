<?php

namespace App\Http\Controllers\LabReport;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Constants;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use App\Http\Requests\LabReport\LabReportCreateRequest;
use App\Http\Requests\LabReport\LabReportCreateRequestDTO;
use App\Http\Requests\LabReport\LabReportListRequest;
use App\Http\Requests\LabReport\LabReportListRequestDTO;
use App\Http\Requests\LabReport\LabReportUpdateRequest;
use App\Models\LabReport;
use App\Services\RequestServices\LabReport\LabReportRequestService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;
use Throwable;
use View;

class LabReportController extends Controller
{
    use ResponseHelper;

    public function __construct(private LabReportRequestService $labReportService) {}

    /**
     * Show Lab Report List
     *
     * @OA\Get(
     *     path="/api/lab-reports",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *         in="query",
     *         name="search",
     *         description="Search by name or email.",
     *         required=false,
     *
     *         @OA\Schema(
     *             type="string"
     *         )
     *     ),
     *
     *     @OA\Parameter (
     *       in="query",
     *       name="page_size",
     *       description="Page Size",
     *       required=false,
     *
     *        @OA\Schema (
     *            type="integer"
     *        )
     *     ),
     *
     *     @OA\Parameter (
     *         in="query",
     *         name="status",
     *         description="Status",
     *         required=false,
     *
     *         @OA\Schema (
     *              type="string",
     *              enum={"created", "published"},
     *          )
     *     ),
     *
     *      @OA\Response(
     *       response=\Illuminate\Http\Response::HTTP_OK,
     *       description="Successfull",
     *
     *      @OA\JsonContent(ref="#/components/schemas/LabReportListResource")
     *     ),
     *
     *      @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *      description="Unauthorized",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *      ),
     *
     *      @OA\Response(
     *      response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *      description="Forbidden",
     *
     *      @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *      ),
     *
     * )
     */
    public function index(LabReportListRequest $request): JsonResponse
    {
        $labReportRequestDTO = new LabReportListRequestDTO(
            search: $request->input('search'),
            pageSize: $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
            status: $request->input('status'),
            labSampleId: $request->input('lab_sample_id')
        );

        return $this->responsePaginate($this->labReportService->getLabReportList($labReportRequestDTO));
    }

    /**
     * @OA\Post(
     *     path="/api/lab-reports",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *     summary="Create a new Lab Report",
     *     description="Create a new Lab Report with the provided data.",
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Lab Report data",
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(ref="#/components/schemas/LabReportCreateRequest")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Lab Report created successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/LabReportResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Unprocessable Entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     )
     * )
     *
     * @throws CustomException
     */
    public function store(LabReportCreateRequest $request): JsonResponse
    {
        $labReportRequestDTO = (new LabReportCreateRequestDTO)->fromRequest($request);
        $labSampleIds = (array) $request->input('lab_sample_ids');

        return $this->responseCreated($this->labReportService->create($labReportRequestDTO, $labSampleIds));
    }

    /**
     * @OA\PUT(
     *     path="/api/lab-reports/{id}",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *     summary="Update an existing Lab Report",
     *     description="Update an existing Lab Report with the provided data.",
     *
     *          @OA\Parameter(
     *          name="id",
     *          in="path",
     *          description="Lab Report ID",
     *          required=true,
     *
     *          @OA\Schema(
     *              type="integer"
     *          )
     *      ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Lab Report data",
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(ref="#/components/schemas/LabReportUpdateRequest")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Lab Report Updated successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/LabReportResource")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_FORBIDDEN,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Unprocessable Entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     )
     * )
     *
     * @throws CustomException
     */
    public function update(LabReportUpdateRequest $request, int $id): JsonResponse
    {
        $labReportRequestDTO = (new LabReportCreateRequestDTO)->fromRequest($request);
        $labSampleIds = (array) $request->input('lab_sample_ids');

        return $this->responseUpdated($this->labReportService->update($id, $labReportRequestDTO, $labSampleIds));
    }

    /**
     * @OA\Patch(
     *     path="/api/lab-reports/{id}",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *     summary="Publish an existing Lab Report",
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Lab Report ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Lab Report data",
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(
     *
     *                 @OA\Property(
     *                     property="status",
     *                     type="string",
     *                     example="published",
     *                     description="Lab Report status"
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Lab Report Updated successfully",
     *
     *         @OA\JsonContent(ref="#/components/schemas/LabReportResource")
     *     ),
     *
     *     @OA\Response(
     *         response=401,
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=403,
     *         description="Forbidden",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Forbidden")
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Unprocessable Entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     )
     * )
     */
    public function updatePatch(Request $request, $id): JsonResponse
    {
        return $this->responseUpdated($this->labReportService->updatePatch($id, $request));
    }

    /**
     * Lab Report Device detail
     *
     * @OA\Get(
     *     path="/api/lab-reports/{id}",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Lab Report ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(ref="#/components/schemas/LabReportResource")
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Server Error"
     *     )
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        return $this->responseOk($this->labReportService->getDetail($request, $id));
    }

    /**
     * Lab Report Device detail
     *
     * @OA\Get(
     *     path="/api/lab-reports/{id}/downloads",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Lab Report ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\Attachable()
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Server Error"
     *     )
     * )
     *
     * @throws Exception
     * @throws Throwable
     */
    public function download(Request $request, $id)
    {
        /** @var LabReport $labReport */
        $labReport = $this->labReportService->download($request, $id);

        $labSampleType = strtolower($labReport->labSamples()->first()->labSampleType->name);

        if (! View::exists('pdfs.'.$labSampleType.'-report')) {
            $this->responseServerError();
        }

        $dompdf = PDF::loadView('pdfs.'.$labSampleType.'-report', [
            'labReport' => $labReport,
            'labSampleType' => $labSampleType,
        ]);

        $dompdf->setOption(['isPhpEnabled' => true, 'isRemoteEnabled' => true, 'isHTML5ParserEnabled' => true]);
        $dompdf->setPaper('a4', 'landscape');

        return $dompdf->download($labSampleType.'-lab-report'.'-'.Carbon::now()->format('Ymd_His').'.pdf');
    }

    /**
     * Published Lab Report list
     *
     * @OA\Get(
     *     path="/api/lab-reports/published",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabReportListResource")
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Server Error"
     *     )
     * )
     */
    public function labReportList(Request $request): JsonResponse
    {
        return $this->responsePaginate($this->labReportService->getPublishedLabReportList($request));
    }

    /**
     * Published Lab Report detail
     *
     * @OA\Get(
     *     path="/api/lab-reports/{id}/published",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Lab Report ID",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="integer"
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *     @OA\JsonContent(ref="#/components/schemas/LabReportResource")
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed which is unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Server Error"
     *     )
     * )
     */
    public function labReportDetails(Request $request, $id)
    {
        return $this->responseOk($this->labReportService->getPublishedLabReportDetail($request, (int) $id));
    }

    /**
     * Published Lab Report Count
     *
     * @OA\Get(
     *     path="/api/lab-reports/unread-notification",
     *     tags={"Lab Report"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="status", type="string", example="ok"),
     *             @OA\Property(property="message", type="string", example="Operation Successful"),
     *             @OA\Property(property="body", type="object",
     *                 @OA\Property(property="unread_lab_report_count", type="integer", format="int64", example="0"),
     *             ),
     *         ),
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
     *         description="Unauthorized",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_INTERNAL_SERVER_ERROR,
     *         description="Server Error"
     *     )
     * )
     */
    public function unreadNotification(Request $request): JsonResponse
    {
        return $this->responseOk($this->labReportService->getUnreadNotification($request));
    }
}

<?php

namespace Modules\CarbonCredit\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Modules\CarbonCredit\Exports\CarbonCreditExport;
use Modules\CarbonCredit\Http\Requests\CarbonCredit\CarbonCreditPerformerListRequest;
use Modules\CarbonCredit\Services\CarbonCreditRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CarbonCreditDownloadableController extends Controller
{
    use ResponseHelper;

    public function __construct(private readonly CarbonCreditRequestService $carbonCreditRequestService) {}

    #[
        OAA\Get(
            path: '/api/carbon-credits/exports',
            summary: 'Get the downloadable file in CSV format',
            security: [['bearer' => []]],
            tags: ['CarbonCreditDownloadable'],
            parameters: [
                new OAA\Parameter(
                    name: 'date_from',
                    description: 'Search From ',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
                new OAA\Parameter(
                    name: 'date_to',
                    description: 'Search Date To',
                    in: 'query',
                    schema: new OAA\Schema(type: 'string', format: 'date')
                ),
            ]
        ),
        OAA\Response(
            response: Response::HTTP_OK,
            description: 'Successful operation',
            content: new OAA\JsonContent(
                properties: [
                    new OAA\Property(property: 'status', type: 'string', example: 'Ok'),
                    new OAA\Property(property: 'message', type: 'string', example: 'Operation completed successfully.'),
                    new OAA\Property(property: 'body', type: 'array', items: new OAA\Items(ref: '#/components/schemas/CarbonCreditClaimResource')),

                ]
            ),
        ),
        OAA\Response(
            response: Response::HTTP_UNAUTHORIZED,
            description: 'Unauthenticated',
            content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated'),
        ),
        OAA\Response(
            response: Response::HTTP_FORBIDDEN,
            description: 'Forbidden',
            content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden'),
        )
    ]
    public function downloadCarbonCredit(CarbonCreditPerformerListRequest $request): BinaryFileResponse
    {
        $exportable = $this->carbonCreditRequestService->getCarbonCreditQuery($request->toDto());

        return Excel::download(
            new CarbonCreditExport($exportable),
            'carbon-credits.csv',
            \Maatwebsite\Excel\Excel::CSV
        );
    }
}

<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UdoseAgSessionSummaryListRequestDTO;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UDoseAgSessionSummaryUpdateRequestDTO;
use Modules\Horticulture\Http\Resources\UdoseAgSessionSummaryResource;
use Modules\Horticulture\Models\Concerns\Criterias\UdoseAgSessionSummaryListCriteria;
use Modules\Horticulture\Models\Fertilizer;
use Modules\Horticulture\Models\UdoseAgSessionSummary;
use Modules\Horticulture\Models\UdoseAgStartMessage;
use Modules\Horticulture\Repositories\UdoseAgSessionSummary\UdoseAgSessionSummaryRepository;

/**
 * @UdoseAgSessionSummaryRequestService
 */
class UdoseAgSessionSummaryRequestService extends BaseRequestService
{
    public function __construct(protected UdoseAgSessionSummaryRepository $repository)
    {
        $this->jsonResource = new UdoseAgSessionSummaryResource([]);
    }

    public function getAllUdoseAgSessionSummary(
        UdoseAgSessionSummaryListRequestDTO $requestDto,
        int $udoseAgId
    ): LengthAwarePaginator {

        return $this->paginationToResource(
            $this->repository->getPaginated(
                $requestDto->pageSize,
                function ($builder) use ($udoseAgId) {
                    $builder->where('udose_ag_id', $udoseAgId)
                        ->with([
                            'fertilizer',
                            'paddock',
                            'block',
                            'subBlock',
                            'customerProperty',
                        ])->orderBy('id', 'desc');
                },
                new UdoseAgSessionSummaryListCriteria($requestDto)
            )
        );
    }

    public function latestUDoseAgSummary(): \Illuminate\Database\Eloquent\Collection|array|Collection
    {

        return $this->collectionToResource(
            $this->repository->getAll(
                function ($builder) {
                    $builder->with([
                        'fertilizer',
                        'paddock',
                        'block',
                        'subBlock',
                        'customerProperty',
                    ])->orderBy('id', 'desc')
                        ->limit(5);
                }
            )
        );
    }

    public function detail(int $sessionSummaryId): Model|JsonResource
    {
        $sessionSummary = $this->repository->getById($sessionSummaryId);
        $sessionSummary->load([
            'fertilizer',
            'paddock',
            'block.crops',
            'subBlock.crops',
            'customerProperty',
            'armedMessage',
            'sessionStart',
            'sessionEnd',
            'runningVolumes',
        ]);

        return $this->toJsonResource($sessionSummary);
    }

    public function update(int $id, UDoseAgSessionSummaryUpdateRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->repository->update($requestDTO->toArray(), $id));
    }

    /**
     * @throws Exception
     */
    public function fertilizerAnalysis(Request $request, int $sessionSummaryId): array
    {
        try {
            /** @var UdoseAgSessionSummary $sessionSummary */
            $sessionSummary = $this->repository->getById($sessionSummaryId);

            $sessionSummary->load(['fertilizer', 'subBlock.crops']);

            if (empty($sessionSummary->subBlock->crops)) {
                $sessionSummary->load(['block.crops']);
            }

            [$hectare, $noOfPlants] = $this->getHectareAndNoOfPlants($sessionSummary);

            $fertilizer = $sessionSummary->fertilizer;

            if (is_null($fertilizer)) {
                return $this->getDefaultFertilizerDetails();
            }

            $sessionSummaryFertilizerFlowInGrams = $this->getFertilizerMassInGrams($sessionSummary);

            $nutritionComposition = $this->getNutritionComposition($fertilizer, $sessionSummaryFertilizerFlowInGrams);

            $breakdownPerHectare = $this->getBreakdownPerHectare($hectare, $nutritionComposition);

            $breakdownPerPlant = $this->getBreakdownPerPlant($noOfPlants, $nutritionComposition);

            return [
                'fertilizer_name' => $sessionSummary->fertilizer->name,
                'fertiliser_flow' => $sessionSummary->fertiliser_flow,
                'fertilizer_in_grams' => $sessionSummaryFertilizerFlowInGrams,
                'fertilizer_composition' => $nutritionComposition ?: null,
                'hectare' => [
                    'hectare' => $hectare,
                    'fertilizer_per_hectare' => $hectare > 0
                        ? round($sessionSummaryFertilizerFlowInGrams / $hectare, 3)
                        : 0,
                    'breakdown' => $breakdownPerHectare ?: null,
                ],
                'plant' => [
                    'no_of_plants' => $noOfPlants,
                    'fertilizer_per_plant' => $noOfPlants > 0
                        ? round($sessionSummaryFertilizerFlowInGrams / $noOfPlants, 3)
                        : 0,
                    'breakdown' => $breakdownPerPlant ?: null,
                ],
            ];
        } catch (Exception $exception) {
            throw new Exception($exception->getMessage());
        }
    }

    private function getHectareAndNoOfPlants(UdoseAgSessionSummary $sessionSummary): array
    {
        $hectare = 0;
        $noOfPlants = 0;

        if ($sessionSummary->subBlock) {
            $hectare = (float) ($sessionSummary->subBlock->area_in_hectares ?? 0);
            $crop = $sessionSummary->subBlock->crops->first();
            if ($crop) {
                $noOfPlants = $crop->number_of_plants ?? 0;
            }
        } elseif ($sessionSummary->block) {
            $hectare = (float) ($sessionSummary->block->area_in_hectares ?? 0);
            $crop = $sessionSummary->block->crops->first();
            if ($crop) {
                $noOfPlants = $crop->number_of_plants ?? 0;
            }
        }

        return [$hectare, $noOfPlants];
    }

    private function getDefaultFertilizerDetails(): array
    {
        return [
            'fertilizer_name' => null,
            'fertiliser_flow' => null,
            'fertilizer_in_grams' => null,
            'fertilizer_composition' => null,
            'hectare' => null,
            'plant' => null,
        ];
    }

    private function getFertilizerMassInGrams(UdoseAgSessionSummary $sessionSummary): float
    {
        $fertilizerInLiters = $sessionSummary->fertiliser_flow;

        $fertilizerMassInSolution = $sessionSummary->fertilizer->fertilizer_mass;

        $fertilizerSolutionVolume = $sessionSummary->fertilizer->solution_volume;

        if ($fertilizerSolutionVolume === 0) {
            return 0;
        }

        $fertilizerMassPerMl = $fertilizerMassInSolution / $fertilizerSolutionVolume; // g/ml

        return round($fertilizerMassPerMl * $fertilizerInLiters * 1000, 3); // g
    }

    private function getNutritionComposition(
        Fertilizer $fertilizer,
        float $sessionSummaryFertilizerFlowInGrams
    ): array {
        $breakdown = [];

        $fertilizerComposition = (array) $fertilizer->nutrition_combination;

        foreach ($fertilizerComposition as $key => $value) {
            $breakdown[$key] = round(($value / 100) * $sessionSummaryFertilizerFlowInGrams, 3);
        }

        return $breakdown;
    }

    private function getBreakdownPerHectare(float $hectare, array $nutritionComposition): array
    {
        if ($hectare === 0 || empty($nutritionComposition)) {
            return [];
        }

        $breakdownPerHectare = [];

        foreach ($nutritionComposition as $key => $value) {
            $breakdownPerHectare[$key] = round($value / $hectare, 3);
        }

        return $breakdownPerHectare;
    }

    private function getBreakdownPerPlant(int $noOfPlants, array $nutritionComposition): array
    {
        if ($noOfPlants === 0 || empty($nutritionComposition)) {
            return [];
        }

        $breakdownPerPlant = [];

        foreach ($nutritionComposition as $key => $value) {
            $breakdownPerPlant[$key] = round($value / $noOfPlants, 3);
        }

        return $breakdownPerPlant;
    }

    public function siteLocations()
    {
        return UdoseAgStartMessage::select(['id', 'latitude', 'longitude', 'udose_ag_id', 'message_date'])
            ->with([
                'udoseAg' => function ($query) {
                    $query->select('id', 'name', 'status');
                },
            ])
            ->whereRaw(DB::raw('id  in (SELECT max(id) FROM udose_ag_start_messages)'))
            ->get();
    }
}

<?php

namespace App\Repositories\LabSample;

use App\Criterias\LabSampleListCriteria;
use App\Http\Requests\LabTest\LabSampleListRequestDTO;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Models\LabSample;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Site\Repositories\Site\SiteRepository;

/**
 * @LabSampleRepository
 */
class LabSampleRepository extends BaseDBRepository implements LabSampleInterface
{
    public function __construct(protected LabSample $model, protected SiteRepository $siteRepository) {}

    /**
     * @return mixed
     */
    public function index(LabSampleListRequestDTO $requestDTO, ?Closure $closure = null): LengthAwarePaginator
    {
        $model = $this->model->newQuery();

        (new LabSampleListCriteria($requestDTO))->apply($model);

        if ($closure) {
            $closure($model);
        }

        $model = $model->with(['site:id,name', 'labSampleType:id,name', 'sampleTakenBy:id,first_name,last_name,email,profile_picture']);

        return $model->orderByDesc('id')->paginate($requestDTO->pageSize);
    }

    /**
     * @return Builder|Builder[]|Collection|Model|null
     */
    public function show(Request $request, int $id)
    {
        return $this->model
            ->with([
                'site:id,name', 'labSampleType:id,name',
                'sampleTakenBy:id,first_name,last_name',
                'udoseSetting',
            ])
            ->find($id);
    }

    //    public function update(LabSampleRequest|array $request, int|string $id): Model
    //    {
    //        $labSample = $this->model->find($id);
    //        $labSample->fill($request->all());
    //        if ($request->hasFile('file')) {
    //            $labSample->file = $request->file('file')->store('LabSample', 's3');
    //        }
    //        $labSample->save();
    //
    //        return $labSample->refresh();
    //    }

    //    public function store(LabSampleRequest $request)
    //    {
    //        $site = $this->siteRepository->findSite($request->get('site_id'), ['setting']);
    //        $attributes = $request->all();
    //        $attributes['udose_setting_id'] = $site->setting?->udose_setting_id;
    //        if ($request->hasFile('file')) {
    //            $attributes['file'] = $request->file('file')->store('LabSample', 's3');
    //        }
    //        $this->model->fill($attributes);
    //        $this->model->save();
    //
    //        return $this->model->refresh();
    //    }
    public function findById(array $ids, ?Closure $closure = null): array|Collection
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->whereIn('id', $ids)->get();
    }

    protected function model(): Model
    {
        return new LabSample;
    }

    public function updatePatch(array $data, array|int $ids, ?Closure $closure = null): int
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->whereIn('id', $ids)->update($data);
    }

    public function getCustomerPropertyIds(array $labSampleIds): array
    {
        return array_unique(
            $this->model()->newQuery()->whereIn('id', $labSampleIds)
                ->pluck(LabSampleColumnConstant::CUSTOMER_PROPERTY_ID)->toArray()
        );
    }
}

<?php

namespace App\Criterias;

use App\Constants\DBTables;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteListRequestDTO;
use Modules\Site\Models\Site;

class UDoseSiteListCriteria implements CriteriaInterface
{
    public function __construct(private UDoseSiteListRequestDTO $uDoseSiteListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->uDoseSiteListRequestDTO->search) {
            $builder->where('name', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%')
                ->orWhere('site_number', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%')
                ->orWhereHas('device', function ($query) {
                    $query->where('serial_number', 'like', '%'.$this->uDoseSiteListRequestDTO->search.'%');
                });
        }

        if (! empty($this->uDoseSiteListRequestDTO->with)) {
            if ($this->uDoseSiteListRequestDTO->with === 'twenty_four_hours_graph') {
                $builder->with([
                    'udoseRecordTwentyFourHours' => function ($query) {
                        $query->where('udose_record_twenty_four_hours.message_date', '>=', now()->subDays(7));
                    },
                ]);
            }
        }

        if (str_starts_with($this->uDoseSiteListRequestDTO->sortBy, 'device')) {
            $builder->leftJoin('devices', 'sites.device_id', '=', 'devices.id');
        } else {
            if (str_starts_with($this->uDoseSiteListRequestDTO->sortBy, 'latest_setting')) {
                $builder->leftJoin('udose_record_settings as latestSetting', function ($join) {
                    $join->on('latestSetting.site_id', '=', 'sites.id')
                        ->whereRaw('latestSetting.id IN (SELECT MAX(id) FROM udose_record_settings GROUP BY site_id)');
                });
            } else {
                if (str_starts_with($this->uDoseSiteListRequestDTO->sortBy, 'nutrient_level')) {
                    $builder->leftJoin('udose_record_four_hours as latestFourHour', function ($join) {
                        $join->on('latestFourHour.site_id', '=', 'sites.id')
                            ->whereRaw(
                                'latestFourHour.id IN (SELECT MAX(id) FROM udose_record_four_hours GROUP BY site_id)'
                            );
                    });
                }
            }
        }

        if ((bool) $this->uDoseSiteListRequestDTO->assignedToMe) {
            $builder->whereRaw(sprintf('%s.customer_property_id IN (SELECT customer_property_id FROM customer_property_users WHERE user_id = ?)',
                DBTables::SITES), [auth()->id()]);
        }

        $sort = $this->resolveSortParameter($this->uDoseSiteListRequestDTO->sortBy);
        $builder->orderBy($sort, $this->uDoseSiteListRequestDTO->sortDirection);

        $builder->filter($this->uDoseSiteListRequestDTO->request);

        return $builder;
    }

    private function resolveSortParameter(string $data): string
    {
        $relationMapping = (new Site)->relationMapping;
        if (str_contains($data, '.')) {
            $explode = explode('.', $data);
            $explode[0] = $relationMapping[$explode[0]] ?? $explode[0];
            $explode[1] = $relationMapping[$explode[1]] ?? $explode[1];

            return $explode[0].'.'.$explode[1];
        } else {
            return $this->site->relationMapping[$data] ?? $data;
        }
    }
}

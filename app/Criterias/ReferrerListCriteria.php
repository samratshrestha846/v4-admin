<?php

namespace App\Criterias;

use App\Http\Requests\Referrer\ReferrerListRequestDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Auth\Models\User;

class ReferrerListCriteria implements CriteriaInterface
{
    public function __construct(private ReferrerListRequestDTO $listReferrerRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->listReferrerRequestDTO->search) {
            $users = User::whereRaw(
                "CONCAT(`first_name`,' ', `last_name`) LIKE ?",
                [sprintf('%%%s%%', $this->listReferrerRequestDTO->search)]
            )->get();

            $builder->whereIn('user_id', $users->pluck('id')->toArray());
        }

        return $builder;
    }
}

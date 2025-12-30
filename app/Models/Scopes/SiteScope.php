<?php

namespace App\Models\Scopes;

use App\Models\Site;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class SiteScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()?->user();

        if (auth()->id() && ! $user?->isDITMember()) {
            $siteIds = array_values(array_unique(Site::all()->pluck('id')->toArray()));
            $builder->whereIn('site_id', $siteIds);
        }
    }
}

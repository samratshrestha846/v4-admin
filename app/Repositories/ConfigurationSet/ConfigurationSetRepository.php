<?php

namespace App\Repositories\ConfigurationSet;

use App\Models\ConfigurationSet;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class ConfigurationSetRepository extends BaseRepository implements ConfigurationSetInterface
{
    public function __construct(ConfigurationSet $model)
    {
        parent::__construct($model);
    }

    public function getConfigurationSet(): Collection
    {
        return $this->model->get();
    }
}

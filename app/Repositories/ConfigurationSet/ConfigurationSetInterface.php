<?php

namespace App\Repositories\ConfigurationSet;

use Illuminate\Database\Eloquent\Collection;

interface ConfigurationSetInterface
{
    public function getConfigurationSet(): Collection;
}

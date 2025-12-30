<?php

namespace Modules\Horticulture\Models\Concerns\Traits;

use Modules\Horticulture\Models\Concerns\Scopes\UDoseAgScope;

trait HasUDoseAgScope
{
    protected static function bootHasUDoseAgScope(): void
    {
        static::addGlobalScope(new UDoseAgScope);
    }
}

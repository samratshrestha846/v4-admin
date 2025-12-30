<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Device\Models\Device;

trait HasDevice
{
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}

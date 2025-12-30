<?php

declare(strict_types=1);

namespace Modules\Device\Models\Relations;

use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Log;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DoserUsageColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\DeviceConfiguration;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\DoserUsage;
use Modules\Device\Models\StockType;
use Modules\Horticulture\Models\UDoseAgInstallation;
use Modules\Site\Models\Site;

/**
 * Trait DeviceRelations
 */
trait DeviceRelations
{
    public function deviceConfiguration(): BelongsTo
    {
        return $this->belongsTo(
            DeviceConfiguration::class,
            DeviceColumnConstant::DEVICE_CONFIGURATION_ID,
            DeviceConfigurationColumnConstant::ID
        );
    }

    public function stockType(): BelongsTo
    {
        return $this->belongsTo(
            StockType::class,
            DeviceColumnConstant::STOCK_TYPE_ID,
            StockTypeColumnConstant::ID
        );
    }

    public function stockTypeHistory(): HasMany
    {
        return $this->hasMany(DeviceStock::class)->orderByDesc('device_stocks.id');
    }

    public function site(): HasOne
    {
        return $this->hasOne(Site::class, SiteColumnConstant::DEVICE_ID, DeviceColumnConstant::ID);
    }

    public function log(): MorphMany
    {
        return $this->morphMany(Log::class, 'model')
            ->where('type', 'note');
    }

    public function deviceStocks(): BelongsToMany
    {
        return $this->belongsToMany(StockType::class, 'device_stocks');
    }

    public function doserUsage(): HasOne
    {
        return $this->hasOne(DoserUsage::class, DoserUsageColumnConstant::DEVICE_ID, DeviceColumnConstant::ID);
    }

    public function udoseAgInstallations(): HasMany
    {
        return $this->hasMany(UDoseAgInstallation::class, UDoseAgInstallation::DEVICE_ID, self::ID);
    }
}

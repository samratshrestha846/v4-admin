<?php

namespace Database\Seeders\Fakers;

use Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceConfiguration;
use Spatie\Tags\Tag;
use Throwable;

/**
 * @TagSeeder
 *
 * This class is to run manually in dev and prod environment for one time.
 * The tags stored in device configurations and devices table are moved to tags table.
 */
class UpdatePreviousTagsToNewTable extends Seeder
{
    /**
     * @throws Throwable
     */
    public function run(): void
    {
        DB::beginTransaction();

        try {
            $deviceConfigurations = DeviceConfiguration::whereNotNull('tags')->select('id', 'tags')->get();

            foreach ($deviceConfigurations as $deviceConfiguration) {
                $tags = $deviceConfiguration->tags;

                if (is_string($tags)) {
                    $tags = json_decode($tags, true);
                }

                if (is_array($tags)) {
                    $tagNames = collect($tags)->map(function ($tag) {
                        return $tag ?? null;
                    })->filter();

                    Tag::findOrCreate($tagNames, 'Device');
                }
            }

            $deviceExtras = Device::whereNotNull('extras')->get();

            foreach ($deviceExtras as $device) {
                $extras = $device->extras;
                if (isset($extras['tags'])) {
                    $tagNames = $extras['tags'];
                    $tagIds = Tag::whereIn('name->en', $tagNames)->pluck('id');
                    $existingTags = Tag::find($tagIds);
                    $device->syncTags($existingTags);

                    unset($extras['tags']);
                    if (empty($extras)) {
                        $extras = null;
                    }
                    $device->extras = $extras;
                    $device->save();
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('TagSeeder error: '.$e->getMessage());
        }
    }
}

<?php

use App\Helpers\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * User Action Activity Log
 */
if (! function_exists('activity_log')) {
    function activity_log(
        string $modelType,
        int $modelId,
        string $type,
        ?object $newValue,
        ?object $oldValue = null
    ): void {
        $activityLog = new ActivityLog;
        $activityLog->setUserId((int) Auth::id());
        $activityLog->setModelType($modelType);
        $activityLog->setModelId($modelId);
        $activityLog->setType($type);
        $activityLog->setNewValue($newValue);
        $activityLog->setOldValue($oldValue);
        $activityLog->createActivityLog();
    }
}

/**
 * Create notes on any model
 */
if (! function_exists('note_log')) {
    function note_log($modelType, $modelId, $description): void
    {
        $activityLog = new ActivityLog;
        $activityLog->setModelType($modelType);
        $activityLog->setModelId($modelId);
        $activityLog->setDescription($description);
        $activityLog->createNoteLog();
    }
}

if (! function_exists('roundTwo')) {
    function roundTwo(int|float $num): float
    {
        return round($num, 2);
    }
}

/**
 * Get dateFrom and dateTo from request with optional subDays parameter
 *
 * @param  Request  $request
 * @param  int  $subDays
 * @return array [$dateFrom, $dateTo]
 */
if (! function_exists('get_date_from_request')) {
    function get_date_from_request(Request $request, $subDays = 7): array
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $dateFrom = $dateFrom ? Carbon::parse($dateFrom)->startOfDay()->toDateTimeString() : Carbon::now()->subDays($subDays)->toDateTimeString();
        $dateTo = $dateTo ? Carbon::parse($dateTo)->endOfDay()->toDateTimeString() : Carbon::now()->endOfDay()->toDateTimeString();

        return [$dateTo, $dateFrom];
    }

    if (! function_exists('upload_file_to_s3')) {
        /**
         * Upload files to S3 Bucket with error handling
         *
         * @param  string  $key  Form field name
         * @param  string  $folder  Target folder
         * @return string|null File path or null on failure
         */
        function upload_file_to_s3(Request $request, string $key, string $folder): ?string
        {
            if (! $request->hasFile($key)) {
                return null;
            }

            $file = $request->file($key);
            $stream = null;

            try {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $sanitizedName = Str::slug($originalName);
                $extension = $file->getClientOriginalExtension();
                $filename = sprintf('%s_%s.%s', time(), $sanitizedName, $extension);

                $filePath = trim($folder, '/').'/'.$filename;
                $stream = fopen($file->getRealPath(), 'rb');

                Storage::disk('s3')->put($filePath, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }

                return $filePath;
            } catch (Throwable $e) {
                if (is_resource($stream)) {
                    fclose($stream);
                }

                Log::error('S3 Upload Failed', [
                    'filename' => $file->getClientOriginalName(),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                return null;
            }
        }
    }

}

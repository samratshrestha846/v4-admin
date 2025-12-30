<?php

namespace App\Http\Requests\HealthCheck;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @HealthCheckSettingsRequest
 *
 * @OA\Schema(
 *     description="Health Check Settings Model",
 *     title="Health Check Settings Model",
 *     schema="HealthCheckSettingsRequest",
 *
 *     @OA\Xml(
 *         name="HealthCheckSettingsRequest"
 *     ),
 *     required={"checking_enabled", "tank_level", "water_flow"},
 *
 *     @OA\Property(property="checking_enabled", type="boolean", example=true),
 *     @OA\Property(property="tank_level", type="boolean", example=true),
 *     @OA\Property(property="tank_level_threshold", type="numeric", example=10),
 *     @OA\Property(property="water_flow", type="boolean", example=true),
 *     @OA\Property(property="water_flow_threshold_hours", type="numeric", example=10),
 *     @OA\Property(property="water_leak", type="boolean", example=true),
 *     @OA\Property(property="max_water_flow_limit", type="numeric", example=10),
 *     @OA\Property(property="max_water_flow_limit_hrs", type="numeric", example=10),
 * )
 */
class HealthCheckSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'checking_enabled' => 'required|boolean',
            'tank_level' => 'required|boolean',
            'tank_level_threshold' => 'nullable|numeric',
            'water_flow' => 'required|boolean',
            'water_flow_threshold_hours' => 'nullable|numeric',
        ];
    }
}

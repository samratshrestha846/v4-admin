<?php

namespace App\Http\Requests\Log;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema (
 *      description="Log Request",
 *      title="Log Request",
 *      schema="LogRequest",
 *
 *      @OA\Xml(
 *          name="LogRequest"
 *      ),
 *
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::MODEL_TYPE, type="string", example="site"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::MODEL_ID, type="integer", example="1"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::TYPE, type="string", example="create"),
 *     @OA\Property (property=\App\Models\Concerns\ColumnConstants\LogColumnConstant::DESCRIPTION, type="string", example="Site created"),
 * )
 */
class LogCreateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'model_type' => 'required|max:255',
            'model_id' => 'required|integer',
            'type' => 'required|max:255',
            'description' => 'required|max:255',
        ];
    }
}

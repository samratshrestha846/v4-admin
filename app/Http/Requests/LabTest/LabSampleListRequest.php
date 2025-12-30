<?php

namespace App\Http\Requests\LabTest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="Lab Sample List Request",
 *     description="Lab Sample List Request body data",
 *     schema="LabSampleListRequest",
 *
 *     @OA\Property(
 *     property="sample_type_id",
 *     type="integer",
 *     description="Sample Type Id",
 *     example="1"
 *      ),
 *     @OA\Property(
 *     property="site_id",
 *     type="integer",
 *     description="Site Id",
 *     example="1"
 *      ),
 *     @OA\Property(
 *     property="customer_id",
 *     type="integer",
 *     description="Customer Id",
 *     example="1"
 *      ),
 *     @OA\Property(
 *     property="customer_property_id",
 *     type="integer",
 *     description="Customer Property Id",
 *     example="1"
 *      ),
 *     @OA\Property(
 *     property="search",
 *     type="string",
 *     description="Search by sample id",
 *     example="Search by sample id"
 *      ),
 *     )
 */
class LabSampleListRequest extends FormRequest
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
            'sample_type_id' => 'nullable|exists:lab_sample_types,id',
            'site_id' => 'nullable|exists:sites,id',
            'customer_id' => ['nullable', Rule::exists(Customer::class, Customer::ID)],
            'customer_property_id' => ['nullable', Rule::exists(CustomerProperty::class, CustomerProperty::ID)],
            'search' => 'nullable',
            'lab_report_id' => 'nullable|exists:lab_reports,id',
        ];
    }
}

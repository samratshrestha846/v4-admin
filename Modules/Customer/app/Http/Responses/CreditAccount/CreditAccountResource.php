<?php

namespace Modules\Customer\Http\Responses\CreditAccount;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserShortResource;
use Modules\Customer\Http\Responses\Customer\CustomerShortResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;

/**
 * @OA\Schema(
 *     description="Credit Account Resource",
 *     title="CreditAccountResource",
 *     schema="CreditAccountResource",
 *
 *     @OA\Xml(name="CreditAccountResource"),
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="customer_id", type="integer", example=10),
 *     @OA\Property(property="token", type="string", example="abc123token"),
 *     @OA\Property(property="token_expires_at", type="string", format="date-time", example="2025-12-31T23:59:59Z"),
 *     @OA\Property(property="short_url", type="string", example="https://short.url/abc"),
 *     @OA\Property(property="status", type="string", example="pending"),
 *     @OA\Property(property="authorized_representative_name", type="string", example="John Doe"),
 *     @OA\Property(property="signature_file_path", type="string", example="/signatures/john_doe.png"),
 *     @OA\Property(property="legal_entity_name", type="string", example="Doe Enterprises Pty Ltd"),
 *     @OA\Property(property="trading_name", type="string", example="Doe Trading"),
 *     @OA\Property(property="abn", type="string", example="12345678901"),
 *     @OA\Property(property="acn", type="string", example="987654321"),
 *     @OA\Property(property="business_structure", type="string", example="Sole Trader"),
 *     @OA\Property(property="year_of_inception", type="string", example="2010"),
 *     @OA\Property(property="business_address", type="string", example="123 Business St, Sydney, NSW"),
 *     @OA\Property(property="billing_address", type="string", example="456 Billing Rd, Sydney, NSW"),
 *     @OA\Property(property="date_of_submission", type="string", format="date", example="2025-01-01"),
 *     @OA\Property(property="approved_by_id", type="integer", nullable=true, example=3),
 *     @OA\Property(property="approved_at", type="string", format="date-time", nullable=true, example="2025-02-01T14:30:00Z"),
 *     @OA\Property(property="signature_file_url", type="string", example="https://s3.amazonaws.com/your-bucket/signatures/john_doe.png"),
 *     @OA\Property(
 *         property="customer",
 *         ref="#/components/schemas/CustomerShortResource"
 *     ),
 *     @OA\Property(
 *         property="approved_by",
 *         ref="#/components/schemas/UserShortResource"
 *     ),
 *     @OA\Property(
 *         property="credit_account_contacts",
 *         type="array",
 *
 *         @OA\Items(type="object")
 *     ),
 *
 *     @OA\Property(
 *         property="credit_account_directors",
 *         type="array",
 *
 *         @OA\Items(type="object")
 *     )
 * )
 */
class CreditAccountResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            CreditAccountColumnConstant::ID => $this->resource->getAttribute(CreditAccountColumnConstant::ID),
            CreditAccountColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(CreditAccountColumnConstant::CUSTOMER_ID),
            CreditAccountColumnConstant::TOKEN => $this->resource->getAttribute(CreditAccountColumnConstant::TOKEN),
            CreditAccountColumnConstant::TOKEN_EXPIRES_AT => $this->resource->getAttribute(CreditAccountColumnConstant::TOKEN_EXPIRES_AT),
            CreditAccountColumnConstant::SHORT_URL => $this->resource->getAttribute(CreditAccountColumnConstant::SHORT_URL),
            CreditAccountColumnConstant::STATUS => $this->resource->getAttribute(CreditAccountColumnConstant::STATUS),
            CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME => $this->resource->getAttribute(CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME),
            CreditAccountColumnConstant::SIGNATURE_FILE_PATH => $this->resource->getAttribute(CreditAccountColumnConstant::SIGNATURE_FILE_PATH),
            CreditAccountColumnConstant::LEGAL_ENTITY_NAME => $this->resource->getAttribute(CreditAccountColumnConstant::LEGAL_ENTITY_NAME),
            CreditAccountColumnConstant::TRADING_NAME => $this->resource->getAttribute(CreditAccountColumnConstant::TRADING_NAME),
            CreditAccountColumnConstant::ABN => $this->resource->getAttribute(CreditAccountColumnConstant::ABN),
            CreditAccountColumnConstant::ACN => $this->resource->getAttribute(CreditAccountColumnConstant::ACN),
            CreditAccountColumnConstant::BUSINESS_STRUCTURE => $this->resource->getAttribute(CreditAccountColumnConstant::BUSINESS_STRUCTURE),
            CreditAccountColumnConstant::YEAR_OF_INCEPTION => $this->resource->getAttribute(CreditAccountColumnConstant::YEAR_OF_INCEPTION),
            CreditAccountColumnConstant::BUSINESS_ADDRESS => $this->resource->getAttribute(CreditAccountColumnConstant::BUSINESS_ADDRESS),
            CreditAccountColumnConstant::BILLING_ADDRESS => $this->resource->getAttribute(CreditAccountColumnConstant::BILLING_ADDRESS),
            CreditAccountColumnConstant::DATE_OF_SUBMISSION => $this->resource->getAttribute(CreditAccountColumnConstant::DATE_OF_SUBMISSION),
            CreditAccountColumnConstant::APPROVED_BY_ID => $this->resource->getAttribute(CreditAccountColumnConstant::APPROVED_BY_ID),
            CreditAccountColumnConstant::APPROVED_AT => $this->resource->getAttribute(CreditAccountColumnConstant::APPROVED_AT),
            'customer' => CustomerShortResource::make($this->whenLoaded('customer')),
            'approved_by' => UserShortResource::make($this->whenLoaded('approvedBy')),
            'credit_account_contacts' => $this->whenLoaded('creditAccountContacts'),
            'credit_account_directors' => $this->whenLoaded('creditAccountDirectors'),
            'signature_file_url' => $this->resource->getAttribute('signature_file_url'),
        ];
    }
}

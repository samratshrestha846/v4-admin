<?php

namespace App\Http\Requests\Sale;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SaleRequestDTO implements RequestDTO
{
    public int $customerId;

    public ?string $productDetail;

    public float $totalBilledAmount;

    public float $totalReceivedAmount;

    public ?string $purchaseDate;

    public ?string $billClearedDate;

    public ?string $externalInvoiceNumber;

    public function fromRequest(FormRequest|Request $request): SaleRequestDTO
    {
        $this->customerId = $request->input(SaleColumnConstant::CUSTOMER_ID) ? (int) $request->input(SaleColumnConstant::CUSTOMER_ID) : null;
        $this->productDetail = (string) $request->input(SaleColumnConstant::PRODUCT_DETAIL);
        $this->totalBilledAmount = (float) $request->input(SaleColumnConstant::TOTAL_BILLED_AMOUNT);
        $this->totalReceivedAmount = (float) $request->input(SaleColumnConstant::TOTAL_RECEIVED_AMOUNT);
        $this->purchaseDate = $request->input(SaleColumnConstant::PURCHASE_DATE);
        $this->billClearedDate = $request->input(SaleColumnConstant::BILL_CLEARED_DATE);
        $this->externalInvoiceNumber = $request->input(SaleColumnConstant::EXTERNAL_INVOICE_NUMBER);

        return $this;
    }

    public function toArray(): array
    {
        return [
            SaleColumnConstant::CUSTOMER_ID => $this->customerId,
            SaleColumnConstant::PRODUCT_DETAIL => $this->productDetail,
            SaleColumnConstant::TOTAL_BILLED_AMOUNT => $this->totalBilledAmount,
            SaleColumnConstant::TOTAL_RECEIVED_AMOUNT => $this->totalReceivedAmount,
            SaleColumnConstant::PURCHASE_DATE => $this->purchaseDate,
            SaleColumnConstant::BILL_CLEARED_DATE => $this->billClearedDate,
            SaleColumnConstant::EXTERNAL_INVOICE_NUMBER => $this->externalInvoiceNumber,
        ];
    }
}

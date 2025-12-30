<?php

declare(strict_types=1);

namespace Modules\Customer\Services\RequestServices;

use App\Exceptions\CustomException;
use App\Jobs\Mail\SendMailJob;
use App\Mail\CreditAccountLinkMail;
use App\Repositories\Customer\CustomerInterface;
use App\Services\RequestServices\BaseRequestService;
use AshAllenDesign\ShortURL\Classes\Builder;
use AshAllenDesign\ShortURL\Exceptions\ShortURLException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Modules\Customer\Enums\CreditAccountContactTypes;
use Modules\Customer\Enums\CreditAccountStatus;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountPublicRequest;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountUpdateRequest;
use Modules\Customer\Http\Requests\Customer\CreditAccountRequestDTO;
use Modules\Customer\Http\Responses\CreditAccount\CreditAccountResource;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountContactColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountDirectorColumnConstant;
use Modules\Customer\Models\CreditAccount;
use Modules\Customer\Models\Customer;
use Modules\Customer\Repositories\CreditAccount\CreditAccountRepositoryInterface;

class CreditAccountRequestService extends BaseRequestService
{
    public function __construct(
        protected CreditAccountRepositoryInterface $repository,
        protected CustomerInterface $customerRepository
    ) {
        $this->jsonResource = new CreditAccountResource([]);
    }

    /**
     * @throws CustomException
     */
    public function sendCreditAccountLink(int $id): mixed
    {
        return $this->dbTransaction(function () use ($id) {
            $token = Str::random(32);
            $shortUrl = $this->generateShortURL($token);

            /** @var Customer $customer */
            $customer = $this->customerRepository->getById($id);
            SendMailJob::dispatch($customer->email, new CreditAccountLinkMail($customer, $shortUrl));

            return $this->repository->create([
                CreditAccountColumnConstant::CUSTOMER_ID => $id,
                CreditAccountColumnConstant::TOKEN => $token,
                CreditAccountColumnConstant::TOKEN_EXPIRES_AT => now()->addDays(30),
                CreditAccountColumnConstant::SHORT_URL => $shortUrl,
                CreditAccountColumnConstant::STATUS => CreditAccountStatus::SENT->value,
            ]);
        });
    }

    /**
     * @throws ShortURLException
     */
    protected function generateShortURL($token): mixed
    {
        $baseUrl = rtrim(Config::get('app.frontend_url'), '/');
        $destinationUrl = "{$baseUrl}/credit-accounts/token/{$token}";

        return app(Builder::class)->destinationUrl($destinationUrl)->make()->default_short_url;
    }

    /**
     * @throws CustomException
     */
    public function create(CreditAccountPublicRequest $request, string $token): object
    {

        return $this->dbTransaction(function () use ($request, $token) {
            $validated = $request->validated();
            /** @var CreditAccount $creditAccount */
            $creditAccount = $this->repository->getFirstByKey(key: CreditAccountColumnConstant::TOKEN, value: $token);

            $this->clearPreviousSubmissions($creditAccount);

            $signatureFilePath = '';
            if ($request->has('signature_file')) {
                $signatureFilePath = upload_file_to_s3(request: $request, key: 'signature_file', folder: 'signatures');
            }

            $creditAccount->update([
                CreditAccountColumnConstant::SIGNATURE_FILE_PATH => $signatureFilePath,
                CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME => $validated[CreditAccountColumnConstant::AUTHORIZED_REPRESENTATIVE_NAME],
                CreditAccountColumnConstant::LEGAL_ENTITY_NAME => $validated[CreditAccountColumnConstant::LEGAL_ENTITY_NAME],
                CreditAccountColumnConstant::TRADING_NAME => $validated[CreditAccountColumnConstant::TRADING_NAME],
                CreditAccountColumnConstant::ABN => $validated[CreditAccountColumnConstant::ABN],
                CreditAccountColumnConstant::ACN => $validated[CreditAccountColumnConstant::ACN] ?? null,
                CreditAccountColumnConstant::BUSINESS_STRUCTURE => $validated[CreditAccountColumnConstant::BUSINESS_STRUCTURE],
                CreditAccountColumnConstant::YEAR_OF_INCEPTION => $validated[CreditAccountColumnConstant::YEAR_OF_INCEPTION],
                CreditAccountColumnConstant::BUSINESS_ADDRESS => $validated[CreditAccountColumnConstant::BUSINESS_ADDRESS],
                CreditAccountColumnConstant::BILLING_ADDRESS => $validated[CreditAccountColumnConstant::BILLING_ADDRESS],
                CreditAccountColumnConstant::STATUS => CreditAccountStatus::SUBMITTED->value,
                CreditAccountColumnConstant::DATE_OF_SUBMISSION => now()->format('Y-m-d'),
            ]);

            $this->createCreditAccountContacts($creditAccount, $validated);
            $this->createCreditAccountDirectors($creditAccount, $validated);

        });

    }

    protected function clearPreviousSubmissions(CreditAccount $creditAccount): void
    {
        $creditAccount->creditAccountContacts()->delete();
        $creditAccount->creditAccountDirectors()->delete();
    }

    /**
     * @throws CustomException
     */
    public function update(CreditAccountUpdateRequest $request, int $id): mixed
    {
        $creditAccountDTO = (new CreditAccountRequestDTO)->fromRequest($request);

        return $this->dbTransaction(function () use ($creditAccountDTO, $id) {
            /** @var CreditAccount $creditAccount */
            $creditAccount = $this->repository->getById($id);

            $this->clearPreviousSubmissions($creditAccount);

            $creditAccount->update($creditAccountDTO->toArray());

            $this->createCreditAccountContacts($creditAccount, $creditAccountDTO->toArray());
            $this->createCreditAccountDirectors($creditAccount, $creditAccountDTO->toArray());

            return $creditAccount;
        });
    }

    protected function createCreditAccountContacts(CreditAccount $creditAccount, array $validated): void
    {
        $creditAccount->creditAccountContacts()->create([
            CreditAccountContactColumnConstant::TYPE => CreditAccountContactTypes::PRIMARY,
            CreditAccountContactColumnConstant::NAME => $validated['primary_contact'][CreditAccountContactColumnConstant::NAME],
            CreditAccountContactColumnConstant::EMAIL => $validated['primary_contact'][CreditAccountContactColumnConstant::EMAIL],
            CreditAccountContactColumnConstant::POSITION => $validated['primary_contact'][CreditAccountContactColumnConstant::POSITION],
            CreditAccountContactColumnConstant::PHONE => $validated['primary_contact'][CreditAccountContactColumnConstant::PHONE],
        ]);

        $creditAccount->creditAccountContacts()->create([
            CreditAccountContactColumnConstant::TYPE => CreditAccountContactTypes::ACCOUNT_PAYABLE,
            CreditAccountContactColumnConstant::NAME => $validated['accounts_payable_contact'][CreditAccountContactColumnConstant::NAME],
            CreditAccountContactColumnConstant::EMAIL => $validated['accounts_payable_contact'][CreditAccountContactColumnConstant::EMAIL],
            CreditAccountContactColumnConstant::POSITION => $validated['accounts_payable_contact'][CreditAccountContactColumnConstant::POSITION],
            CreditAccountContactColumnConstant::PHONE => $validated['accounts_payable_contact'][CreditAccountContactColumnConstant::PHONE],
        ]);
    }

    protected function createCreditAccountDirectors(CreditAccount $creditAccount, array $validated): void
    {
        $directors = $validated['directors'] ?? [];
        if (is_string($directors)) {
            $directors = json_decode($directors, true);
        }
        foreach ($directors as $directorData) {
            $creditAccount->creditAccountDirectors()->create([
                CreditAccountDirectorColumnConstant::NAME => $directorData[CreditAccountDirectorColumnConstant::NAME],
                CreditAccountDirectorColumnConstant::POSITION => $directorData[CreditAccountDirectorColumnConstant::POSITION],
                CreditAccountDirectorColumnConstant::DATE_OF_BIRTH => $directorData[CreditAccountDirectorColumnConstant::DATE_OF_BIRTH],
                CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER => $directorData[CreditAccountDirectorColumnConstant::DRIVING_LICENSE_NUMBER],
                CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS => $directorData[CreditAccountDirectorColumnConstant::REGISTERED_ADDRESS],
            ]);
        }
    }

    /**
     * @throws CustomException
     */
    public function resendCreditAccountLink(int $id): mixed
    {
        return $this->dbTransaction(function () use ($id) {
            $creditAccount = $this->repository->getById($id);
            $creditAccount->load('customer');
            $token = Str::random(32);
            $shortUrl = $this->generateShortURL($token);

            /** @var Customer $customer */
            $customer = $creditAccount->customer;
            SendMailJob::dispatch($customer->email, new CreditAccountLinkMail($customer, $shortUrl));

            $creditAccount->update([
                CreditAccountColumnConstant::TOKEN => $token,
                CreditAccountColumnConstant::TOKEN_EXPIRES_AT => now()->addDays(30),
                CreditAccountColumnConstant::SHORT_URL => $shortUrl,
                CreditAccountColumnConstant::STATUS => CreditAccountStatus::SENT->value,
            ]);
        });

    }

    public function getDetails(int $id): Model|JsonResource
    {
        $creditAccount = $this->repository->getFirstByKey(CreditAccountColumnConstant::CUSTOMER_ID, $id);
        $creditAccount->load(['customer', 'approvedBy', 'creditAccountContacts', 'creditAccountDirectors']);

        return $this->toJsonResource($creditAccount);
    }
}

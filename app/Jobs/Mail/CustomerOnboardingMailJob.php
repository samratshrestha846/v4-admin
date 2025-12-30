<?php

namespace App\Jobs\Mail;

use App\Constants\Status;
use App\Enums\EmailLogTypeEnum;
use App\Mail\OnboardingEmailStatusMailable;
use App\Models\Concerns\ColumnConstants\EmailLogColumnConstant;
use App\Models\EmailLog;
use App\Repositories\Customer\CustomerInterface;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Modules\Auth\Emails\OnboardingEmail;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepository;
use Modules\Customer\Http\Requests\Customer\OnboardingEmailDTO;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;

/**
 * @property Collection<int, User> $users
 */
class CustomerOnboardingMailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private readonly OnboardingEmailDTO $onboardingEmailDTO
    ) {}

    public function handle(): void
    {
        $results = [];
        $userRepository = app(UserRepository::class);
        $customerInterface = app(CustomerInterface::class);

        /** @var Collection<int,User> $users */
        $users = $userRepository->getAllByKey(
            key: UserColumnConstant::CUSTOMER_ID,
            value: $this->onboardingEmailDTO->customerId,
            closure: function ($builder) {
                $builder->where(UserColumnConstant::STATUS, Status::ACTIVE);
                if (! empty($this->onboardingEmailDTO->userIds)) {
                    $builder->whereIn(UserColumnConstant::ID, $this->onboardingEmailDTO->userIds);
                }
            }
        );

        /** @var Customer $customer */
        $customer = $customerInterface->getById($this->onboardingEmailDTO->customerId);

        foreach ($users as $user) {
            DB::transaction(function () use ($user, &$results) {
                $tempPassword = $this->generateTemporaryPassword();
                $user->update([
                    UserColumnConstant::PASSWORD => Hash::make($tempPassword),
                ]);

                $mailable = new OnboardingEmail(user: $user, password: $tempPassword);

                try {
                    Mail::to($user->email)->send($mailable);

                    $results[] = ['email' => $user->email, 'status' => true];

                    $this->logEmailActivity(
                        user: $user,
                        subject: $mailable->subject,
                        isSent: true,
                        status: 'Sent'
                    );
                } catch (Exception $e) {
                    Log::critical($e);
                    $results[] = ['email' => $user->email, 'status' => false];

                    $this->logEmailActivity(
                        user: $user,
                        subject: $mailable->subject,
                        isSent: false,
                        status: 'Failed',
                        errorMessage: $e->getMessage()
                    );
                }
            });
        }

        if (! empty($this->onboardingEmailDTO->senderSnapshot['email'])) {
            Mail::to($this->onboardingEmailDTO->senderSnapshot['email'])->send(
                new OnboardingEmailStatusMailable(
                    userSnapshot: $this->onboardingEmailDTO->senderSnapshot,
                    deliveryResults: $results,
                    customerBusinessName: $customer->business_name
                )
            );
        }

        $customerInterface->update([
            CustomerColumnConstant::ONBOARDING_EMAIL_SENT => true,
        ], $customer->id);
    }

    private function logEmailActivity(
        User $user,
        string $subject,
        bool $isSent,
        string $status,
        ?string $errorMessage = null
    ): void {
        $log = EmailLog::updateOrCreate(
            [
                EmailLogColumnConstant::RECIPIENT_ID => $user->id,
                EmailLogColumnConstant::RECIPIENT_TYPE => $user->getMorphClass(),
                EmailLogColumnConstant::TYPE => EmailLogTypeEnum::ONBOARDING->value,
            ],
            [
                EmailLogColumnConstant::RECIPIENT => $user->email,
                EmailLogColumnConstant::SUBJECT => $subject,
                EmailLogColumnConstant::IS_SENT => $isSent,
                EmailLogColumnConstant::STATUS => $status,
                EmailLogColumnConstant::ERROR_MESSAGE => $errorMessage,
                EmailLogColumnConstant::SENT_AT => now(),
                EmailLogColumnConstant::SENDER_SNAPSHOT => $this->onboardingEmailDTO->senderSnapshot,
            ]
        );

        $log->increment(EmailLogColumnConstant::ATTEMPT);
    }

    private function generateTemporaryPassword(): string
    {
        return Str::random(10);
    }
}

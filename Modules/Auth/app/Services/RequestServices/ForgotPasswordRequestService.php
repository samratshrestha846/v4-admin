<?php

namespace Modules\Auth\Services\RequestServices;

use App\Constants\Status;
use App\Exceptions\BaseException;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Modules\Auth\Models\Concerns\ColumnConstants\PasswordResetColumnConstant;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\PasswordReset;
use Modules\Auth\Models\User;
use stdClass;

class ForgotPasswordRequestService extends BaseRequestService
{
    public function forgotPassword(string $email): stdClass
    {
        $user = $this->getOrFail($email);
        $token = $this->generateToken();

        $passwordReset = PasswordReset::query()
            ->where(PasswordResetColumnConstant::EMAIL, $user->email)
            ->first();

        if ($passwordReset) {
            PasswordReset::query()->where(PasswordResetColumnConstant::EMAIL, $user->email)->delete();
        }

        PasswordReset::insert([
            PasswordResetColumnConstant::EMAIL => $user->email,
            PasswordResetColumnConstant::TOKEN => $token,
            Model::CREATED_AT => now(),
        ]);

        $passwordResetObj = new stdClass;
        $passwordResetObj->email = $user->email;
        $passwordResetObj->token = $token;
        $passwordResetObj->first_name = $user->first_name;
        $passwordResetObj->created_at = now()->toDateTimeString();

        return $passwordResetObj;
    }

    protected function getOrFail($email): User
    {
        $user = User::query()
            ->where(UserColumnConstant::EMAIL, $email)
            ->where(UserColumnConstant::STATUS, Status::ACTIVE)
            ->first();

        if (! $user) {
            throw new BaseException('The email is not a valid registered account');
        }

        return $user;
    }

    protected function generateToken(): string
    {
        return time().Str::random(50);
    }
}

<?php

declare(strict_types=1);

namespace Modules\Auth\Models;

use App\AwsWrapper;
use App\Concerns\Database\Customer\HasCustomerScope;
use App\Constants\Constants;
use App\Constants\PermissionConstants;
use App\Constants\RoleConstants;
use App\Enums\DatabaseConnection;
use App\Exceptions\UnauthorizedException;
use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use App\Models\Log;
use App\Models\NotificationSetting;
use App\Models\Referrer;
use App\Models\UserPreference;
use Carbon\CarbonInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\HasApiTokens;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\Concerns\Scopes\UserScopes;
use Modules\Auth\Services\OTPCodeVerification;
use Modules\Customer\Models\Customer;
use Modules\Customer\Models\CustomerProperty;
use Modules\DITConnect\Model\Staff;
use Spatie\Permission\Traits\HasRoles;

/**
 * @User
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property-read string $name
 * @property string $email
 * @property string $phone_number
 * @property string $password
 * @property array $platforms
 * @property int $status
 * @property int $customer_id
 * @property CarbonInterface|null $last_active
 * @property string $remember_token
 * @property string $profile_picture
 * @property string $fcm_topic
 */
class User extends Authenticatable implements UserColumnConstant
{
    use HasApiTokens;
    use HasCustomerScope;
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use UserScopes;

    public const DIT_USER_RELATION_CLASS_PATH = 'App\Models\Uhub\User';

    protected $connection = DatabaseConnection::AUTH_DB->value;

    protected string $guard_name = 'api';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        self::FIRST_NAME,
        self::LAST_NAME,
        self::EMAIL,
        self::PASSWORD,
        self::STATUS,
        self::CUSTOMER_ID,
        self::PHONE_NUMBER,
        self::PROFILE_PICTURE,
        self::PLATFORMS,
        self::FCM_TOPIC,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        self::PASSWORD,
        self::REMEMBER_TOKEN,
    ];

    protected $appends = ['profile_picture_url', 'name'];

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    public function log(): HasMany
    {
        return $this->setConnection('mysql')->hasMany(Log::class, 'model_id', 'id');
    }

    public function notificationSettings(): HasMany
    {
        return $this->hasMany(NotificationSetting::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function preferences(): HasMany
    {
        return $this->hasMany(UserPreference::class);
    }

    public function findForPassport($username)
    {
        return $this->where('email', $username)
            ->orWhere('email2', $username)
            ->first();
    }

    public function validateForPassportPasswordGrant($password): bool
    {
        /**
         * If the user has received OTP code and it is verified then we don't need to check the password
         * Or else it is normal login, so check password
         */
        $otpVerified = OTPCodeVerification::getInstance();
        if ($otpVerified->isVerified()) {
            return true;
        }

        return Hash::check($password, $this->getAuthPassword());
    }

    public function isCustomer(): bool
    {
        return $this->hasRole(RoleConstants::ROLE_CUSTOMER);
    }

    public function isStationManager(): bool
    {
        return $this->hasRole(RoleConstants::ROLE_STATION_MANAGER);
    }

    public function isDITMember(): bool
    {
        return $this->hasRole(RoleConstants::ROLE_ADMIN)
            || $this->hasRole(RoleConstants::ROLE_SUPER_ADMIN)
            || $this->hasRole(RoleConstants::ROLE_MANAGER);
    }

    public function getProfilePictureUrlAttribute(): ?string
    {
        $fileUrl = null;
        $awsWrapper = new AwsWrapper;
        if (! is_null($this->profile_picture)) {
            $fileUrl = $awsWrapper->getFileUrl($this->profile_picture);
        }

        return $fileUrl;
    }

    public function customerProperties(): BelongsToMany
    {
        return $this->belongsToMany(
            CustomerProperty::class,
            'customer_property_users',
            'user_id',
            'customer_property_id'
        );
    }

    public function referrer(): HasOne
    {
        return $this->hasOne(Referrer::class, ReferrerColumnConstant::USER_ID, 'id');
    }

    public function canAccessResource(int $id): void
    {
        $authUser = Auth::user();

        if (! $authUser) {
            throw new UnauthorizedException('User is not authenticated.');
        }

        if ($authUser->id !== $id && ! $authUser->can(PermissionConstants::PERMISSION_ACCESS_USER)) {
            throw new UnauthorizedException('User does not have permission to access this resource.');
        }
    }

    //    public function getNameAttribute(): string
    //    {
    //        return "{$this->first_name} {$this->last_name}";
    //    }

    protected function casts(): array
    {
        return [
            self::PLATFORMS => 'array',
            self::LAST_ACTIVE => 'datetime',
        ];
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => ucfirst($value)
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => ucfirst($value)
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => "{$this->first_name} {$this->last_name}"
        );
    }

    protected function platforms(): Attribute
    {
        return Attribute::make(
            set: function ($value) {
                return json_encode($value);
            }
        );
    }

    public function staff(): HasOne
    {
        return $this->hasOne(Staff::class);
    }
}

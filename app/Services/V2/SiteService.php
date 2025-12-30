<?php

namespace App\Services\V2;

use App\Constants\Constants;
use App\Constants\PermissionConstants;
use App\Exceptions\UnauthorizedException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Modules\Site\Http\Responses\UdoseSites\UdoseListResource;
use Modules\Site\Repositories\Udose\V2\UdoseInterface;

class SiteService
{
    public function __construct(protected UdoseInterface $udoseInterface) {}

    public function getList(Request $request): AnonymousResourceCollection|array
    {
        if ($request->get('device_type') === Constants::CONFIGURATION_UDOSE) {
            $this->userHasPermissionTo(PermissionConstants::PERMISSION_READ_UDOSE);

            return UdoseListResource::collection($this->udoseInterface->getList($request));
        }

        return [];
    }

    public function userHasPermissionTo($permission): void
    {
        if (Auth::user()->cant($permission)) {
            throw new UnauthorizedException;
        }
    }
}

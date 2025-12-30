<?php

namespace App\Swagger\Optiweigh;

use App\Swagger\Resources\ListResource;

/**
 *  @OA\Schema(
 *      title="CustomerOptiweighRecordListResource",
 *     description="CustomerOptiweigh Record List Resource model",
 *
 *     @OA\Xml(
 *     name="CustomerOptiweighRecordListResource"
 *    ),
 *  ),
 */
class CustomerOptiweighRecordListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Optiweigh\CustomerOptiweighRecordResource[]
     */
    public array $data = [];
}

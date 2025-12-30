<?php

/**
 * @OA\Schema (
 *      description="Udose Setting Model",
 *      title="Udose Setting model",
 *      schema="UdoseRecordSetting",
 *
 *      @OA\Xml(
 *          name="UdoseRecordSetting"
 *      ),
 *
 *      @OA\Property (property="key", type="string", description="Setting key", title="Setting Key"),
 *      @OA\Property (property="value", type="string", description="Setting Value", title="Setting Value"),
 * )
 * )
 */

/**
 * @OA\RequestBody(
 *     request="UpdateSetting",
 *     description="Update udose record setting",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/UdoseRecordSetting")
 * )
 */

/**
 * Update Udose Setting
 *
 * @OA\Put(
 *     path="/api/sites/{id}/update-device-settings",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a site",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/UpdateSetting"},
 *
 *     @OA\Response(
 *      response=200,
 *      description="Successfull"
 *     ),
 *      @OA\Response(
 *         response=401,
 *         description="Unauthorized"
 *     ),
 * )
 */

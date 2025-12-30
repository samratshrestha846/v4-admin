<?php

/**
 * @OA\Schema (
 *      description="NotificationSetting Model",
 *      title="NotificationSetting model",
 *      schema="NotificationSetting",
 *
 *      @OA\Xml(
 *          name="NotificationSetting"
 *      ),
 *
 *      @OA\Property (property="site_id", type="integer", description="Site ID", title="Site ID"),
 *      @OA\Property (property="settings", type="json", description="Settings", title="Settings"),
 *      @OA\Property (property="status", type="json", description="Status", title="Status"),
 *
 *
 * )
 * )
 */

/**
 * @OA\RequestBody(
 *     request="AddNotificationSetting",
 *     description="NotificationSetting object to be stored",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/NotificationSetting")
 * )
 */

/**
 * Create a NotificationSetting
 *
 * @OA\Post(
 *     path="/api/notification-settings",
 *     tags={"NotificationSetting"},
 *     security={{ "bearerAuth": {} }},
 *     requestBody={"$ref":"#components/requestBodies/AddNotificationSetting"},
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

/**
 * Show NotificationSetting detail
 *
 * @OA\Get (
 *     path="/api/notification-settings/{id}",
 *     tags={"NotificationSetting"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a NotificationSetting",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *
 *     @OA\Response(
 *      response=200,
 *      description="Successfull"
 *    ),
 *    @OA\Response(
 *      response=500,
 *      description="Server Error"
 *    ),
 * )
 */

/**
 * Update NotificationSetting
 *
 * @OA\Put(
 *     path="/api/notification-settings/{id}",
 *     tags={"NotificationSetting"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a NotificationSetting",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/AddNotificationSetting"},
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

/**
 * Delete NotificationSetting
 *
 * @OA\Delete(
 *     path="/api/notification-settings/{id}",
 *     tags={"NotificationSetting"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a NotificationSetting",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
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

/**
 * Show NotificationSetting List
 *
 * @OA\Get (
 *     path="/api/notification-settings",
 *     tags={"NotificationSetting"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="search",
 *      description="Search NotificationSetting by name",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="page",
 *      description="Page Number",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="integer",
 *          minimum=1
 *          ),
 *      ),
 *
 *     @OA\Response(
 *      response=200,
 *      description="Successfull"
 *    ),
 *    @OA\Response(
 *      response=500,
 *      description="Server Error"
 *    ),
 * )
 */

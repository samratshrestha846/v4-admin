<?php

use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Site Model",
 *      title="Site model",
 *      schema="Site",
 *
 *      @OA\Xml(
 *          name="Site"
 *      ),
 *
 *      @OA\Property (property="device_id", type="number", description="Device ID", title="Device ID"),
 *      @OA\Property (property="user_id", type="number", description="User ID", title="User ID"),
 *      @OA\Property (property="name", type="string", description="Site Name", title="Site Name"),
 *      @OA\Property (property="account_managers", @OA\Schema (
 *              type="array", @OA\Items(type="number")
 *          )
 *      ),
 *      @OA\Property (property="timezone", type="string", description="Timezone at which device is installed", title="Timezone"),
 *      @OA\Property (property="credit_until", type="string", description="Credit Until (Should be in valid date format)", title="Credit Until"),
 *      @OA\Property (property="status", type="number", description="Status", title="Status")
 * )
 * )
 */

/**
 * @OA\RequestBody(
 *     request="AddSite",
 *     description="Site object to be stored",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/Site")
 * )
 */

/**
 * Create a Site
 *
 * @OA\Post(
 *     path="/api/sites",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *     requestBody={"$ref":"#components/requestBodies/AddSite"},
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
 * Show Site detail
 *
 * @OA\Get (
 *     path="/api/sites/{id}",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Site",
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
 * Update Site
 *
 * @OA\Put(
 *     path="/api/sites/{id}",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Site",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/AddSite"},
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
 * Delete Site
 *
 * @OA\Delete(
 *     path="/api/sites/{id}",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Site",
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
 * Show Site List
 *
 * @OA\Get (
 *     path="/api/sites",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="search",
 *      description="Search Site by name",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="type",
 *      description="Query Type: dashboard, mobile_list. (returns different response as per query type)",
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

/**
 * Get twenty four hours records.
 *
 * @OA\Get (
 *     path="/api/sites/{id}/udose-record-twenty-four-hours",
 *     tags={"Site"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Site",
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

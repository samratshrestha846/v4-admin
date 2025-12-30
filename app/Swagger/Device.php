<?php

/**
 * @OA\RequestBody(
 *     request="AddDevice",
 *     description="Device object to be stored",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/Device")
 * )
 */

/**
 * @OA\Schema (
 *      description="Update Stock Type Model",
 *      title="StockType update model",
 *      schema="UpdateStockType",
 *      required={"stock_type_id"},
 *
 *      @OA\Xml(
 *          name="UpdateStockType"
 *      ),
 *
 *      @OA\Property (property="stock_type_id", type="number", description="Stock Type ID", title="Stock Type ID")
 * )
 */

/**
 * Create a Device
 *
 * @OA\Post(
 *     path="/api/devices",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *     requestBody={"$ref":"#components/requestBodies/AddDevice"},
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
 * Show Device detail
 *
 * @OA\Get (
 *     path="/api/devices/{id}",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Device",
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
 * Update Device
 *
 * @OA\Put(
 *     path="/api/devices/{id}",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Device",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/AddDevice"},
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
 * Delete Device
 *
 * @OA\Delete(
 *     path="/api/devices/{id}",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a Device",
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
 * Show Device List
 *
 * @OA\Get (
 *     path="/api/devices",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="search",
 *      description="Search Device by name",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *      @OA\Parameter (
 *      name="query_type",
 *      description="Fetch device list by query type: dropdown (for dropdown values in form)",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="action",
 *      description="Query type: dropdown (for dropdown values in form), Action: add,edit,filter",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="device_id",
 *      description="Query type : action, Attach the id on edit",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="integer",
 *          minimum=1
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
 * Update stock type of a Device
 *
 * @OA\Post(
 *     path="/api/devices/{id}/stock-types",
 *     tags={"Device"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\RequestBody(
 *      request="Update Stock Type",
 *      description="Stock Type Update API",
 *      required=true,
 *
 *       @OA\JsonContent(ref="#/components/schemas/UpdateStockType")
 *      ),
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

<?php

/**
 * @OA\Schema (
 *      description="StockType Model",
 *      title="StockType model",
 *      schema="StockType",
 *
 *      @OA\Xml(
 *          name="StockType"
 *      ),
 *
 *      @OA\Property (property="title", type="string", description="Title", title="Title"),
 *
 * )
 * )
 */

/**
 * @OA\RequestBody(
 *     request="AddStockType",
 *     description="StockType object to be stored",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/StockType")
 * )
 */

/**
 * Create a StockType
 *
 * @OA\Post(
 *     path="/api/stock-types",
 *     tags={"StockType"},
 *     security={{ "bearerAuth": {} }},
 *     requestBody={"$ref":"#components/requestBodies/AddStockType"},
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
 * Show StockType detail
 *
 * @OA\Get (
 *     path="/api/stock-types/{id}",
 *     tags={"StockType"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a StockType",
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
 * Update StockType
 *
 * @OA\Put(
 *     path="/api/stock-types/{id}",
 *     tags={"StockType"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a StockType",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/AddStockType"},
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
 * Delete StockType
 *
 * @OA\Delete(
 *     path="/api/stock-types/{id}",
 *     tags={"StockType"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a StockType",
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
 * Show StockType List
 *
 * @OA\Get (
 *     path="/api/stock-types",
 *     tags={"StockType"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="search",
 *      description="Search StockType by name",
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

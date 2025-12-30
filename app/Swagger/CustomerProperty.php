<?php

/**
 * @OA\Schema (
 *      description="CustomerProperty Model",
 *      title="CustomerProperty model",
 *      schema="CustomerProperty",
 *
 *      @OA\Xml(
 *          name="CustomerProperty"
 *      ),
 *
 *      @OA\Property (property="title", type="string", description="Title", title="Title"),
 *
 * )
 * )
 */

/**
 * @OA\RequestBody(
 *     request="AddCustomerProperty",
 *     description="CustomerProperty object to be stored",
 *     required=true,
 *
 *     @OA\JsonContent(ref="#/components/schemas/CustomerProperty")
 * )
 */

/**
 * Create a CustomerProperty
 *
 * @OA\Post(
 *     path="/api/customerProperties",
 *     tags={"CustomerProperty"},
 *     security={{ "bearerAuth": {} }},
 *     requestBody={"$ref":"#components/requestBodies/AddCustomerProperty"},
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
 * Show CustomerProperty detail
 *
 * @OA\Get (
 *     path="/api/customerProperties/{id}",
 *     tags={"CustomerProperty"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a CustomerProperty",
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
 * Update CustomerProperty
 *
 * @OA\Put(
 *     path="/api/customerProperties/{id}",
 *     tags={"CustomerProperty"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a CustomerProperty",
 *     required=true,
 *
 *      @OA\Schema(
 *          type="integer"
 *      ),
 *     ),
 *     requestBody={"$ref":"#components/requestBodies/AddCustomerProperty"},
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
 * Delete CustomerProperty
 *
 * @OA\Delete(
 *     path="/api/customerProperties/{id}",
 *     tags={"CustomerProperty"},
 *     security={{ "bearerAuth": {} }},
 *
 *     @OA\Parameter (
 *     name="id",
 *     in="path",
 *     description="ID of a CustomerProperty",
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
 * Show CustomerProperty List
 *
 * @OA\Get (
 *     path="/api/customerProperties",
 *     tags={"CustomerProperty"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="search",
 *      description="Search CustomerProperty by name",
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

<?php

/**
 * Show Log List
 *
 * @OA\Get (
 *     path="/api/logs",
 *     tags={"Log"},
 *     security={{ "bearerAuth": {} }},
 *
 *      @OA\Parameter (
 *      name="model_type",
 *      description="Model Type",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="model_id",
 *      description="Model ID",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="integer",
 *          minimum=1
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="type",
 *      description="Type",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="user_id",
 *      description="User ID",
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

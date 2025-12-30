<?php

/**
 * Show feed analysis
 *
 * @OA\Get (
 *     path="/api/sites/{id}/feed-analysis",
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
 *      @OA\Parameter (
 *      name="type",
 *      description="Type of calculation: per_head | per_litre",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string"
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="dose_rate",
 *      description="Dose Rate",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string",
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="trigger_point",
 *      description="Trigger Point",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string",
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="supplement_id",
 *      description="Supplement ID",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="number",
 *          minimum=1
 *          ),
 *      ),
 *
 *     @OA\Parameter (
 *      name="supplement_concentration",
 *      description="Supplement Concentration",
 *      in="query",
 *
 *      @OA\Schema(
 *          type="string",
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

<?php

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="DIT AgTech REST API",
 *      description="RESTful API for web and mobile",
 *
 *      @OA\Contact(
 *          email="prasan@ditech.net.au"
 *      )
 * )
 *
 * @OA\Server(
 *       url="localhost:80/",
 *       description='DitAg Tech General Apis'
 * )
 * @OA\Server(
 *       url="localhost:80/",
 *       description='DitAg Tech General Apis'
 * )
 *
 * @OA\SecurityScheme(
 *   securityScheme="bearerAuth",
 *   type="apiKey",
 *   in="header",
 *   name="Authorization"
 * )
 **/

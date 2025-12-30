<?php

/**
 * @OA\Schema (
 *      description="Login Model",
 *      title="Login model",
 *      schema="Login",
 *      required={"username", "password"},
 *
 *      @OA\Xml(
 *          name="Login"
 *      ),
 *
 *      @OA\Property (property="username", type="string", description="Email", title="Email"),
 *      @OA\Property (property="password", type="string", description="Password", title="Password" )
 * )
 */

/**
 * @OA\Post(
 *     path="/api/login",
 *     tags={"Authentication"},
 *
 *     @OA\RequestBody(
 *      request="Login",
 *      description="Login API",
 *      required=true,
 *
 *       @OA\JsonContent(ref="#/components/schemas/Login")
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

/**
 * @OA\Post(
 *     path="/api/logout",
 *     tags={"Authentication"},
 *     security={{ "bearerAuth": {} }},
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
 * @OA\Schema (
 *      description="Forget Password",
 *      title="Forget password model",
 *      schema="ForgetPassword",
 *      required={"email"},
 *
 *      @OA\Xml(
 *          name="ForgetPassword"
 *      ),
 *
 *      @OA\Property (property="email", type="string", description="Email", title="Email" ),
 * )
 */

/**
 * @OA\Post(
 *     path="/api/password/forget",
 *     tags={"Authentication"},
 *
 *     @OA\RequestBody(
 *      request="ForgetPassword",
 *      description="Forget Password",
 *      required=true,
 *
 *       @OA\JsonContent(ref="#/components/schemas/ForgetPassword")
 *      ),
 *
 *     @OA\Response(
 *      response=200,
 *      description="Successfull"
 *     ),
 *      @OA\Response(
 *         response=404,
 *         description="Not Found"
 *     ),
 * )
 */

/**
 * @OA\Schema (
 *      description="Reset Password",
 *      title="Reset password model",
 *      schema="ResetPassword",
 *      required={"password"},
 *
 *      @OA\Xml(
 *          name="ResetPassword"
 *      ),
 *
 *      @OA\Property (property="password", type="string", description="Password", title="Password" ),
 *      @OA\Property (property="email", type="string", description="Email", title="Email" ),
 *      @OA\Property (property="token", type="string", description="Token", title="Token" )
 * )
 */

/**
 * @OA\Post(
 *     path="/api/password/reset",
 *     tags={"Authentication"},
 *
 *     @OA\RequestBody(
 *      request="ResetPassword",
 *      description="Reset Password API",
 *      required=true,
 *
 *       @OA\JsonContent(ref="#/components/schemas/ResetPassword")
 *      ),
 *
 *     @OA\Response(
 *      response=200,
 *      description="Successfull"
 *     ),
 *      @OA\Response(
 *         response=404,
 *         description="Not Found"
 *     ),
 * )
 */

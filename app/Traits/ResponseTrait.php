<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

trait ResponseTrait
{
    protected $api = true;

    public function responseOk(
        $body,
        string $codeText = 'ok',
        string $messageCode = 'ok',
        array $headers = []
    ): JsonResponse {
        return $this->nicoResponse($body, SymfonyResponse::HTTP_OK, $codeText, $messageCode, $headers);
    }

    public function nicoResponse(
        $body,
        int $status = SymfonyResponse::HTTP_OK,
        string $codeText = 'OK',
        string $messageCode = 'ok',
        array $headers = []
    ): JsonResponse {
        $status = $this->validateStatusCode($status);
        $respData = [
            'body' => $body,
            'status' => [
                'message' => trans('appconstant.'.$messageCode),
                'code' => $messageCode,
                'code_text' => $codeText,
            ],
        ];
        if (app('debugbar')->isEnabled() && request()->header('Debug') === true) {
            $respData['_debugbar'] = app('debugbar')->getData();
        }

        return response()->json($respData, $status)->withHeaders($headers);
    }

    public function validateStatusCode(int $code = 0): int
    {
        $status_code = [
            100, 101, 102, 200, 201, 202, 203, 204, 205, 206, 207, 208, 226,
            300, 301, 302, 303, 304, 305, 306, 307, 308, 400, 401, 402, 403, 404, 405, 406, 407, 408, 409, 410, 411, 412, 413, 414, 415, 416, 417, 418, 421, 422, 423,
            424, 425, 426, 428, 429, 431, 451, 500, 501, 502, 503, 504, 505, 506, 507, 508, 510, 511,
        ];
        if (in_array($code, $status_code, true)) {
            return $code;
        } else {
            return 500;
        }
    }

    public function responseServerError(
        string $codeText = 'internal server error occurred',
        string $code = 'internal_server_error',
        array $headers = []
    ): JsonResponse {
        return $this->responseError(null, SymfonyResponse::HTTP_INTERNAL_SERVER_ERROR, $codeText, $code, $headers);
    }

    public function responseError(
        $body,
        int $status = SymfonyResponse::HTTP_INTERNAL_SERVER_ERROR,
        string $codeText = 'server error',
        string $messageCode = 'server_error',
        array $headers = []
    ): JsonResponse {
        return $this->nicoResponse($body, $status, $codeText, $messageCode, $headers);
    }

    /**
     * @return mixed
     */
    public function responseUnAuthorize(
        string $codeText = 'unauthorized',
        string $code = 'unauthorized',
        array $headers = []
    ) {
        return $this->responseError(null, SymfonyResponse::HTTP_UNAUTHORIZED, $codeText, $code, $headers);
    }

    public function responseForbidden(
        string $codeText = 'forbidden',
        string $code = 'forbidden',
        array $headers = []
    ): JsonResponse {
        return $this->responseError(null, SymfonyResponse::HTTP_FORBIDDEN, $codeText, $code, $headers);
    }

    public function responseNotFound(
        string $codeText = 'not found',
        string $code = 'not_found',
        array $headers = []
    ): JsonResponse {
        return $this->responseError(null, SymfonyResponse::HTTP_NOT_FOUND, $codeText, $code, $headers);
    }

    public function responseBadRequest(
        string $codeText = 'bad request',
        string $code = 'bad_request',
        array $headers = []
    ): JsonResponse {
        return $this->responseError(null, SymfonyResponse::HTTP_BAD_REQUEST, $codeText, $code, $headers);
    }

    public function responsePreConditionFailed(
        ?string $body = null,
        string $codeText = 'precondition failed',
        string $code = 'precondition_failed',
        array $headers = []
    ): JsonResponse {
        return $this->responseError($body, SymfonyResponse::HTTP_PRECONDITION_FAILED, $codeText, $code, $headers);
    }

    /**
     * @param  null  $body
     */
    public function responseConflict(
        $body = null,
        string $codeText = 'conflict',
        string $code = 'conflict',
        array $headers = []
    ): JsonResponse {
        return $this->responseError($body, SymfonyResponse::HTTP_CONFLICT, $codeText, $code, $headers);
    }

    /**
     * @param  null  $body
     */
    public function responseExpectationFailed(
        $body = null,
        string $codeText = 'expectation failed',
        string $code = 'expectation_failed',
        array $headers = []
    ): JsonResponse {
        return $this->responseError($body, SymfonyResponse::HTTP_EXPECTATION_FAILED, $codeText, $code, $headers);
    }

    /**
     * @param  null  $body
     */
    public function responseValidationError(
        $body = null,
        string $codeText = 'form validation failed',
        string $code = 'form_validation_error',
        array $headers = []
    ): JsonResponse {
        return $this->responseError($body, SymfonyResponse::HTTP_EXPECTATION_FAILED, $codeText, $code, $headers);
    }

    public function responseTooManyAttempts(
        string $codeText = 'too many request',
        string $code = 'too_many_request',
        array $headers = []
    ): JsonResponse {
        return $this->responseError(null, SymfonyResponse::HTTP_TOO_MANY_REQUESTS, $codeText, $code, $headers);
    }
}

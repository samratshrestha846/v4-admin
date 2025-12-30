<?php

namespace App\Exceptions;

use App\Concerns\Response\ResponseHelper;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ResponseHelper;

    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [

    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {});
    }

    public function render($request, Throwable $e): Response|JsonResponse|SymfonyResponse
    {
        if ($request->wantsJson() || $this->isApiRequest($request)) {
            if ($e instanceof NotFoundException) {
                return $this->responseNotFound(message: $e->getMessage());
            } elseif ($e instanceof BadCredentialException) {
                return $this->responseUnAuthorize(message: $e->getMessage());
            } elseif ($e instanceof BaseException) {
                return $this->responseError(code: $e->getCode(), message: $e->getMessage(),
                    codeContext: $e->getResponseCode());
            } elseif ($e instanceof ValidationException) {
                return $this->responseValidationError(errors: $e->errors());
            } elseif ($e instanceof NotFoundHttpException) {
                return $this->responseError(code: $e->getStatusCode(), message: 'Route is not defined',
                    codeContext: 'route_not_defined');
            } elseif ($e instanceof ModelNotFoundException) {
                return $this->responseNotFound(message: 'The requested '.class_basename($e->getModel()).' resource was not found.', codeText: 'model_not_found');
            } elseif ($e instanceof AuthenticationException) {
                return $this->responseUnAuthorize(message: $e->getMessage());
            } elseif ($e instanceof \Spatie\Permission\Exceptions\UnauthorizedException) {
                return $this->responseForbidden(message: $e->getMessage());
            } else {
                return $this->responseError(message: $e->getMessage());
            }
        }

        return parent::render($request, $e);
    }

    protected function isApiRequest($request): bool
    {
        return $request->segment(1) === 'api';
    }
}

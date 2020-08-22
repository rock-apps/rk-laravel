<?php

namespace Rockapps\RkLaravel\Exceptions;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\JWTAuth;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that should not be reported.
     *
     * @var array
     */
    protected $dontReport = [
        \Illuminate\Auth\AuthenticationException::class,
        \Illuminate\Auth\Access\AuthorizationException::class,
//        \Symfony\Component\HttpKernel\Exception\HttpException::class,
//        \Illuminate\Http\Exceptions\HttpResponseException::class,
//        \Illuminate\Database\Eloquent\ModelNotFoundException::class,
        \Illuminate\Session\TokenMismatchException::class,
//        \Illuminate\Validation\ValidationException::class,
//        \Dingo\Api\Exception\StoreResourceFailedException::class
    ];

    /**
     * Sobrescreve a propriedade pai para apagar as anteriores.
     *
     * A list of the internal exception types that should not be reported.
     *
     * @var array
     */
    protected $internalDontReport = []; // Dont change. Update only $dontReport

    /**
     * Report or log an exception.
     *
     * This is a great spot to send exceptions to Sentry, Bugsnag, etc.
     *
     * @param  \Exception $exception
     * @return void
     * @throws Exception
     */
    public function report(Exception $exception)
    {
        if (app()->bound('sentry') && $this->shouldReport($exception)) {
            app('sentry')->captureException($exception);
        }

        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Exception $exception
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Exception $exception)
    {
        //add this to the render function
//        var_dump($exception->getMessage());
//        if ($exception instanceof ModelNotFoundException) {
//            return $this->renderError('Objeto não encontrado.', 404);
//        }
//        if ($exception instanceof AuthenticationException) {
//            return $this->renderError('Não Autenticado.', 401);
//        }
//        if ($exception instanceof TokenExpiredException) {
//            return $this->renderError('Token Expirado.', 403);
//        }
//        if ($exception instanceof TokenInvalidException) {
//            return $this->renderError('Token Inválido.', 403);
//        }
//        if ($exception instanceof JWTException) {
//            return $this->renderError('Token Ausente.', 403);
//        }
        if ($exception instanceof \Carbon\Exceptions\InvalidFormatException) {
            return $this->renderError('Formato de data inválido.', 422);
        }

        return parent::render($request, $exception);
    }

    /**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Illuminate\Auth\AuthenticationException $exception
     * @return \Illuminate\Http\Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest('login');
    }

    public function renderError($message = 'Error', $status_code = 400)
    {
        return response()->json([
            'error' => [
                'message' => $message
            ]
        ], $status_code);
    }
}

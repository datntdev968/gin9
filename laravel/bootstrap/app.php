<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Xử lý AuthenticationException
        $exceptions->render(fn(AuthenticationException $e, Request $request) => response()->json([
            'message' => 'Unauthenticated.',
        ], 401));

        $exceptions->render(function (Throwable $e, Request $request) {
            if ($e instanceof NotFoundHttpException) {
                return response()->json([
                    'message' => 'Không tìm thấy tài nguyên!',
                ], 404);
            }
        });

        $exceptions->render(function (ValidationException $e, Request $request) {
            $errors = $e->errors();
            $firstError = reset($errors);

            return errorResponse($firstError[0], $errors, code: Response::HTTP_UNPROCESSABLE_ENTITY);
        });

        $exceptions->report(function (Throwable $exception) {
            Log::error('>>Exception occurred<<', [
                'message' => $exception->getMessage(),
                'file'    => $exception->getFile(),
                'line'    => $exception->getLine(),
            ]);
        });
    })->create();

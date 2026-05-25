<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ApiExceptionHandler
{
    public static function register(Exceptions $exceptions): void
    {
        $exceptions->render(function (ValidationException $e, Request $request) {
            return self::json($request, 'Validation Failed', 422, $e->errors());
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return self::json($request, 'Unauthorized', 401);
        });

        $exceptions->render(function (AuthorizationException|AccessDeniedHttpException $e, Request $request) {
            return self::json($request, 'Forbidden', 403);
        });

        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return self::json($request, 'Not Found', 404);
        });

        $exceptions->render(function (TokenExpiredException $e, Request $request) {
            return self::json($request, 'Token has expired', 401);
        });

        $exceptions->render(function (TokenInvalidException $e, Request $request) {
            return self::json($request, 'Token is invalid', 401);
        });

        $exceptions->render(function (JWTException $e, Request $request) {
            return self::json($request, 'Token not provided', 401);
        });
    }

    private static function json(Request $request, string $message, int $status, ?array $errors = null)
    {
        if (! $request->is('api/*')) {
            return null;
        }

        $body = ['success' => false, 'message' => $message];

        if ($errors !== null) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $status);
    }
}

<?php

use App\Support\AppErrorLogger;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'report.role' => \App\Http\Middleware\CheckReportRole::class,
            'it.access' => \App\Http\Middleware\CheckItAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->reportable(function (Throwable $e) {
            $status = AppErrorLogger::resolveStatusFromThrowable($e);
            $event = $status >= 500 ? 'server_error' : 'reported_exception';
            AppErrorLogger::log(
                $event,
                $status,
                $e->getMessage() !== '' ? $e->getMessage() : $e::class,
                null,
                [],
                $e
            );
        });

        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $status = $response->getStatusCode();
            $loggedStatus = match (true) {
                $e instanceof AuthenticationException => 401,
                $e instanceof ValidationException => 422,
                default => $status,
            };

            if (AppErrorLogger::shouldLogExceptionResponse($loggedStatus, $request, $e)) {
                $event = match (true) {
                    $e instanceof AuthenticationException => ($status === 302 ? 'unauthenticated_redirect' : 'unauthenticated'),
                    $e instanceof ValidationException => 'validation_failed',
                    $loggedStatus === 419 => 'csrf_session_expired',
                    $loggedStatus === 403 => 'forbidden',
                    $loggedStatus === 404 => 'not_found',
                    default => $loggedStatus >= 500 ? 'server_error' : 'http_error',
                };

                $extra = [];
                if ($e instanceof ValidationException) {
                    $extra['failed_fields'] = array_keys($e->errors());
                }

                AppErrorLogger::log(
                    $event,
                    $loggedStatus,
                    $e->getMessage() !== '' ? $e->getMessage() : "HTTP {$loggedStatus}",
                    $request,
                    $extra,
                    $e
                );
            }

            return $response;
        });
    })->create();

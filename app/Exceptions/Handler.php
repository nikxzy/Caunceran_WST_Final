<?php

namespace App\Exceptions;

use App\Traits\ApiResponses;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponses;

    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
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
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        if ($request->is('api/*')) {
            if ($e instanceof ModelNotFoundException) {
                return $this->error([
                    [
                        'status' => 404,
                        'message' => 'The requested resource was not found.',
                        'source' => $e->getModel(),
                    ],
                ]);
            }

            if ($e instanceof NotFoundHttpException) {
                return $this->error([
                    [
                        'status' => 404,
                        'message' => 'The requested URL was not found.',
                        'source' => 'Route',
                    ],
                ]);
            }

            if ($e instanceof AuthenticationException) {
                return $this->error([
                    [
                        'status' => 401,
                        'message' => 'Unauthenticated',
                        'source' => '',
                    ],
                ]);
            }

            if ($e instanceof ValidationException) {
                $errors = [];

                foreach ($e->errors() as $field => $messages) {
                    foreach ($messages as $message) {
                        $errors[] = [
                            'status' => 422,
                            'message' => $message,
                            'source' => $field,
                        ];
                    }
                }

                return $this->error($errors);
            }
        }

        return parent::render($request, $e);
    }
}
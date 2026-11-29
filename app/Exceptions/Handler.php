<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Sentry\Laravel\Integration;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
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
        'otp',
        'current_password',
        'password',
        'password_confirmation',
        'client_secret',
        'api_key',
        'api_secret',
        'youtube_stream_key',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if (class_exists(Integration::class)) {
                Integration::captureUnhandledException($e);
            }
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param Request $request
     * @param Throwable $e
     *
     * @return Response
     */
    public function render($request, Throwable $e)
    {
        if ($e instanceof PostTooLargeException) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => 'Tệp tải lên vượt quá dung lượng tối đa cho phép của máy chủ.',
                ], 413);
            }

            return back()
                ->withInput()
                ->withErrors(['Tổng dung lượng tệp vượt giới hạn ' . ini_get('post_max_size') . ' của máy chủ. Dữ liệu chưa được lưu.']);
        }

        if ($e instanceof ModelNotFoundException) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Not Found'], 404);
            }

            return response()->view('errors.missing', [], 404);
        }

        return parent::render($request, $e);
    }

    /**
     * Convert an authentication exception into an unauthenticated response.
     *
     * @param Request $request
     * @param AuthenticationException $exception
     *
     * @return Response
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        if (!Route::has('login')) {
            abort(404);
        }

        return redirect()->guest(route('login'));
    }
}

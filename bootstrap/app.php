<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',

    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 401 غير مسجل دخول
        $exceptions->render(function (AuthenticationException $e, $request){
        if($request->is('api/*')){
        return response()->json([
                'status' => false,
                'message' => 'Unauthenticated, please login first.',
            ],401);
        }
        });

        // 404 مورد غير موجود
        $exceptions->render(function (ModelNotFoundException $e, $request){
        if ($request->is('api/*')) {
        return response()->json([
                'status' =>false,
                'message'=>'Resource not found',
            ],404);
        }
        });

        // 403 غير مصرح
        $exceptions->render(function (AuthorizationException $e,$request){
        if ($request->is('api/*')) {
        return response()->json([
                'status' =>false,
                'message'=>'Forbidden. You do not have permission.',
            ],403);
        }
        });

        // 429 rate limit
        $exceptions->render(function(ThrottleRequestsException $e,$request){
        if ($request->is('api/*')) {
        return response()->json([
                'status'=>false,
                'message' => 'Too many requests, please slow down.',
            ],429);
        }
        });
    })->create();

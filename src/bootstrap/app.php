<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // EC2 の Nginx（HTTPS を受ける側）から転送されたリクエストを信頼する
        // これがないと CSS・JS やフォームの URL が http:// になり、本番の画面が崩れる
        // '*' でよい理由：コンテナは 127.0.0.1:8001 でしか待ち受けず、必ず EC2 の Nginx を通るため
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

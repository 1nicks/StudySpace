<?php

use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trocar a senha encerra as outras sessões da conta.
        $middleware->authenticateSessions();
        $middleware->redirectUsersTo('/painel');
        $middleware->alias(['active' => EnsureUserIsActive::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Item sem acesso e item que não existe respondem com o mesmo texto.
        $exceptions->render(fn (HttpExceptionInterface $exception, Request $request) => $exception->getStatusCode() === 404 && $request->expectsJson()
            ? response()->json(['message' => 'Página não encontrada.'], 404)
            : null);
    })->create();

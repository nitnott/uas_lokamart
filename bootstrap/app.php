<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Throwable $e, $request) {
            if (! $request->is('api/*')) return null;
            $status = match (true) {
                $e instanceof \Illuminate\Validation\ValidationException => 422,
                $e instanceof \Illuminate\Auth\AuthenticationException => 401,
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface => $e->getStatusCode(),
                default => 500,
            };
            $pesan = [401 => 'Token tidak valid atau belum login.', 403 => 'Akses ditolak.', 404 => 'Data tidak ditemukan.', 422 => 'Validasi gagal.', 429 => 'Terlalu banyak permintaan.'][$status] ?? 'Terjadi kesalahan.';
            return response()->json(['success' => false, 'message' => $pesan, 'data' => $status === 422 && method_exists($e, 'errors') ? $e->errors() : null], $status);
        });
    })->create();

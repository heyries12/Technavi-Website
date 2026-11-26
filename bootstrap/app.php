<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response) {
            $request = request();

            if ($response->getStatusCode() !== 419 ||
                (! $request->is('login') &&
                 ! $request->is('signup') &&
                 ! $request->is('signup/*') &&
                 ! $request->is('forgot-password') &&
                 ! $request->is('reset-password'))) {
                return $response;
            }

            $route = match (true) {
                $request->is('login') => 'login',
                $request->is('forgot-password') => 'password.request',
                $request->is('signup/student/register') => 'signup.student.form',
                $request->is('signup/professional') => 'signup.step4',
                $request->is('signup/additional') => 'signup.step5',
                $request->is('signup/role') => 'signup.step2',
                default => 'signup.step1',
            };

            $request->session()->regenerateToken();

            if ($request->is('reset-password') && $request->filled('token')) {
                return redirect()->route('password.reset', [
                    'token' => $request->input('token'),
                    'email' => $request->input('email'),
                ])->with('auth_notice', 'Your secure session was refreshed. Please submit the form again.');
            }

            return redirect()->route($route)
                ->withInput($request->except([
                    '_token',
                    'password',
                    'password_confirmation',
                    'professional_password',
                    'certification_file',
                ]))
                ->with('auth_notice', 'Your secure session was refreshed. Please submit the form again.');
        });
    })->create();

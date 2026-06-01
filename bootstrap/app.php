<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Handle proxies for SSL/HTTPS detection on Hostinger
        $middleware->trustProxies(at: '*');

        // Redirect guests to the login page if they try to access admin routes
       $middleware->redirectGuestsTo('/login');
   $middleware->append(\App\Http\Middleware\SecurityHeaders::class); })
    ->withMiddleware(function (Middleware $middleware) {
        // Registering the alias for our Admin Middleware
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    
    ->withExceptions(function (Exceptions $exceptions) {
    // We use the full namespace for Request to avoid any TypeMismatch errors
    $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
        return redirect()->route('login')
            ->with('error', 'Your session has expired for security reasons. Please log in again.');
    });

    // Handle 404 errors for the admin panel to keep it professional
    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
        if ($request->is('admin/*')) {
            // If you have a custom error view, use it here. Otherwise, it redirects or shows default.
            return response()->view('errors.404', [], 404);
        }
    }); 
        
    })->create();

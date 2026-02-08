<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access admin area.');
        }

        // Check if user has admin role (role = 1)
        if (auth()->user()->role !== 1) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }

        return $next($request);
    }
}

/*
 * IMPORTANT: Register this middleware in bootstrap/app.php
 * 
 * In Laravel 11, add this inside the bootstrap/app.php file:
 * 
 * ->withMiddleware(function (Middleware $middleware) {
 *     $middleware->alias([
 *         'admin' => \App\Http\Middleware\AdminMiddleware::class,
 *     ]);
 * })
 * 
 * For Laravel 10 and below, register in app/Http/Kernel.php:
 * protected $middlewareAliases = [
 *     'admin' => \App\Http\Middleware\AdminMiddleware::class,
 * ];
 */

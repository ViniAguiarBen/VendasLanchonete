<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SimpleAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar se a sessão tem a autenticação
        if (session('simple_auth_verified')) {
            return $next($request);
        }

        // Se não estiver autenticado, redirecionar para a tela de login
        return redirect()->route('simple.auth');
    }
}

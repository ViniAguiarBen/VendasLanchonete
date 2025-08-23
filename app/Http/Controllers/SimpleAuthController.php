<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimpleAuthController extends Controller
{
    /**
     * Mostra o formulário de autenticação
     */
    public function showLoginForm()
    {
        // Se já estiver autenticado, redirecionar para o dashboard
        if (session('simple_auth_verified')) {
            return redirect()->route('dashboard');
        }

        return view('auth.simple-login');
    }

    /**
     * Processa o login
     */
    public function login(Request $request)
    {
        $request->validate([
            'password' => 'required|string'
        ]);

        // Verificar se a senha está correta
        if ($request->password === '1980') {
            // Criar sessão de autenticação
            session(['simple_auth_verified' => true]);

            // Redirecionar para a página que o usuário tentou acessar ou dashboard
            $intended = session('url.intended', route('dashboard'));
            session()->forget('url.intended');

            return redirect($intended)->with('success', 'Autenticação realizada com sucesso!');
        }

        // Senha incorreta
        return back()->withErrors([
            'password' => 'Senha incorreta. Tente novamente.'
        ])->withInput();
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->forget('simple_auth_verified');
        return redirect()->route('simple.auth')->with('success', 'Logout realizado com sucesso!');
    }
}

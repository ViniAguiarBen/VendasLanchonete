<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autenticação - Sistema de Vendas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <!-- Logo/Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full shadow-lg mb-4">
                <i class="fas fa-laptop text-4xl text-gray-900"></i>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2">Sistema de Vendas</h1>
            <p class="text-gray-300">Lanchonete</p>
        </div>

        <!-- Card de Autenticação -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="bg-gray-900 px-6 py-4">
                <h2 class="text-white font-semibold text-lg text-center">
                    <i class="fas fa-lock mr-2"></i>
                    Autenticação do Sistema
                </h2>
            </div>

            <div class="p-8">
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
                        <div class="flex">
                            <i class="fas fa-check-circle text-green-500 mt-0.5 mr-3"></i>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <form action="{{ route('simple.auth.login') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="text-center mb-6">
                        <p class="text-gray-600 text-lg">
                            <i class="fas fa-question-circle mr-2 text-blue-500"></i>
                            Qual a senha do computador?
                        </p>
                    </div>

                    <!-- Campo de Senha -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-key mr-2 text-gray-500"></i>
                            Senha
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all duration-200 @error('password') border-red-500 @enderror"
                                placeholder="Digite a senha" required autofocus>
                            <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 transition-colors">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Botão de Login -->
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center px-6 py-3 bg-gray-900 text-white font-medium rounded-xl shadow-lg hover:bg-gray-800 transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Acessar Sistema
                    </button>
                </form>

                <!-- Dicas -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="text-center">
                        <p class="text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-2 text-blue-400"></i>
                            Digite a senha deste computador
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} Sistema de Vendas - Lanchonete
            </p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });

            // Focar no campo de senha automaticamente
            passwordInput.focus();
        });
    </script>
</body>

</html>

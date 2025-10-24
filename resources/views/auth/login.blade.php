@extends('layouts.app')

@section('content')
    <section class="max-w-md mx-auto">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-6 bg-blue-50 border-b">
                <h1 class="text-2xl font-bold text-gray-800 mb-1">Masuk</h1>
                <p class="text-sm text-gray-600">Selamat datang kembali! Silakan masuk untuk melanjutkan.</p>
            </div>
            <div class="px-6 py-6">
                <form class="space-y-4" action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    <div>
                        <label for="login" class="block text-sm font-medium text-gray-700 mb-1">Email atau Nama</label>
                        <input
                            type="text"
                            name="login"
                            id="login"
                            value="{{ request()->get('email') ?? old('login') }}"
                            required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Masukkan email atau nama..."
                        >
                        @error('login')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                        <div class="relative">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                placeholder="Masukkan kata sandi..."
                            >
                            <button 
                                type="button" 
                                onclick="togglePassword()" 
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        Ingat saya
                    </label>

                    <button type="button" onclick="showConfirmModal()" class="w-full px-4 py-2.5 text-white bg-blue-600 hover:bg-blue-700 rounded-lg font-medium transition">
                        Masuk
                    </button>
                </form>

                <div class="mt-4 pt-4 border-t text-center">
                    <p class="text-sm text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" onclick="if(event.target === this) closeConfirmModal()">
        <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 animate-fadeIn">
            <div class="p-6 text-center">
                <div id="userAvatar" class="w-24 h-24 mx-auto mb-4 rounded-full bg-blue-100 flex items-center justify-center overflow-hidden border-4 border-blue-200">
                    <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Konfirmasi Login</h3>
                <p class="text-sm text-gray-600 mb-1">Apakah ini akun Anda?</p>
                <p id="userName" class="text-lg font-semibold text-gray-800 mb-1">-</p>
                <p id="userEmail" class="text-sm text-gray-500 mb-6">-</p>
                
                <div class="flex gap-3">
                    <button type="button" onclick="closeConfirmModal()" class="flex-1 px-4 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition">
                        Bukan
                    </button>
                    <button type="button" onclick="confirmLogin()" class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition">
                        Ya, Benar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        async function showConfirmModal() {
            const login = document.getElementById('login').value;
            const password = document.getElementById('password').value;

            if (!login || !password) {
                alert('Mohon isi email/username dan password!');
                return;
            }

            // Fetch user data
            try {
                const response = await fetch('/api/check-user', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ login })
                });

                const data = await response.json();

                if (data.user) {
                    document.getElementById('userName').textContent = data.user.name;
                    document.getElementById('userEmail').textContent = data.user.email;
                    
                    if (data.user.avatar) {
                        document.getElementById('userAvatar').innerHTML = 
                            `<img src="/storage/${data.user.avatar}" class="w-full h-full object-cover" alt="${data.user.name}">`;
                    } else {
                        const initial = data.user.name.charAt(0).toUpperCase();
                        document.getElementById('userAvatar').innerHTML = 
                            `<span class="text-4xl font-bold text-blue-600">${initial}</span>`;
                    }
                    
                    document.getElementById('confirmModal').classList.remove('hidden');
                    document.getElementById('confirmModal').classList.add('flex');
                } else {
                    alert('User tidak ditemukan!');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
            document.getElementById('confirmModal').classList.remove('flex');
        }

        function confirmLogin() {
            document.getElementById('loginForm').submit();
        }
    </script>
@endsection

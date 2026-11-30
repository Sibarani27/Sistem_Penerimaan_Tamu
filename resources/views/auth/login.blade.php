<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Buku Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @keyframes float { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-10px) } }
        @keyframes floatSlow { 0%,100% { transform: translateY(0) rotate(0) } 50% { transform: translateY(-6px) rotate(4deg) } }
        .float { animation: float 5s ease-in-out infinite; }
        .float-slow { animation: floatSlow 7s ease-in-out infinite; transform-origin: center; transform-box: fill-box; }
    </style>
</head>
<body class="min-h-screen bg-[#ecebe8] flex items-center justify-center p-4 sm:p-6">

<div class="w-full max-w-6xl bg-white rounded-3xl shadow-sm p-3 flex min-h-[640px]">

    {{-- ===== Panel kiri: ilustrasi ===== --}}
    <div class="hidden lg:flex relative w-[44%] bg-[#f1efeb] rounded-2xl flex-col overflow-hidden">
        {{-- Logo --}}
        <div class="absolute top-6 left-6 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                <svg viewBox="0 0 24 24" class="w-4 h-4 fill-white">
                    <path d="M12 21s-7-4.5-9.5-9C.8 8.6 3 5 6.5 5c2 0 3.5 1.2 4.5 2.6C12 6.2 13.5 5 15.5 5 19 5 21.2 8.6 19.5 12 17 16.5 12 21 12 21z"/>
                </svg>
            </div>
            <span class="font-semibold text-gray-800">Buku Tamu</span>
        </div>

        {{-- Ilustrasi --}}
        <div class="flex-1 flex items-center justify-center px-8">
            <svg viewBox="0 0 400 400" class="w-full max-w-md" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <path id="heart" d="M0 8 C-12 0 -10 -10 -4 -10 C-1 -10 0 -7 0 -6 C0 -7 1 -10 4 -10 C10 -10 12 0 0 8 Z"/>
                </defs>

                {{-- bayangan --}}
                <ellipse cx="200" cy="356" rx="120" ry="12" fill="#1e293b" opacity=".08"/>

                {{-- konfeti --}}
                <g class="float-slow">
                    <rect x="52" y="120" width="14" height="6" rx="3" fill="#2563eb" transform="rotate(-25 59 123)"/>
                    <rect x="330" y="96" width="14" height="6" rx="3" fill="#f43f5e" transform="rotate(30 337 99)"/>
                    <rect x="340" y="250" width="12" height="5" rx="2.5" fill="#f59e0b" transform="rotate(-40 346 252)"/>
                    <circle cx="70" cy="260" r="5" fill="#f59e0b"/>
                    <circle cx="315" cy="170" r="4" fill="#2563eb"/>
                    <circle cx="95" cy="70" r="3.5" fill="#f43f5e"/>
                    <path d="M300 50 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z" fill="#f59e0b"/>
                    <path d="M60 190 l2.5 6 6 2.5 -6 2.5 -2.5 6 -2.5 -6 -6 -2.5 6 -2.5z" fill="#2563eb"/>
                </g>

                {{-- hati melayang --}}
                <g class="float-slow" style="animation-delay:-2s">
                    <use href="#heart" transform="translate(110 150) scale(1.3)" fill="#fda4af"/>
                    <use href="#heart" transform="translate(300 215) scale(1.6)" fill="#f43f5e"/>
                    <use href="#heart" transform="translate(275 120) scale(.9)" fill="#93c5fd"/>
                </g>

                <g class="float">
                    {{-- sepasang cincin --}}
                    <g>
                        <circle cx="182" cy="92" r="28" fill="none" stroke="#f59e0b" stroke-width="9"/>
                        <circle cx="220" cy="98" r="28" fill="none" stroke="#cbd5e1" stroke-width="9"/>
                        <circle cx="182" cy="92" r="28" fill="none" stroke="#1e293b" stroke-width="2" opacity=".15"/>
                        <polygon points="182,52 172,62 182,72 192,62" fill="#bfdbfe" stroke="#1e293b" stroke-width="2.5" stroke-linejoin="round"/>
                        <line x1="172" y1="62" x2="192" y2="62" stroke="#1e293b" stroke-width="2"/>
                    </g>

                    {{-- bagian belakang amplop --}}
                    <rect x="90" y="190" width="220" height="140" rx="14" fill="#dbe4f0" stroke="#1e293b" stroke-width="3"/>

                    {{-- kartu undangan --}}
                    <rect x="115" y="140" width="170" height="130" rx="10" fill="#fffbeb" stroke="#1e293b" stroke-width="3"/>
                    <use href="#heart" transform="translate(200 172) scale(1.1)" fill="#f43f5e"/>
                    <rect x="150" y="192" width="100" height="7" rx="3.5" fill="#1e293b" opacity=".75"/>
                    <rect x="165" y="208" width="70" height="5" rx="2.5" fill="#1e293b" opacity=".25"/>
                    <rect x="158" y="220" width="84" height="5" rx="2.5" fill="#1e293b" opacity=".25"/>

                    {{-- kantong depan amplop --}}
                    <path d="M90 214 L200 288 L310 214 L310 316 Q310 330 296 330 L104 330 Q90 330 90 316 Z"
                          fill="#ffffff" stroke="#1e293b" stroke-width="3" stroke-linejoin="round"/>
                    <path d="M90 330 L170 270 M310 330 L230 270" stroke="#1e293b" stroke-width="2" opacity=".15"/>

                    {{-- segel hati --}}
                    <circle cx="200" cy="288" r="20" fill="#2563eb" stroke="#1e293b" stroke-width="3"/>
                    <use href="#heart" transform="translate(200 289) scale(.9)" fill="#ffffff"/>
                </g>
            </svg>
        </div>

        <p class="text-center text-sm text-gray-500 pb-8 px-8">
            Catat setiap tamu, abadikan setiap momen bahagia.
        </p>
    </div>

    {{-- ===== Panel kanan: form ===== --}}
    <div class="flex-1 flex flex-col px-6 sm:px-12 py-6">
        <div class="flex justify-between lg:justify-end items-center text-xs text-gray-500">
            <span class="lg:hidden font-semibold text-gray-800 text-sm">💍 Buku Tamu</span>
            <span class="flex items-center gap-1.5">
                <svg viewBox="0 0 24 24" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                </svg>
                Khusus admin
            </span>
        </div>

        <div class="flex-1 flex items-center justify-center">
            <div class="w-full max-w-sm">
                <h1 class="text-5xl font-semibold tracking-tight text-gray-900 mb-3">Masuk</h1>
                <p class="text-sm text-gray-500 mb-8">Masuk dengan akun admin untuk mengelola acara dan tamu.</p>

                @if ($errors->any())
                    <div class="mb-5 rounded-lg bg-red-50 text-red-700 text-sm px-4 py-3">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-3">
                    @csrf

                    {{-- Email --}}
                    <div class="relative">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                        </svg>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="admin@email.com"
                               class="w-full bg-gray-100 rounded-lg pl-11 pr-4 py-3 text-sm font-medium text-gray-900 placeholder:text-gray-400 placeholder:font-normal outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 transition">
                    </div>

                    {{-- Password --}}
                    <div class="relative">
                        <svg viewBox="0 0 24 24" class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="7" width="18" height="12" rx="2"/><circle cx="8" cy="13" r="1" fill="currentColor"/><circle cx="12" cy="13" r="1" fill="currentColor"/><circle cx="16" cy="13" r="1" fill="currentColor"/>
                        </svg>
                        <input type="password" name="password" id="password" required placeholder="Password"
                               class="w-full bg-gray-100 rounded-lg pl-11 pr-12 py-3 text-sm font-medium text-gray-900 placeholder:text-gray-400 placeholder:font-normal outline-none focus:bg-white focus:ring-2 focus:ring-blue-500 transition">
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700" aria-label="Lihat password">
                            <svg id="eye" viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-gray-600 pt-1 pb-2 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-blue-600"> Ingat saya
                    </label>

                    <button class="w-full bg-blue-600 hover:bg-blue-700 active:scale-[.99] text-white text-sm font-medium rounded-full py-3 transition">
                        Masuk
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-xs text-gray-400">© {{ date('Y') }} Buku Tamu Pernikahan</p>
    </div>
</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>

</body>
</html>
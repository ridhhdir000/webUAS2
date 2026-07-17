<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>GoFud - Pesan Kuliner Lezat dalam Sekejap</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
        <!-- Styles -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
        </style>
    </head>
    <body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">
        
        <!-- Header -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-xs">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                <a href="#" class="flex items-center gap-2 font-black text-2xl text-emerald-600">
                    <span class="text-3xl">🍲</span>
                    <span>Go<span class="text-emerald-800">Fud</span></span>
                </a>
                
                <nav class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-bold text-sm shadow transition-all">
                                Masuk ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 text-slate-600 hover:text-emerald-600 font-bold text-sm transition-colors">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full font-bold text-sm shadow transition-all">
                                    Daftar Sekarang
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="flex-1 flex items-center justify-center py-16 px-6">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-6 text-center lg:text-left">
                    <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-bold uppercase tracking-wider">Layanan Kuliner No.1</span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-800 leading-tight">
                        Pesan Kuliner <span class="text-emerald-600">Favoritmu</span> dalam Sekejap!
                    </h1>
                    <p class="text-slate-600 text-lg leading-relaxed max-w-lg mx-auto lg:mx-0">
                        Nikmati berbagai menu lezat dari ribuan mitra restoran terpercaya langsung ke depan pintu rumah Anda dengan pengantaran secepat kilat.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-full shadow-lg text-center transition-all duration-300 transform hover:-translate-y-0.5">
                            Mulai Pesan Makanan
                        </a>
                        <a href="{{ route('login') }}" class="px-8 py-4 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold rounded-full text-center transition-all shadow-sm">
                            Masuk Mitra Restoran/Driver
                        </a>
                    </div>
                    
                    <!-- Stats Badges -->
                    <div class="grid grid-cols-3 gap-4 pt-8 border-t border-slate-100 max-w-md mx-auto lg:mx-0">
                        <div class="text-center lg:text-left">
                            <span class="block text-2xl font-extrabold text-slate-800">500+</span>
                            <span class="text-xs text-slate-500 font-semibold uppercase">Restoran</span>
                        </div>
                        <div class="text-center lg:text-left">
                            <span class="block text-2xl font-extrabold text-slate-800">10k+</span>
                            <span class="text-xs text-slate-500 font-semibold uppercase">Ulasan Positif</span>
                        </div>
                        <div class="text-center lg:text-left">
                            <span class="block text-2xl font-extrabold text-slate-800">15 Menit</span>
                            <span class="text-xs text-slate-500 font-semibold uppercase">Rata-rata Kirim</span>
                        </div>
                    </div>
                </div>
                
                <!-- Hero Image Illustration -->
                <div class="relative flex justify-center">
                    <div class="w-full max-w-md aspect-square bg-gradient-to-tr from-emerald-100 to-teal-500 rounded-3xl overflow-hidden shadow-2xl relative flex items-center justify-center text-white">
                        <div class="text-center space-y-4 p-8">
                            <span class="text-8xl">🍔</span>
                            <h3 class="text-2xl font-black">Nasi Padang, Burger, Kopi & Lainnya</h3>
                            <p class="text-xs text-emerald-50">Temukan ribuan hidangan lezat siap santap hari ini.</p>
                        </div>
                        <!-- Decorative floating elements -->
                        <div class="absolute top-8 left-8 bg-white/90 backdrop-blur-sm p-3 rounded-2xl shadow text-slate-800 text-xs font-bold flex items-center gap-2 animate-bounce">
                            <span>🚀</span> Cepat Sampai
                        </div>
                        <div class="absolute bottom-8 right-8 bg-white/90 backdrop-blur-sm p-3 rounded-2xl shadow text-emerald-800 text-xs font-bold flex items-center gap-2">
                            <span>⭐</span> Rating 4.9/5
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-100 py-8 text-center text-sm text-slate-500">
            <div class="max-w-7xl mx-auto px-6">
                <p>&copy; 2026 GoFud Inc. Seluruh hak cipta dilindungi undang-undang.</p>
            </div>
        </footer>
    </body>
</html>

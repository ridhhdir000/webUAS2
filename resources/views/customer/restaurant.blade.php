<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                {{ $restaurant->name }}
            </h2>
            <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-full text-sm font-semibold transition-all">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Restaurant Info Card -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100 flex flex-col md:flex-row gap-6 items-center mb-8">
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-2xl bg-emerald-100 overflow-hidden flex-shrink-0 shadow-inner">
                    @if($restaurant->image)
                        <img src="{{ asset('storage/' . $restaurant->image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-emerald-800 font-extrabold text-5xl">
                            {{ substr($restaurant->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="text-center md:text-left flex-1">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold uppercase tracking-wider rounded-md mb-2">Restoran Pilihan</span>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ $restaurant->name }}</h3>
                    <p class="text-slate-600 text-sm mb-3">{{ $restaurant->description ?? 'Nikmati hidangan lezat dan higienis dari dapur kami.' }}</p>
                    <p class="text-xs text-slate-500 flex items-center justify-center md:justify-start">
                        <svg class="w-4 h-4 text-emerald-600 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25g"></path>
                        </svg>
                        {{ $restaurant->address }}
                    </p>
                </div>
            </div>

            <!-- Main Layout: Menu and Cart -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Menus Column -->
                <div class="lg:col-span-2">
                    <h4 class="text-lg font-bold text-slate-800 mb-4">Daftar Menu</h4>

                    @if($menus->isEmpty())
                        <div class="bg-white rounded-2xl p-8 text-center border border-slate-100 shadow-sm">
                            <p class="text-slate-500">Belum ada menu tersedia saat ini.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($menus as $menu)
                                <div class="bg-white rounded-2xl p-4 shadow-sm hover:shadow border border-slate-100 flex gap-4 items-center transition-all duration-300">
                                    <div class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0">
                                        @if($menu->image)
                                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-emerald-55 flex items-center justify-center text-emerald-700 font-bold">
                                                Food
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h5 class="font-bold text-slate-800 text-sm md:text-base truncate">{{ $menu->name }}</h5>
                                        <p class="text-xs text-slate-500 truncate mb-1">{{ $menu->description }}</p>
                                        <span class="text-emerald-700 font-bold text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    </div>
                                    <div>
                                        <form action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <button type="submit" class="p-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Cart Column -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 sticky top-6">
                        <h4 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path>
                            </svg>
                            Keranjang Belanja
                        </h4>

                        @php
                            $cart = session()->get('cart', []);
                            $totalPrice = 0;
                        @endphp

                        @if(empty($cart))
                            <div class="text-center py-8">
                                <p class="text-slate-400 text-sm">Keranjang kosong. Pilih menu di sebelah kiri untuk ditambahkan.</p>
                            </div>
                        @else
                            <div class="space-y-4 mb-6 max-h-72 overflow-y-auto pr-1">
                                @foreach($cart as $item)
                                    @php
                                        $totalPrice += $item['price'] * $item['quantity'];
                                    @endphp
                                    <div class="flex justify-between items-center gap-2 border-b border-slate-100 pb-3">
                                        <div class="min-w-0">
                                            <span class="font-bold text-slate-800 text-sm block truncate">{{ $item['name'] }}</span>
                                            <span class="text-xs text-slate-500">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-bold text-emerald-700 whitespace-nowrap">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                                            <form action="{{ route('customer.cart.remove') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $item['menu_id'] }}">
                                                <button type="submit" class="text-rose-500 hover:text-rose-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-12 12m0-12l12 12"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-t border-slate-100 pt-4 mb-6">
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-slate-600 font-medium">Total Harga</span>
                                    <span class="text-lg font-extrabold text-emerald-800">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('customer.checkout') }}" class="block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl text-center shadow transition-all duration-300">
                                    Lanjut ke Pembayaran
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

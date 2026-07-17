<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-emerald-800 leading-tight flex items-center gap-2">
                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"></path>
                </svg>
                <span>GoFud - Pesan Kuliner Lezat</span>
            </h2>
            <a href="{{ route('customer.orders') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full text-sm font-semibold shadow transition-all duration-300">
                Riwayat Pesanan
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Banner -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white p-8 md:p-12 mb-8 shadow-lg">
                <div class="relative z-10 max-w-lg">
                    <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider mb-4">Promo Terbatas</span>
                    <h3 class="text-3xl md:text-4xl font-extrabold mb-3">Lapar Melanda? GoFud Aja!</h3>
                    <p class="text-emerald-50 text-sm md:text-base mb-6">Nikmati gratis ongkir dan diskon hingga 50% di restoran bertanda khusus hari ini.</p>
                </div>
                <div class="absolute -right-10 -bottom-10 opacity-15">
                    <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3h-1v5.22c.7.4 1.25 1.05 1.55 1.83.05-.02.09-.05.14-.05h.31L18 22h2.5l-1.39-9H20v-3c0-2.21-1.79-4-4-4z"/></svg>
                </div>
            </div>

            <!-- Restaurant List Section -->
            <div class="mb-6">
                <h4 class="text-xl font-bold text-slate-800 mb-4">Daftar Restoran Terpopuler</h4>

                @if($restaurants->isEmpty())
                    <div class="bg-white rounded-2xl p-12 text-center shadow border border-slate-100">
                        <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 002.25 1.015c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72l1.189-1.19A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"></path>
                        </svg>
                        <h5 class="text-lg font-semibold text-slate-700">Belum Ada Restoran</h5>
                        <p class="text-slate-500 text-sm mt-1">Saat ini belum ada restoran yang terdaftar di platform kami.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($restaurants as $restaurant)
                            <div class="bg-white rounded-2xl shadow-sm hover:shadow-md border border-slate-100 overflow-hidden transition-all duration-300 flex flex-col">
                                <div class="h-48 bg-slate-200 relative overflow-hidden">
                                    @if($restaurant->image)
                                        <img src="{{ asset('storage/' . $restaurant->image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-teal-100 flex items-center justify-center">
                                            <span class="text-emerald-700 font-bold text-4xl">{{ substr($restaurant->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h5 class="font-bold text-lg text-slate-800 mb-1">{{ $restaurant->name }}</h5>
                                        <p class="text-xs text-slate-500 flex items-center mb-3">
                                            <svg class="w-4 h-4 text-rose-500 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                            </svg>
                                            {{ Str::limit($restaurant->address, 50) }}
                                        </p>
                                        <p class="text-sm text-slate-600 mb-4 line-clamp-2">{{ $restaurant->description ?? 'Tidak ada deskripsi.' }}</p>
                                    </div>
                                    <div class="pt-4 border-t border-slate-100">
                                        <a href="{{ route('customer.restaurant.show', $restaurant->id) }}" class="block w-full py-2.5 text-center bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-xl text-sm transition-colors duration-200">
                                            Lihat Menu & Pesan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Kelola Menu Makanan
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('merchant.menus.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full text-sm font-semibold transition-all">
                    + Tambah Menu Baru
                </a>
                <a href="{{ route('merchant.dashboard') }}" class="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-full text-sm font-semibold transition-all">
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                @if($menus->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-slate-500 mb-4">Anda belum menambahkan menu makanan.</p>
                        <a href="{{ route('merchant.menus.create') }}" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition-all">
                            Tambah Sekarang
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($menus as $menu)
                            <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm hover:shadow flex gap-4 transition-all">
                                <div class="w-20 h-20 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0">
                                    @if($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-emerald-50 text-emerald-800 font-bold flex items-center justify-center">
                                            Food
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0 flex flex-col justify-between">
                                    <div>
                                        <h4 class="font-bold text-slate-800 text-sm md:text-base truncate">{{ $menu->name }}</h4>
                                        <p class="text-xs text-slate-500 line-clamp-2 mt-0.5">{{ $menu->description }}</p>
                                        <span class="text-emerald-700 font-bold text-sm block mt-1">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2 border-t border-slate-50">
                                        <span class="text-xs {{ $menu->is_available ? 'text-emerald-600 font-bold' : 'text-rose-500 font-bold' }}">
                                            {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                        </span>
                                        <div class="flex gap-2">
                                            <a href="{{ route('merchant.menus.edit', $menu->id) }}" class="text-xs font-bold text-emerald-600 hover:underline">
                                                Edit
                                            </a>
                                            <form action="{{ route('merchant.menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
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

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Edit Menu Makanan: {{ $menu->name }}
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                <form action="{{ route('merchant.menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!-- Menu Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Makanan / Minuman</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $menu->name) }}" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm" required>
                        @error('name')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-bold text-slate-700 mb-2">Harga (Rupiah)</label>
                        <input id="price" type="number" name="price" value="{{ old('price', (int)$menu->price) }}" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm" required>
                        @error('price')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Menu</label>
                        <textarea id="description" name="description" rows="3" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm">{{ old('description', $menu->description) }}</textarea>
                        @error('description')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Availability -->
                    <div class="mb-4 flex items-center gap-2">
                        <input id="is_available" type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available) ? 'checked' : '' }} class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <label for="is_available" class="text-sm font-bold text-slate-700">Tersedia untuk Dipesan</label>
                    </div>

                    <!-- Image -->
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-bold text-slate-700 mb-2">Foto Makanan Baru (Opsional)</label>
                        <input id="image" type="file" name="image" class="w-full text-slate-500 text-sm border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl" accept="image/*">
                        @error('image')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-4 justify-between items-center">
                        <a href="{{ route('merchant.menus.index') }}" class="px-6 py-3 border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold rounded-xl text-sm transition-all">
                            Batal
                        </a>
                        <button type="submit" class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow transition-all duration-300">
                            Perbarui Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

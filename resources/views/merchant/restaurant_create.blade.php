<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Registrasi Toko / Restoran Baru
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                <p class="text-slate-500 text-sm mb-6">Sebagai Mitra Merchant GoFud, daftarkan restoran Anda terlebih dahulu agar pelanggan dapat melihat menu kuliner Anda.</p>

                <form action="{{ route('merchant.restaurant.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Restaurant Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Restoran</label>
                        <input id="name" type="text" name="name" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm" required placeholder="Contoh: Sate Padang Ajo Minang">
                        @error('name')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Singkat</label>
                        <textarea id="description" name="description" rows="2" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm" placeholder="Contoh: Sate Padang legendaris dengan bumbu rempah asli yang melimpah."></textarea>
                        @error('description')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="mb-4">
                        <label for="address" class="block text-sm font-bold text-slate-700 mb-2">Alamat Lengkap Restoran</label>
                        <textarea id="address" name="address" rows="3" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl text-sm" required placeholder="Contoh: Jl. Ahmad Yani No. 45, Padang"></textarea>
                        @error('address')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="mb-6">
                        <label for="image" class="block text-sm font-bold text-slate-700 mb-2">Foto Banner Restoran</label>
                        <input id="image" type="file" name="image" class="w-full text-slate-500 text-sm border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl" accept="image/*">
                        @error('image')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-xl shadow-lg transition-all duration-300">
                        Daftarkan Restoran Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

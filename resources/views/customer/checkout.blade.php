<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Checkout Pemesanan
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                <h3 class="text-xl font-bold text-slate-800 mb-6">Detail Pesanan Anda</h3>

                <!-- Cart items list -->
                <div class="space-y-4 mb-6 border-b border-slate-100 pb-6">
                    @foreach($cart as $item)
                        <div class="flex justify-between items-center">
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm md:text-base">{{ $item['name'] }}</h4>
                                <p class="text-xs text-slate-500">{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                            </div>
                            <span class="text-sm font-extrabold text-emerald-800">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center mb-8">
                    <span class="text-base text-slate-600 font-semibold">Total Pembayaran</span>
                    <span class="text-2xl font-black text-emerald-800">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                </div>

                <!-- Checkout Form -->
                <form action="{{ route('customer.order.place') }}" method="POST">
                    @csrf
                    <div class="mb-6">
                        <label for="delivery_address" class="block text-sm font-bold text-slate-700 mb-2">Alamat Pengiriman</label>
                        <textarea id="delivery_address" name="delivery_address" rows="3" class="w-full border-slate-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-2xl shadow-sm text-sm" required placeholder="Masukkan alamat lengkap tujuan pengiriman makanan...">{{ old('delivery_address', auth()->user()->address) }}</textarea>
                        @error('delivery_address')
                            <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col md:flex-row gap-4 justify-between items-center pt-4 border-t border-slate-100">
                        <a href="{{ route('customer.dashboard') }}" class="w-full md:w-auto px-6 py-3 border border-slate-200 hover:bg-slate-50 text-slate-600 font-semibold rounded-2xl text-center text-sm transition-all">
                            Batal
                        </a>
                        <button type="submit" class="w-full md:w-auto px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold rounded-2xl text-center shadow-lg transition-all duration-300">
                            Pesan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

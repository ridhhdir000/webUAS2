<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Detail Pesanan #{{ $order->id }}
            </h2>
            <div class="flex gap-2">
                <button onclick="window.location.reload();" class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-full text-sm font-semibold shadow-sm transition-all flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"></path>
                    </svg>
                    Segarkan
                </button>
                <a href="{{ route('customer.orders') }}" class="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-full text-sm font-semibold transition-all">
                    Riwayat
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <!-- Auto Refresh Notice -->
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl p-4 mb-6 text-sm flex items-center justify-between shadow-sm">
                <span class="flex items-center gap-2">
                    <span class="relative flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500"></span>
                    </span>
                    <span>Halaman memantau pesanan secara otomatis setiap 10 detik.</span>
                </span>
            </div>

            <!-- Stepper Status -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100 mb-6">
                <h3 class="text-lg font-bold text-slate-800 mb-6 text-center md:text-left">Status Pengantaran</h3>

                @php
                    $steps = [
                        'pending' => ['label' => 'Menunggu Konfirmasi', 'desc' => 'Restoran sedang meninjau pesanan Anda'],
                        'accepted' => ['label' => 'Pesanan Diterima', 'desc' => 'Restoran menyetujui pesanan Anda'],
                        'preparing' => ['label' => 'Sedang Dimasak', 'desc' => 'Koki sedang menyiapkan hidangan terbaik Anda'],
                        'ready' => ['label' => 'Makanan Siap', 'desc' => 'Pesanan sudah dikemas & menunggu driver'],
                        'delivering' => ['label' => 'Sedang Diantar', 'desc' => 'Driver sedang mengantar makanan ke lokasi Anda'],
                        'completed' => ['label' => 'Sampai Tujuan', 'desc' => 'Pesanan telah sampai. Selamat menikmati!'],
                    ];
                    
                    $statusKeys = array_keys($steps);
                    $currentIndex = array_search($order->status, $statusKeys);
                    if ($order->status === 'cancelled') {
                        $currentIndex = -1;
                    }
                @endphp

                @if($order->status === 'cancelled')
                    <div class="bg-rose-50 border border-rose-100 rounded-2xl p-6 text-center text-rose-800 font-bold mb-4">
                        ❌ PESANAN DIBATALKAN
                    </div>
                @else
                    <div class="relative pl-6 border-l-2 border-slate-100 space-y-8 py-2">
                        @foreach($steps as $key => $step)
                            @php
                                $stepIndex = array_search($key, $statusKeys);
                                $isCompleted = $stepIndex < $currentIndex || $order->status === 'completed';
                                $isCurrent = $key === $order->status;
                            @endphp
                            <div class="relative">
                                <!-- Dot -->
                                <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-2 transition-all duration-500
                                    {{ $isCurrent ? 'bg-emerald-600 border-emerald-600 ring-4 ring-emerald-100' : '' }}
                                    {{ $isCompleted ? 'bg-emerald-500 border-emerald-500' : 'bg-white border-slate-300' }}">
                                </div>
                                <div class="pl-4">
                                    <h4 class="font-bold text-sm md:text-base {{ $isCurrent ? 'text-emerald-700' : ($isCompleted ? 'text-slate-700' : 'text-slate-400') }}">
                                        {{ $step['label'] }}
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Driver Info Card -->
            @if($order->driver)
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 mb-6 flex gap-4 items-center">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xl">
                        🏍️
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Driver Pengantar</span>
                        <h4 class="font-bold text-slate-800 text-base">{{ $order->driver->name }}</h4>
                        <p class="text-xs text-slate-500">{{ $order->driver->phone }}</p>
                    </div>
                </div>
            @endif

            <!-- Order Items Details -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-4 pb-3 border-b border-slate-100">Rincian Menu</h3>
                <div class="space-y-4 mb-6">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <h4 class="font-bold text-slate-800">{{ $item->menu->name }}</h4>
                                <p class="text-xs text-slate-500">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-bold text-slate-800">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between items-center pt-4 border-t border-slate-100 font-extrabold text-base">
                    <span class="text-slate-600">Total Belanja</span>
                    <span class="text-emerald-800 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="mt-6 pt-4 border-t border-slate-100 text-xs text-slate-500">
                    <span class="font-bold block text-slate-600 mb-1">Alamat Pengantaran:</span>
                    {{ $order->delivery_address }}
                </div>
            </div>
        </div>
    </div>

    <!-- Auto reload script -->
    <script>
        setTimeout(function() {
            window.location.reload();
        }, 10000); // 10 seconds
    </script>
</x-app-layout>

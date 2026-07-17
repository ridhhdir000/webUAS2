<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Riwayat Pesanan Anda
            </h2>
            <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-full text-sm font-semibold transition-all">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-4">
                @if($orders->isEmpty())
                    <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-sm">
                        <p class="text-slate-500">Anda belum pernah melakukan pemesanan.</p>
                        <a href="{{ route('customer.dashboard') }}" class="inline-block mt-4 px-6 py-2.5 bg-emerald-600 text-white font-bold rounded-xl text-sm hover:bg-emerald-700 transition-colors">
                            Pesan Sekarang
                        </a>
                    </div>
                @else
                    @foreach($orders as $order)
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow transition-shadow flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="font-bold text-slate-800 text-lg">{{ $order->restaurant->name }}</span>
                                    <span class="text-xs text-slate-400">• {{ $order->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="text-sm text-slate-500 mb-2">
                                    Total: <span class="font-bold text-emerald-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-xs text-slate-500 max-w-md truncate">
                                    Tujuan: {{ $order->delivery_address }}
                                </div>
                            </div>
                            <div class="flex items-center gap-4 justify-between border-t border-slate-50 pt-4 md:border-none md:pt-0">
                                <div>
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-100 text-amber-800',
                                            'accepted' => 'bg-blue-100 text-blue-800',
                                            'preparing' => 'bg-indigo-100 text-indigo-800',
                                            'ready' => 'bg-purple-100 text-purple-800',
                                            'delivering' => 'bg-sky-100 text-sky-800',
                                            'completed' => 'bg-emerald-100 text-emerald-800',
                                            'cancelled' => 'bg-rose-100 text-rose-800',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Menunggu Konfirmasi',
                                            'accepted' => 'Diterima Restoran',
                                            'preparing' => 'Sedang Disiapkan',
                                            'ready' => 'Siap Diambil Driver',
                                            'delivering' => 'Sedang Diantar',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                        ];
                                        $colorClass = $statusColors[$order->status] ?? 'bg-slate-100 text-slate-800';
                                        $label = $statusLabels[$order->status] ?? $order->status;
                                    @endphp
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider {{ $colorClass }}">
                                        {{ $label }}
                                    </span>
                                </div>
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-xl text-sm transition-colors text-center">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
                <span class="p-1 bg-emerald-100 rounded text-emerald-800">🏪</span>
                <span>Dashboard Restoran: {{ $restaurant->name }}</span>
            </h2>
            <a href="{{ route('merchant.menus.index') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full text-sm font-semibold transition-all">
                Kelola Menu ({{ $menusCount }})
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-800 font-bold text-2xl flex items-center justify-center rounded-xl">
                        💰
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Total Pendapatan Selesai</span>
                        <h3 class="text-2xl font-black text-emerald-800">Rp {{ number_format($earnings, 0, ',', '.') }}</h3>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center gap-4">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-800 font-bold text-2xl flex items-center justify-center rounded-xl">
                        📦
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 font-semibold block uppercase tracking-wider">Total Pesanan Masuk</span>
                        <h3 class="text-2xl font-black text-indigo-800">{{ $orders->count() }} Pesanan</h3>
                    </div>
                </div>
            </div>

            <!-- Orders Table Section -->
            <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-slate-100">
                <h3 class="text-lg font-bold text-slate-800 mb-6">Kelola Pesanan Pelanggan</h3>

                @if($orders->isEmpty())
                    <div class="text-center py-12 text-slate-500">
                        Belum ada pesanan masuk untuk restoran Anda.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead>
                                <tr class="text-xs text-slate-400 uppercase tracking-wider border-b border-slate-100 pb-3">
                                    <th class="py-3 font-semibold">Order ID</th>
                                    <th class="py-3 font-semibold">Pelanggan</th>
                                    <th class="py-3 font-semibold">Rincian Menu</th>
                                    <th class="py-3 font-semibold">Total Harga</th>
                                    <th class="py-3 font-semibold">Driver</th>
                                    <th class="py-3 font-semibold">Status</th>
                                    <th class="py-3 font-semibold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="py-4 font-bold text-slate-800">#{{ $order->id }}</td>
                                        <td class="py-4">
                                            <span class="block font-semibold text-slate-800">{{ $order->customer->name }}</span>
                                            <span class="text-xs text-slate-400">{{ $order->customer->phone }}</span>
                                        </td>
                                        <td class="py-4 max-w-xs">
                                            <ul class="list-disc list-inside text-xs text-slate-500">
                                                @foreach($order->items as $item)
                                                    <li>{{ $item->quantity }}x {{ $item->menu->name }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td class="py-4 font-bold text-emerald-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                        <td class="py-4 text-xs">
                                            {{ $order->driver ? $order->driver->name : 'Mencari driver...' }}
                                        </td>
                                        <td class="py-4">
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
                                                $colorClass = $statusColors[$order->status] ?? 'bg-slate-100 text-slate-800';
                                            @endphp
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $colorClass }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right">
                                            @if($order->status === 'pending')
                                                <form action="{{ route('merchant.orders.status', $order->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-all">
                                                        Terima
                                                    </button>
                                                </form>
                                                <form action="{{ route('merchant.orders.status', $order->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold transition-all ml-1">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @elseif($order->status === 'accepted')
                                                <form action="{{ route('merchant.orders.status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="preparing">
                                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-bold transition-all">
                                                        Mulai Memasak
                                                    </button>
                                                </form>
                                            @elseif($order->status === 'preparing')
                                                <form action="{{ route('merchant.orders.status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="ready">
                                                    <button type="submit" class="px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold transition-all">
                                                        Makanan Siap Diambil
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-400">Tidak ada tindakan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight flex items-center gap-2">
            <span class="p-1 bg-emerald-100 rounded text-emerald-800">🏍️</span>
            <span>Dashboard Mitra Driver: {{ auth()->user()->name }}</span>
        </h2>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Active Delivery -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Pengantaran Aktif Anda</h3>
                @if($activeDelivery)
                    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white rounded-3xl p-6 md:p-8 shadow-md">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div>
                                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-xs font-bold uppercase tracking-wider mb-3">Pesanan Sedang Diantar</span>
                                <h4 class="text-2xl font-black mb-1">Order #{{ $activeDelivery->id }}</h4>
                                <p class="text-emerald-100 text-sm mb-4">Total Tagihan: <span class="font-bold text-white">Rp {{ number_format($activeDelivery->total_price, 0, ',', '.') }}</span></p>

                                <div class="space-y-3 text-sm">
                                    <div class="flex gap-2">
                                        <span class="font-bold">🏪 Restoran:</span>
                                        <span>{{ $activeDelivery->restaurant->name }} ({{ $activeDelivery->restaurant->address }})</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <span class="font-bold">📍 Alamat Tujuan:</span>
                                        <span>{{ $activeDelivery->delivery_address }}</span>
                                    </div>
                                    <div class="flex gap-2">
                                        <span class="font-bold">👤 Pelanggan:</span>
                                        <span>{{ $activeDelivery->customer->name }} ({{ $activeDelivery->customer->phone }})</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-shrink-0">
                                <form action="{{ route('driver.orders.complete', $activeDelivery->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full md:w-auto px-8 py-4 bg-white hover:bg-emerald-50 text-emerald-700 font-extrabold rounded-2xl shadow transition-colors text-center">
                                        Selesaikan Pengantaran ✅
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-3xl p-8 text-center text-slate-500 border border-slate-100 shadow-sm">
                        Anda tidak memiliki pengantaran aktif saat ini. Silakan ambil pesanan di bawah ini.
                    </div>
                @endif
            </div>

            <!-- Available Jobs -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Order Siap Diantar</h3>
                @if($availableJobs->isEmpty())
                    <div class="bg-white rounded-3xl p-8 text-center text-slate-500 border border-slate-100 shadow-sm">
                        Saat ini tidak ada order yang siap diantar. Silakan segarkan halaman beberapa saat lagi.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($availableJobs as $job)
                            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex flex-col justify-between hover:shadow transition-shadow">
                                <div class="mb-4">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-bold text-slate-800">Order #{{ $job->id }}</span>
                                        <span class="text-xs text-slate-400">{{ $job->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="space-y-2 text-sm text-slate-600">
                                        <p><span class="font-semibold text-slate-800">Toko:</span> {{ $job->restaurant->name }}</p>
                                        <p><span class="font-semibold text-slate-800">Ambil Di:</span> {{ $job->restaurant->address }}</p>
                                        <p><span class="font-semibold text-slate-800">Kirim Ke:</span> {{ $job->delivery_address }}</p>
                                        <p><span class="font-semibold text-slate-800">Total Belanja:</span> Rp {{ number_format($job->total_price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <form action="{{ route('driver.orders.claim', $job->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition-colors shadow">
                                        Ambil Pengantaran 🏍️
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Delivery History -->
            <div>
                <h3 class="text-lg font-bold text-slate-800 mb-4">Riwayat Pengantaran Selesai</h3>
                @if($history->isEmpty())
                    <div class="bg-white rounded-3xl p-6 text-center text-slate-400 border border-slate-100 shadow-sm text-sm">
                        Anda belum menyelesaikan pengantaran.
                    </div>
                @else
                    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm text-slate-600">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100 text-xs text-slate-400 uppercase tracking-wider">
                                        <th class="p-4 font-semibold">Order ID</th>
                                        <th class="p-4 font-semibold">Restoran</th>
                                        <th class="p-4 font-semibold">Pelanggan</th>
                                        <th class="p-4 font-semibold">Alamat Tujuan</th>
                                        <th class="p-4 font-semibold">Tanggal</th>
                                        <th class="p-4 font-semibold text-right">Total Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($history as $item)
                                        <tr>
                                            <td class="p-4 font-bold text-slate-800">#{{ $item->id }}</td>
                                            <td class="p-4">{{ $item->restaurant->name }}</td>
                                            <td class="p-4">{{ $item->customer->name }}</td>
                                            <td class="p-4 text-xs">{{ $item->delivery_address }}</td>
                                            <td class="p-4 text-xs text-slate-400">{{ $item->updated_at->format('d M Y, H:i') }}</td>
                                            <td class="p-4 font-bold text-emerald-800 text-right">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

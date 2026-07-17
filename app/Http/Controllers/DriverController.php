<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function index()
    {
        // Get active orders currently being delivered by this driver
        $activeDelivery = Order::where('driver_id', Auth::id())
            ->whereIn('status', ['delivering'])
            ->with(['restaurant', 'customer'])
            ->first();

        // Get orders that are "ready" for pickup (no driver assigned yet)
        $availableJobs = Order::where('status', 'ready')
            ->whereNull('driver_id')
            ->with(['restaurant', 'customer'])
            ->latest()
            ->get();

        // Get completed orders by this driver
        $history = Order::where('driver_id', Auth::id())
            ->where('status', 'completed')
            ->with(['restaurant', 'customer'])
            ->latest()
            ->get();

        return view('driver.dashboard', compact('activeDelivery', 'availableJobs', 'history'));
    }

    public function claimOrder(Order $order)
    {
        // Ensure order is ready and has no driver yet
        if ($order->status !== 'ready' || $order->driver_id !== null) {
            return redirect()->route('driver.dashboard')->with('error', 'Pesanan ini sudah diambil oleh driver lain atau tidak siap.');
        }

        $order->update([
            'driver_id' => Auth::id(),
            'status' => 'delivering',
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Pesanan berhasil diambil! Silakan antar pesanan ke alamat tujuan.');
    }

    public function completeOrder(Order $order)
    {
        // Ensure driver is the one assigned
        if ($order->driver_id !== Auth::id()) {
            abort(403);
        }

        $order->update([
            'status' => 'completed',
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Pesanan telah berhasil diantarkan! Terima kasih.');
    }
}

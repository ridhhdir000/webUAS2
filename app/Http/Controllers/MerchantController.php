<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    private function getRestaurant()
    {
        return Auth::user()->restaurant;
    }

    public function index()
    {
        $restaurant = $this->getRestaurant();

        if (!$restaurant) {
            return redirect()->route('merchant.restaurant.create')->with('info', 'Harap daftarkan restoran Anda terlebih dahulu.');
        }

        $menusCount = $restaurant->menus()->count();
        $orders = $restaurant->orders()->with(['customer', 'driver'])->latest()->get();
        $earnings = $restaurant->orders()->where('status', 'completed')->sum('total_price');

        return view('merchant.dashboard', compact('restaurant', 'menusCount', 'orders', 'earnings'));
    }

    public function restaurantCreate()
    {
        if ($this->getRestaurant()) {
            return redirect()->route('merchant.dashboard');
        }
        return view('merchant.restaurant_create');
    }

    public function restaurantStore(Request $request)
    {
        if ($this->getRestaurant()) {
            return redirect()->route('merchant.dashboard');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('restaurants', 'public');
        }

        Restaurant::create([
            'owner_id' => Auth::id(),
            'name' => $request->name,
            'address' => $request->address,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('merchant.dashboard')->with('success', 'Restoran Anda berhasil didaftarkan!');
    }

    public function menuIndex()
    {
        $restaurant = $this->getRestaurant();
        if (!$restaurant) {
            return redirect()->route('merchant.restaurant.create');
        }

        $menus = $restaurant->menus;
        return view('merchant.menus.index', compact('restaurant', 'menus'));
    }

    public function menuCreate()
    {
        $restaurant = $this->getRestaurant();
        if (!$restaurant) {
            return redirect()->route('merchant.restaurant.create');
        }
        return view('merchant.menus.create');
    }

    public function menuStore(Request $request)
    {
        $restaurant = $this->getRestaurant();
        if (!$restaurant) {
            return redirect()->route('merchant.restaurant.create');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        Menu::create([
            'restaurant_id' => $restaurant->id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'is_available' => true,
        ]);

        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function menuEdit(Menu $menu)
    {
        $restaurant = $this->getRestaurant();
        if ($menu->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        return view('merchant.menus.edit', compact('menu'));
    }

    public function menuUpdate(Request $request, Menu $menu)
    {
        $restaurant = $this->getRestaurant();
        if ($menu->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'nullable|boolean',
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'is_available' => $request->has('is_available'),
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }

        $menu->update($data);

        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function menuDestroy(Menu $menu)
    {
        $restaurant = $this->getRestaurant();
        if ($menu->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $menu->delete();
        return redirect()->route('merchant.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function updateOrderStatus(Order $order, Request $request)
    {
        $restaurant = $this->getRestaurant();
        if ($order->restaurant_id !== $restaurant->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|string|in:accepted,preparing,ready,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui menjadi: ' . $request->status);
    }
}

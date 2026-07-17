<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::all();
        return view('customer.dashboard', compact('restaurants'));
    }

    public function show(Restaurant $restaurant)
    {
        $menus = $restaurant->menus()->where('is_available', true)->get();
        return view('customer.restaurant', compact('restaurant', 'menus'));
    }

    public function addToCart(Request $request)
    {
        $menuId = $request->input('menu_id');
        $quantity = (int)$request->input('quantity', 1);
        $menu = Menu::findOrFail($menuId);

        $cart = session()->get('cart', []);

        // check if item is from the same restaurant
        if (!empty($cart)) {
            $firstItem = reset($cart);
            $existingMenu = Menu::find($firstItem['menu_id']);
            if ($existingMenu && $existingMenu->restaurant_id !== $menu->restaurant_id) {
                // Clear cart if ordering from a different restaurant
                $cart = [];
            }
        }

        if (isset($cart[$menuId])) {
            $cart[$menuId]['quantity'] += $quantity;
        } else {
            $cart[$menuId] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'quantity' => $quantity,
                'image' => $menu->image,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Makanan berhasil ditambahkan ke keranjang!');
    }

    public function removeFromCart(Request $request)
    {
        $menuId = $request->input('menu_id');
        $cart = session()->get('cart', []);

        if (isset($cart[$menuId])) {
            unset($cart[$menuId]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Makanan berhasil dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.dashboard')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        return view('customer.checkout', compact('cart', 'totalPrice'));
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('customer.dashboard')->with('error', 'Keranjang belanja kosong.');
        }

        $request->validate([
            'delivery_address' => 'required|string',
        ]);

        $firstItem = reset($cart);
        $menu = Menu::findOrFail($firstItem['menu_id']);

        $totalPrice = 0;
        foreach ($cart as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_id' => Auth::id(),
            'restaurant_id' => $menu->restaurant_id,
            'total_price' => $totalPrice,
            'delivery_address' => $request->delivery_address,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('customer.orders.show', $order->id)->with('success', 'Pesanan Anda berhasil dikirim!');
    }

    public function orders()
    {
        $orders = Auth::user()->orders()->with('restaurant')->latest()->get();
        return view('customer.orders', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        $order->load(['restaurant', 'items.menu', 'driver']);
        return view('customer.order_detail', compact('order'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('layouts.pesanan.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('layouts.pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'table_number' => 'required|numeric',
            'menus' => 'required|array',
        ]);

        // Check if at least one menu is selected with quantity > 0
        $hasMenu = false;
        foreach ($request->menus as $qty) {
            if ($qty > 0) {
                $hasMenu = true;
                break;
            }
        }
        if (!$hasMenu) {
            return back()->withErrors(['menus' => 'Pilih minimal 1 menu dengan jumlah lebih dari 0.']);
        }

        $total = 0;
        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($menu_id);
                $total += $menu->price * $qty;
            }
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $total
        ]);

        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($menu_id);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $qty,
                    'subtotal' => $menu->price * $qty
                ]);
            }
        }

        return redirect()->route('orders.receipt', $order->id)->with('success','Pesanan berhasil dibuat');
    }

    public function receipt($id)
    {
        $order = Order::with('orderItems.menu')->findOrFail($id);
        return view('layouts.pesanan.receipt', compact('order'));
    }
}

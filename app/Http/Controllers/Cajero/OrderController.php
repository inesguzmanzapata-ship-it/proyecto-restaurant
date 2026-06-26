<?php

namespace App\Http\Controllers\Cajero;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $ventasHoy = Order::where('user_id', auth()->id())
                        ->whereDate('created_at', today())
                        ->count();

        $totalHoy = Order::where('user_id', auth()->id())
                        ->whereDate('created_at', today())
                        ->sum('total');

        return view('cajero.dashboard', compact('ventasHoy', 'totalHoy'));
    }

    public function create()
    {
        $products   = Product::where('available', 1)->with('category')->get();
        $categories = Category::orderBy('name')->get();
        return view('cajero.orders.create', compact('products', 'categories'));
    }

    public function cobro(Request $request)
    {
        $request->validate([
            'items' => 'required',
            'total' => 'required|numeric|min:0',
        ]);

        return view('cajero.orders.cobro', [
            'total'         => $request->total,
            'items'         => $request->items,
            'customer_name' => $request->customer_name ?? 'Cliente',
            'nit'           => $request->nit ?? '',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'    => 'required',
            'total'    => 'required|numeric|min:0',
            'payments' => 'required',
        ]);

        $items    = json_decode($request->items, true);
        $payments = json_decode($request->payments, true);

        $order = Order::create([
            'user_id'       => auth()->id(),
            'customer_name' => $request->customer_name ?? 'Cliente',
            'total'         => $request->total,
            'status'        => 'cobrado',
            'payments'      => $payments,
        ]);

        session(['nit_cliente' => $request->nit]);

        foreach ($items as $productId => $item) {
            $order->items()->create([
                'product_id' => $productId,
                'quantity'   => $item['cantidad'],
                'price'      => $item['precio'],
            ]);
        }

        return redirect()->route('cajero.orders.recibo', $order->id)
                         ->with('success', 'Venta registrada correctamente.');
    }

    public function recibo(Order $order)
    {
        $order->load('items.product', 'user');
        return view('cajero.orders.recibo', compact('order'));
    }

    public function historial()
    {
        $orders = Order::where('user_id', auth()->id())
                        ->whereDate('created_at', today())
                        ->with('items')
                        ->latest()
                        ->get();

        return view('cajero.orders.index', compact('orders'));
    }
}
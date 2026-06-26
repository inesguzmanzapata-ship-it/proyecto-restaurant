<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $desde = $request->get('desde', now()->startOfMonth()->format('Y-m-d'));
        $hasta = $request->get('hasta', now()->format('Y-m-d'));

        // ── Resumen general ───────────────────────────────────────
        $totalVentas = Order::where('status', 'cobrado')
            ->whereBetween(DB::raw('DATE(created_at)'), [$desde, $hasta])
            ->sum('total');

        $cantidadOrdenes = Order::where('status', 'cobrado')
            ->whereBetween(DB::raw('DATE(created_at)'), [$desde, $hasta])
            ->count();

        $ticketPromedio = $cantidadOrdenes > 0 ? $totalVentas / $cantidadOrdenes : 0;

        $ordenesAnuladas = Order::where('status', 'anulado')
            ->whereBetween(DB::raw('DATE(created_at)'), [$desde, $hasta])
            ->count();

        // ── Ventas por día (para gráfica de línea) ────────────────
        $ventasPorDia = Order::where('status', 'cobrado')
            ->whereBetween(DB::raw('DATE(created_at)'), [$desde, $hasta])
            ->selectRaw('DATE(created_at) as fecha, SUM(total) as total, COUNT(*) as cantidad')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // ── Productos más vendidos (para gráfica de barras) ───────
        $productosMasVendidos = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.status', 'cobrado')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$desde, $hasta])
            ->selectRaw('products.name, SUM(order_items.quantity) as total_cantidad, SUM(order_items.price * order_items.quantity) as total_monto')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_cantidad')
            ->take(6)
            ->get();

        
        // ── Ventas por cajero (para gráfica de dona) ──────────────
        $ventasPorCajero = Order::where('orders.status', 'cobrado')
            ->whereBetween(DB::raw('DATE(orders.created_at)'), [$desde, $hasta])
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->selectRaw('users.name, SUM(orders.total) as total, COUNT(*) as cantidad')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->get();
        // ── Ventas por mes (para gráfica de barras anuales) ───────
        $ventasPorMes = Order::where('status', 'cobrado')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as mes, SUM(total) as total, COUNT(*) as cantidad')
            ->groupBy('mes')
            ->orderBy('mes')
            ->get()
            ->keyBy('mes');

        return view('admin.reports.index', compact(
            'desde', 'hasta',
            'totalVentas', 'cantidadOrdenes', 'ticketPromedio', 'ordenesAnuladas',
            'ventasPorDia', 'productosMasVendidos', 'ventasPorCajero', 'ventasPorMes'
        ));
    }
}

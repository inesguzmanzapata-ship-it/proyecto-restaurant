<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    
    public function index()
{
    $ventasHoy = \App\Models\Order::whereDate('created_at', today())->sum('total');
    $pedidosHoy = \App\Models\Order::whereDate('created_at', today())->count();
    $totalEmpleados = \App\Models\User::where('role', 'cajero')->count();
    $ultimasVentas = \App\Models\Order::with('user')
                        ->whereDate('created_at', today())
                        ->latest()
                        ->take(10)
                        ->get();

    return view('admin.dashboard', compact(
        'ventasHoy', 'pedidosHoy', 'totalEmpleados', 'ultimasVentas'
    ));
}
    
public function historial(Request $request)
{
    $desde = $request->input('desde', now()->subDays(7)->toDateString());
    $hasta = $request->input('hasta', now()->toDateString());

    $ventas = \App\Models\Order::with('user')
        ->whereDate('created_at', '>=', $desde)
        ->whereDate('created_at', '<=', $hasta)
        ->latest()
        ->paginate(20);

    $totalPeriodo = \App\Models\Order::whereDate('created_at', '>=', $desde)
        ->whereDate('created_at', '<=', $hasta)
        ->where('status', 'cobrado')
        ->sum('total');

    $totalOrdenes = $ventas->total();

    return view('admin.historial', compact('ventas', 'desde', 'hasta', 'totalPeriodo', 'totalOrdenes'));
}

    
}

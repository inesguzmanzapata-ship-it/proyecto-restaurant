<?php

namespace App\Http\Controllers\Cajero;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Devuelve la lista de clientes en formato JSON.
     * Se usa para llenar el Modal 1 (selección de cliente).
     */
    public function index()
    {
        $clientes = Cliente::orderBy('nombre')->get(['id', 'nombre', 'nit']);

        return response()->json($clientes);
    }

    /**
     * Guarda un cliente nuevo.
     * Se usa desde el Modal 2 (Agregar Cliente).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'nit'    => 'required|string|max:50|unique:clientes,nit',
        ], [
            'nit.unique' => 'Ya existe un cliente registrado con ese NIT/CI.',
        ]);

        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'nit'    => $request->nit,
        ]);

        return response()->json($cliente, 201);
    }
}
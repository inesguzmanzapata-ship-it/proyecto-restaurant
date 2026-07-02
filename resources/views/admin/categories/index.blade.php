@extends('layouts.app')

@section('title', 'Categorías')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold" style="color:#1a0a00;">Categorías del Menú</h3>
    <a href="{{ route('admin.categories.create') }}"
       class="px-4 py-2 rounded-lg text-sm font-semibold"
       style="background:#c0392b; color:#fff;">
        + Nueva Categoría
    </a>
</div>

<div class="bg-white rounded-xl overflow-hidden" style="border:0.5px solid #e8e0d0;">
    <table class="w-full text-sm">
        <thead>
            <tr style="background:#f5f0e8;">
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">#</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Nombre</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Productos</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr style="border-top:0.5px solid #f0e8d8;">
                <td class="px-6 py-4" style="color:#555;">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 font-medium" style="color:#1a0a00;">{{ $category->name }}</td>
                <td class="px-6 py-4" style="color:#555;">{{ $category->products_count }}</td>
                <td class="px-6 py-4">
                <div class="flex gap-2">
                    
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                        onsubmit="return confirm('¿Eliminar esta categoría?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="text-xs font-semibold px-3 py-1 rounded-lg"
                                style="background:#fde8e8; color:#c0392b; border:1px solid #c0392b;">
                            Eliminar
                        </button>
                    </form>
                    <a href="{{ route('admin.categories.edit', $category) }}"
                    class="text-xs font-semibold px-3 py-1 rounded-lg"
                    style="background:#eaf3fb; color:#2980b9; border:1px solid #2980b9;">
                        Editar
                    </a>
                </div>
            </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center" style="color:#aaa;">
                    No hay categorías registradas aún.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
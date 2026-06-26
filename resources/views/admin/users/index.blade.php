@extends('layouts.app')

@section('title', 'Empleados')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold" style="color:#1a0a00;">Lista de Empleados</h3>
    <a href="{{ route('admin.users.create') }}"
       class="px-4 py-2 rounded-lg text-sm font-semibold"
       style="background:#c0392b; color:#fff;">
        + Nuevo Empleado
    </a>
</div>

<div class="bg-white rounded-xl overflow-hidden" style="border:0.5px solid #e8e0d0;">
    <table class="w-full text-sm">
        <thead>
            <tr style="background:#f5f0e8;">
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">#</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Nombre</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Correo</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Teléfono</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Rol</th>
                <th class="text-left px-6 py-3 font-semibold" style="color:#1a0a00;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr style="border-top:0.5px solid #f0e8d8;">
                <td class="px-6 py-4" style="color:#555;">{{ $loop->iteration }}</td>
                <td class="px-6 py-4 font-medium" style="color:#1a0a00;">{{ $user->name }}</td>
                <td class="px-6 py-4" style="color:#555;">{{ $user->email }}</td>
                <td class="px-6 py-4" style="color:#555;">{{ $user->phone ?? '—' }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold"
                          style="{{ $user->role === 'admin' ? 'background:#fde8e8; color:#c0392b;' : 'background:#e8f5e9; color:#1a6b3c;' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="text-xs font-semibold px-3 py-1 rounded-lg"
                           style="background:#fff3e0; color:#e8a020; border:1px solid #e8a020;">
                            Editar
                        </a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('¿Eliminar este empleado?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-xs font-semibold px-3 py-1 rounded-lg"
                                    style="background:#fde8e8; color:#c0392b; border:1px solid #c0392b;">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-8 text-center" style="color:#aaa;">
                    No hay empleados registrados aún.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
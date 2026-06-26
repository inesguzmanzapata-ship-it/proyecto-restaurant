@extends('layouts.app')

@section('title', 'Editar Empleado')

@section('content')

<div class="max-w-lg">

    <a href="{{ route('admin.users.index') }}"
       class="text-sm font-medium mb-6 inline-block"
       style="color:#c0392b;">
        ← Volver a Empleados
    </a>

    <div class="bg-white rounded-xl p-8" style="border:0.5px solid #e8e0d0;">

        <h3 class="text-lg font-bold mb-6" style="color:#1a0a00;">Editar Empleado</h3>

        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Nombre completo
                </label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;">
                @error('name')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Correo --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Correo electrónico
                </label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;">
                @error('email')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>
             {{-- Teléfono --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Teléfono
                </label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                    class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                    style="border:1px solid #e8e0d0; background:#fafafa;"
                    placeholder="Ej: 70012345">
                @error('phone')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>
            {{-- Rol --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Rol
                </label>
                <select name="role" required
                        class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                        style="border:1px solid #e8e0d0; background:#fafafa;">
                    <option value="admin"  {{ old('role', $user->role) === 'admin'  ? 'selected' : '' }}>Administrador</option>
                    <option value="cajero" {{ old('role', $user->role) === 'cajero' ? 'selected' : '' }}>Cajero</option>
                </select>
                @error('role')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nueva Contraseña (opcional) --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Nueva contraseña
                    <span class="font-normal" style="color:#aaa;">(dejar vacío para no cambiar)</span>
                </label>
                <input type="password" name="password"
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Nueva contraseña">
                @error('password')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar Contraseña --}}
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Confirmar nueva contraseña
                </label>
                <input type="password" name="password_confirmation"
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Repite la nueva contraseña">
            </div>

            {{-- Botones --}}
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-2.5 rounded-lg text-sm font-bold"
                        style="background:#c0392b; color:#fff;">
                    Actualizar Empleado
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="flex-1 py-2.5 rounded-lg text-sm font-bold text-center"
                   style="background:#f5f0e8; color:#1a0a00;">
                    Cancelar
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

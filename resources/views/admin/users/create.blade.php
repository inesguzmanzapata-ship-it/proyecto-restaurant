@extends('layouts.app')

@section('title', 'Nuevo Empleado')

@section('content')

<div class="max-w-lg">

    <a href="{{ route('admin.users.index') }}"
       class="text-sm font-medium mb-6 inline-block"
       style="color:#c0392b;">
        ← Volver a Empleados
    </a>
 
    <div class="bg-white rounded-xl p-8" style="border:0.5px solid #e8e0d0;">

        <h3 class="text-lg font-bold mb-6" style="color:#1a0a00;">Registrar Nuevo Empleado</h3>

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            {{-- Nombre --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Nombre completo
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Ej: Juan Pérez">
                @error('name')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Correo --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Correo electrónico
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="correo@ejemplo.com">
                @error('email')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            
            {{-- Teléfono --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Teléfono
                </label>
                <input type="text" name="phone" value="{{ old('phone') }}"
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
                    <option value="">-- Selecciona un rol --</option>
                    <option value="admin"  {{ old('role') === 'admin'  ? 'selected' : '' }}>Administrador</option>
                    <option value="cajero" {{ old('role') === 'cajero' ? 'selected' : '' }}>Cajero</option>
                </select>
                @error('role')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Contraseña
                </label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Mínimo 8 caracteres">
                @error('password')
                    <p class="text-xs mt-1" style="color:#c0392b;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar Contraseña --}}
            <div class="mb-6">
                <label class="block text-sm font-medium mb-1.5" style="color:#1a0a00;">
                    Confirmar contraseña
                </label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-2.5 rounded-lg text-sm outline-none"
                       style="border:1px solid #e8e0d0; background:#fafafa;"
                       placeholder="Repite la contraseña">
            </div>

            {{-- Botones --}}
            <div class="flex gap-3">
                <button type="submit"
                        class="flex-1 py-2.5 rounded-lg text-sm font-bold"
                        style="background:#c0392b; color:#fff;">
                    Guardar Empleado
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
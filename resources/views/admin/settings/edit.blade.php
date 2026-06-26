@extends('layouts.app')

@section('title', 'Configuración — Administrador')

@section('content')

<div class="bg-white rounded-xl shadow p-6 max-w-md">

    <h3 class="text-lg font-semibold text-gray-700 mb-6">⚙️ Configuración de pagos</h3>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- QR actual --}}
    <div class="mb-6">
        <p class="text-sm text-gray-500 mb-2">QR actual de Yape</p>
        @php
            $qrPath = collect(['png','jpg','jpeg'])->map(fn($e) => 'images/qr-yape.'.$e)->first(fn($p) => file_exists(public_path($p)));
        @endphp
        @if($qrPath)
        <img src="{{ asset($qrPath) }}?{{ time() }}
      alt="QR Yape" style="width:160px; height:160px; object-fit:contain; border:1px solid #e8e0d0; border-radius:8px; padding:8px;">
        @else
            <p class="text-sm text-gray-400 italic">No hay QR cargado aún.</p>
        @endif
    </div>

    {{-- Formulario para subir nuevo QR --}}
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="block text-sm text-gray-600 mb-1">Subir nuevo QR de Yape (PNG o JPG)</label>
        <input type="file" name="qr_yape" accept="image/png,image/jpeg"
               class="block w-full text-sm text-gray-500 border border-gray-200 rounded-lg p-2 mb-4">

        @error('qr_yape')
            <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
        @enderror

        <button type="submit"
                class="w-full py-2 px-4 bg-red-700 text-white text-sm font-semibold rounded-lg hover:bg-red-800">
            Guardar QR
        </button>
    </form>

</div>

@endsection
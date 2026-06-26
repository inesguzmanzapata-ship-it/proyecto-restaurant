<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tropical Grill & Bar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;
             background: radial-gradient(ellipse at center, #3d1200 0%, #1a0a00 60%, #0d0500 100%);">

<div style="width:100%; max-width:360px; padding:0 20px; text-align:center;">

    {{-- Logo flotante encima del card --}}
    <div style="position:relative; z-index:2; margin-bottom:-45px;">
        <div style="width:90px; height:90px; border-radius:50%; overflow:hidden; margin:0 auto;
                    border:3px solid #e8a020; background:#1a0a00; box-shadow:0 4px 20px rgba(0,0,0,0.5);">
            <img src="{{ asset('images/logo.webp') }}" alt="Tropical Grill"
                 style="width:100%; height:100%; object-fit:cover;">
        </div>
    </div>

    {{-- Card --}}
    <div style="background:rgba(45,18,0,0.95); border-radius:16px; padding:60px 30px 30px;
                border:1px solid #3d1f00; box-shadow:0 8px 40px rgba(0,0,0,0.6);">

        <h2 style="color:#e8a020; font-size:18px; font-weight:700; margin:0 0 4px;">Tropical Grill</h2>
        
        {{-- Selector de Rol --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:20px;">
            <button type="button" onclick="setRol('admin')" id="btn-admin"
                    style="padding:8px; border-radius:8px; font-size:12px; font-weight:600;
                           background:#c0392b; color:#fff; border:none; cursor:pointer;">
                Administrador
            </button>
            <button type="button" onclick="setRol('cajero')" id="btn-cajero"
                    style="padding:8px; border-radius:8px; font-size:12px; font-weight:600;
                           background:#3d1f00; color:#e8c9a0; border:1px solid #5a2f00; cursor:pointer;">
                Cajero
            </button>
        </div>

        {{-- Formulario --}}
        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div style="position:relative; margin-bottom:14px;">
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="Correo electrónico"
                       style="width:100%; padding:11px 14px 11px 38px; border-radius:8px; font-size:13px;
                              background:#1a0a00; color:#fff; border:1px solid #3d1f00; outline:none;
                              box-sizing:border-box;">
                @error('email')
                    <p style="color:#e87060; font-size:11px; margin:4px 0 0; text-align:left;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div style="position:relative; margin-bottom:20px;">
                <input type="password" name="password" required
                       placeholder="Contraseña"
                       style="width:100%; padding:11px 14px 11px 38px; border-radius:8px; font-size:13px;
                              background:#1a0a00; color:#fff; border:1px solid #3d1f00; outline:none;
                              box-sizing:border-box;">
                @error('password')
                    <p style="color:#e87060; font-size:11px; margin:4px 0 0; text-align:left;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember me y Forgot Password --}}
           <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer;">
                       <input type="checkbox" name="remember"
                               style="accent-color:#c0392b; width:14px; height:14px;">
                       <span style="color:#e8c9a0; font-size:12px;">Recuérdame</span>
               </label>
             @if (Route::has('password.request'))
                     <a href="{{ route('password.request') }}"
                         style="color:#7a4a2a; font-size:12px; text-decoration:none;">
                         ¿Olvidaste tu contraseña?
                     </a>
             @endif
           </div>
            {{-- Botón --}}
            <button type="submit"
                    style="width:100%; padding:11px; border-radius:8px; font-size:13px; font-weight:700;
                           background:#c0392b; color:#fff; border:none; cursor:pointer; letter-spacing:1px;">
                INGRESAR
            </button>

        </form>
    </div>

    <p style="color:#3d1f00; font-size:11px; margin-top:16px;">
        © {{ date('Y') }} Tropical Grill & Bar
    </p>

</div>

<script>
function setRol(rol) {
    const btnAdmin  = document.getElementById('btn-admin');
    const btnCajero = document.getElementById('btn-cajero');
    if (rol === 'admin') {
        btnAdmin.style.background  = '#c0392b';
        btnAdmin.style.color       = '#fff';
        btnAdmin.style.border      = 'none';
        btnCajero.style.background = '#3d1f00';
        btnCajero.style.color      = '#e8c9a0';
        btnCajero.style.border     = '1px solid #5a2f00';
    } else {
        btnCajero.style.background = '#1a6b3c';
        btnCajero.style.color      = '#fff';
        btnCajero.style.border     = 'none';
        btnAdmin.style.background  = '#3d1f00';
        btnAdmin.style.color       = '#e8c9a0';
        btnAdmin.style.border      = '1px solid #5a2f00';
    }
}
</script>

</body>
</html>
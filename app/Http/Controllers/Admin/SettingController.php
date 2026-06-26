<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'qr_yape' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $extension = $request->file('qr_yape')->getClientOriginalExtension();
        
        // Eliminar QR anterior si existe
        foreach (['png', 'jpg', 'jpeg'] as $ext) {
            $path = public_path('images/qr-yape.' . $ext);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $request->file('qr_yape')->move(public_path('images'), 'qr-yape.' . $extension);

        return back()->with('success', 'QR de Yape actualizado correctamente.');
    }
}

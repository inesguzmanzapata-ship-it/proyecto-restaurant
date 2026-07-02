<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,cajero',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($this->passwordAlreadyInUse($request->password)) {
            return back()
                ->withErrors(['password' => 'Esta contraseña ya está en uso por otro usuario. Elige una diferente.'])
                ->withInput();
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index')
                        ->with('success', 'Empleado registrado correctamente.');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'role'     => 'required|in:admin,cajero',
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role  = $request->role;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            if ($this->passwordAlreadyInUse($request->password, $user->id)) {
                return back()
                    ->withErrors(['password' => 'Esta contraseña ya está en uso por otro usuario. Elige una diferente.'])
                    ->withInput();
            }

            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('admin.users.index')
                        ->with('success', 'Empleado actualizado correctamente.');
    }

    
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('success', 'Empleado eliminado correctamente.');
    }

    /**
     * Verifica si una contraseña en texto plano ya está en uso
     * por otro usuario, comparando contra los hashes existentes.
     */
    private function passwordAlreadyInUse(string $plainPassword, ?int $excludeUserId = null): bool
    {
        $query = User::query();

        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }

        return $query->get(['password'])
            ->contains(fn ($user) => Hash::check($plainPassword, $user->password));
    }
}

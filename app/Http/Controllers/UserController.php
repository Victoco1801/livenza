<?php
namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        // Traemos todos menos al usuario actual
        $users = User::where('id', '!=', Auth::id())->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function show(User $user)
    {
        $user->loadCount(['properties', 'clients', 'categories']);
        $transactionCount = Transaction::where('user_id', $user->id)->count();

        return view('users.show', compact('user', 'transactionCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'id_type' => 'required|in:venezolano,extranjero,pasaporte,otros',
            'id_number' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:255',
            'role' => 'required|in:admin,agent',
            'status' => 'required|in:1,2,3',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('users', 'public');
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'id_type' => $request->id_type,
            'id_number' => $request->id_number,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => $request->role,
            'photo' => $photoPath,
            'status' => (int) $request->status,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'id_type' => 'required|in:venezolano,extranjero,pasaporte,otros',
            'id_number' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:255',
            'role' => 'required|in:admin,agent',
            'status' => 'required|in:1,2,3',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only('name', 'email', 'id_type', 'id_number', 'phone', 'role');
        $data['status'] = (int) $request->status;

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado.');
    }

    public function toggleStatus(User $user)
    {
        $user->status = ($user->status == 1) ? 2 : 1;
        $user->save();
        return back()->with('success', 'Estado cambiado.');
    }
}
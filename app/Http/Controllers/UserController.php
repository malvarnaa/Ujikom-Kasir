<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $title = 'Data Kasir';
        $users = User::where('role', 'kasir')->get();
        return view('user.index', compact('users', 'title'));
    }
    public function create()
    {
        return view('user.create'); // View for the form
    }
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
        
        // Store plain password temporarily
        $plainPassword = $request->password;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),  // Hashed password for security
            'plain_password' => $plainPassword,  // Store plain password for display
            'role' => 'kasir',
            'jk' => $request->jk,
        ]);

        return redirect()->route('user.index')->with('success', 'Data berhasil di tambahkan');
    }


    public function edit($id) {
        $user = User::findOrFail($id);  // Find a specific user by ID
        return view('user.edit', compact('user'));  // Pass the user to the view
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
        ]);

        $user = User::findOrFail($id);
        
        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);  
            $user->plain_password = $request->password; 
        }

        $user->role = 'kasir';
        $user->jk = $request->jk;
        $user->save();

        return redirect()->route('user.index')->with('success', 'Data Kasir berhasil diubah');
    }


    public function destroy($id) {
        $users = User::findOrFail($id);
        $users->delete();
        return redirect()->route('user.index')->with('success', 'Data berhasil di hapus');
    }
}

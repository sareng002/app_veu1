<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        return Inertia::render('users/index', [
            'users' => User::all()
            //'users' => User::latest()->get()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required'],
            'aktif' => ['required'],
            //'email_verified_at'=>['required']
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            'aktif' => $validated['aktif'],
            'email_verified_at' => $request->email_verified ? now() : null,
            ]);
            //dd($request->all());
            return back()->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'aktif' => $request->aktif,

            'email_verified_at' => $request->email_verified
                ? now()
                : null,
        ]);

        return back()->with(
            'success',
            'User berhasil diperbarui'
        );
    }

    public function destroy(User $user)
    {
        $user->delete();

        return back();
    }


}
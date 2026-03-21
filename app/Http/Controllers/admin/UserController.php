<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Inertia\Inertia;

class UserController
{
    public function index()
    {
        $student = User::where('level', 'student')
        ->latest()
        ->get();

        return Inertia::render('configure/users', [
            'students' => $students
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|unique:users,nisn',
            'fullname' => 'required',
            'password' => 'required|min:6',
            'class' => 'required',
        ]);

        User::create([
            ...$validated,
            'level' => 'student',
        ]);
        return redirect()->route('admin.configure.users');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nisn' => 'required|unique:users,nisn'.$user->id,
            'name' => 'required',
            'password' => 'nullable|min:6',
        ]);

        if (!$request->password) {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('admin.configure.users');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.configure.users');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminFranchisorController extends Controller
{
    public function index()
    {
        $franchisors = User::where('role', 2)->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.franchisors.index', compact('franchisors'));
    }

    public function create()
    {
        return view('admin.franchisors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['first_name'],
            'lastName'  => $validated['last_name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role'       => 2, // franchisor
        ]);

        return redirect()
            ->route('admin.franchisors.index')
            ->with('status', 'Franchisor created successfully.');
    }
}

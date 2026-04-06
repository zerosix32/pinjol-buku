<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (! $user || ! $user->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Akses admin hanya untuk pengguna admin.');
        }

        $totalUsers = User::count();

        return view('admin.dashboard', compact('totalUsers'));
    }
}

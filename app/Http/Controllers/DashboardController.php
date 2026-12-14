<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user()->load(['branch', 'agency']);

        // Nantinya query statistik/data tiap role dipisah di sini
        $data = [
            'user' => $user,
        ];

        return view('dashboard.index', $data);
    }
}
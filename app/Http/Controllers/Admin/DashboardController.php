<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Pass stats data to the view
        $stats = [
            'users' => \App\Models\User::count(),
            'bidang' => 0, // Placeholder - will be updated when bidang model exists
            'renja' => 0,  // Placeholder - will be updated when renja model exists
            'pending' => 0, // Placeholder - will be updated when verifikasi logic exists
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
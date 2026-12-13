<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'wahanas' => DB::table('wahanas')->count(),
            'galleries' => DB::table('galleries')->count(),
            'promos' => DB::table('promos')->count(),
            'users' => User::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
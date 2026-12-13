<?php

namespace App\Http\Controllers;

use App\Models\Wahana;
use Illuminate\View\View;

class WahanaPublicController extends Controller
{
    public function index(): View
    {
        $wahanas = Wahana::query()->orderBy('id', 'asc')->get();

        return view('user.wahana', compact('wahanas'));
    }
}
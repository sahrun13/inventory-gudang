<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman dashboard utama setelah pengguna login.
 */
class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard awal.
     */
    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'pengguna' => $request->user(),
        ]);
    }
}

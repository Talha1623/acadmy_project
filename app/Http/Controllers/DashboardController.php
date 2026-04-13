<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $role = $request->user()?->role ?? 'staff';

        return match ($role) {
            'admin' => redirect()->route('dashboard.admin'),
            'manager' => redirect()->route('dashboard.manager'),
            'admission' => redirect()->route('pos.add-student'),
            default => redirect()->route('dashboard.staff'),
        };
    }
}

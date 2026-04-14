<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = $request->user();

        return match ($user?->role) {
            UserRole::Admin => redirect()->route('admin.dashboard'),
            UserRole::Seller => redirect()->route('seller.dashboard'),
            UserRole::Rider => redirect()->route('rider.dashboard'),
            default => redirect()->route('home'),
        };
    }
}

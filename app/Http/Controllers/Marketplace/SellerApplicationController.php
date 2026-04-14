<?php

namespace App\Http\Controllers\Marketplace;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->role === UserRole::Seller) {
            return redirect()->route('seller.dashboard');
        }

        if ($user->role === UserRole::Admin) {
            return redirect()->route('admin.dashboard');
        }

        $application = $user->sellerApplication;

        return view('marketplace.seller.apply', compact('application'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_if(in_array($user->role, [UserRole::Admin, UserRole::Seller], true), 403);

        $existing = $user->sellerApplication;
        if ($existing && $existing->status !== 'rejected') {
            return back()->with('error', 'You already have a pending application.');
        }

        $validated = $request->validate([
            'shop_name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
        ]);

        SellerApplication::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'shop_name' => $validated['shop_name'],
                'description' => $validated['description'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'],
                'city' => $validated['city'],
                'status' => 'pending',
                'admin_note' => null,
                'reviewed_at' => null,
            ]
        );

        return redirect()->route('seller.apply')->with('success', 'Application submitted. Please wait for admin review.');
    }
}


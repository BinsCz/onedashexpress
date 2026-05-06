<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $sellerApplication = $user->sellerApplication;

        if (!$sellerApplication) {
            $sellerApplication = $user->sellerApplication()->create([
                'shop_name' => $user->shop?->name ?? 'My Shop',
                'email' => $user->email,
                'mobile_number' => $user->phone ?? '',
                'full_name' => $user->name,
                'date_of_birth' => now()->subYears(25),
                'gender' => 'male',
                'home_address' => '',
                'business_type' => 'individual',
                'category' => 'Others',
                'status' => 'approved',
            ]);
        }

        return view('seller.profile.edit', [
            'user' => $user,
            'sellerApplication' => $sellerApplication,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'mobile_number' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'home_address' => ['nullable', 'string'],
            'profile_photo' => ['nullable', 'image', 'max:5120'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'business_type' => ['nullable', 'string', 'in:individual,sole_proprietor,partnership,corporation'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'store_logo' => ['nullable', 'image', 'max:5120'],
            'store_banner' => ['nullable', 'image', 'max:5120'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'account_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'ewallet_type' => ['nullable', 'string', 'max:50'],
            'ewallet_number' => ['nullable', 'string', 'max:100'],
            'shipping_method' => ['nullable', 'string', 'in:platform_rider,own_rider,both'],
            'delivery_radius' => ['nullable', 'numeric', 'min:0'],
            'return_policy' => ['nullable', 'string'],
            'cod_available' => ['nullable', 'boolean'],
        ]);

        $sellerApplication = $request->user()->sellerApplication;

        if ($request->hasFile('profile_photo')) {
            if ($sellerApplication?->profile_photo) {
                Storage::disk('public')->delete($sellerApplication->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('seller/profiles', 'public');
        }

        if ($request->hasFile('store_logo')) {
            if ($sellerApplication?->store_logo) {
                Storage::disk('public')->delete($sellerApplication->store_logo);
            }
            $validated['store_logo'] = $request->file('store_logo')->store('seller/logos', 'public');
        }

        if ($request->hasFile('store_banner')) {
            if ($sellerApplication?->store_banner) {
                Storage::disk('public')->delete($sellerApplication->store_banner);
            }
            $validated['store_banner'] = $request->file('store_banner')->store('seller/banners', 'public');
        }

        $validated['cod_available'] = $request->has('cod_available');

        if ($sellerApplication) {
            $sellerApplication->update($validated);
        }

        return Redirect::route('seller.profile.edit')->with('status', 'profile-updated');
    }
}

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
        
        if ($application && $application->status === 'pending') {
            return redirect()->route('profile.edit')->with('info', 'Your seller application is pending review.');
        }

        return view('marketplace.seller-application', compact('application'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_if(in_array($user->role, [UserRole::Admin, UserRole::Seller], true), 403);

        $existing = $user->sellerApplication;
        if ($existing && $existing->status === 'pending') {
            return back()->with('error', 'You already have a pending application.');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'mobile_number' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'home_address' => ['required', 'string'],
            'profile_photo' => ['nullable', 'image', 'max:5120'],
            'shop_name' => ['required', 'string', 'max:120'],
            'business_type' => ['required', 'in:individual,sole_proprietor,partnership,corporation'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:2000'],
            'store_logo' => ['nullable', 'image', 'max:5120'],
            'store_banner' => ['nullable', 'image', 'max:5120'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'pickup_address' => ['nullable', 'string', 'max:255'],
            'government_id' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'business_permit' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'tax_id' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'dti_sec_registration' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'proof_of_address' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'bank_statement' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'bank_name' => ['nullable', 'string', 'max:120'],
            'account_name' => ['nullable', 'string', 'max:255'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'ewallet_type' => ['nullable', 'string', 'max:50'],
            'ewallet_number' => ['nullable', 'string', 'max:50'],
            'shipping_method' => ['required', 'in:own_rider,platform_rider,both'],
            'delivery_radius' => ['nullable', 'numeric', 'min:0'],
            'return_policy' => ['nullable', 'string'],
            'cod_available' => ['nullable', 'boolean'],
            'terms_accepted' => ['required', 'accepted'],
            'privacy_accepted' => ['required', 'accepted'],
        ]);

        // Handle file uploads
        $fileFields = ['profile_photo', 'store_logo', 'store_banner', 'government_id', 'business_permit', 'tax_id', 'dti_sec_registration', 'proof_of_address', 'bank_statement'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)->store('seller-applications', 'public');
            }
        }

        SellerApplication::query()->updateOrCreate(
            ['user_id' => $user->id],
            array_merge($validated, [
                'phone' => $validated['mobile_number'],
                'status' => 'pending',
                'admin_note' => null,
                'reviewed_at' => null,
            ])
        );

        return redirect()->route('profile.edit')->with('success', 'Seller application submitted successfully. Please wait for admin review.');
    }
}


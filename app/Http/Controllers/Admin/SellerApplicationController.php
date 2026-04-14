<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\SellerApplication;
use App\Models\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SellerApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', 'pending'));
        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }

        $applications = SellerApplication::query()
            ->with('user')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.seller_applications.index', compact('applications', 'status'));
    }

    public function show(SellerApplication $seller_application): View
    {
        $application = $seller_application->load('user');

        return view('admin.seller_applications.show', compact('application'));
    }

    public function update(Request $request, SellerApplication $seller_application): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        return DB::transaction(function () use ($seller_application, $validated) {
            $seller_application->refresh();
            $user = $seller_application->user()->lockForUpdate()->first();

            if (! $user) {
                return back()->with('error', 'User not found.');
            }

            if ($seller_application->status !== 'pending') {
                return back()->with('error', 'This request is already reviewed.');
            }

            if ($validated['action'] === 'reject') {
                $seller_application->status = 'rejected';
                $seller_application->admin_note = $validated['admin_note'] ?? null;
                $seller_application->reviewed_at = now();
                $seller_application->save();

                return back()->with('success', 'Application declined.');
            }

            // Approve: promote user to seller and create shop
            $user->role = UserRole::Seller;
            $user->save();

            Shop::query()->firstOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $seller_application->shop_name,
                    'slug' => Str::slug($seller_application->shop_name).'-'.Str::lower(Str::random(6)),
                    'description' => $seller_application->description,
                    'phone' => $seller_application->phone,
                    'address' => $seller_application->address,
                    'city' => $seller_application->city,
                    'is_active' => true,
                    'approved_at' => now(),
                ]
            );

            $seller_application->status = 'approved';
            $seller_application->admin_note = $validated['admin_note'] ?? null;
            $seller_application->reviewed_at = now();
            $seller_application->save();

            return back()->with('success', 'Application approved. Seller account activated.');
        });
    }
}


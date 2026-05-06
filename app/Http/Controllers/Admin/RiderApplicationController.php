<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiderProfile;
use Illuminate\Http\Request;

class RiderApplicationController extends Controller
{
    public function index()
    {
        $applications = RiderProfile::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.rider-applications.index', compact('applications'));
    }

    public function show(RiderProfile $riderApplication)
    {
        $riderApplication->load('user');
        return view('admin.rider-applications.show', compact('riderApplication'));
    }

    public function update(Request $request, RiderProfile $riderApplication)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:status,rejected',
        ]);

        $riderApplication->update([
            'status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => $request->status === 'approved' ? now() : null,
        ]);

        // Change user role to rider if approved
        if ($request->status === 'approved') {
            $riderApplication->user->update([
                'role' => \App\Enums\UserRole::Rider,
            ]);
        }

        return redirect()->route('admin.rider-applications.index')
            ->with('success', 'Rider application ' . $request->status . ' successfully.');
    }
}

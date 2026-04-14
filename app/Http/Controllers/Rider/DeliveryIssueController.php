<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryIssueRequest;
use App\Models\Delivery;
use App\Models\DeliveryIssue;
use Illuminate\Http\RedirectResponse;

class DeliveryIssueController extends Controller
{
    public function store(StoreDeliveryIssueRequest $request, Delivery $delivery): RedirectResponse
    {
        DeliveryIssue::create([
            'delivery_id' => $delivery->id,
            'reporter_id' => $request->user()->id,
            'type' => (string) $request->input('type'),
            'description' => trim((string) $request->input('description')),
            'status' => 'open',
        ]);

        return back()->with('success', 'Issue reported.');
    }
}


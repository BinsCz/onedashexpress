<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDeliveryEtaRequest;
use App\Models\Delivery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class DeliveryEtaController extends Controller
{
    public function update(UpdateDeliveryEtaRequest $request, Delivery $delivery): RedirectResponse
    {
        $minutes = (int) $request->input('eta_minutes');
        $delivery->estimated_delivery_at = Carbon::now()->addMinutes($minutes);
        $delivery->eta_note = $request->filled('eta_note') ? trim((string) $request->input('eta_note')) : null;
        $delivery->save();

        return back()->with('success', 'ETA updated.');
    }
}


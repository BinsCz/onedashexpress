<?php

namespace App\Http\Controllers\Rider;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryProofRequest;
use App\Models\Delivery;
use App\Models\DeliveryProof;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class DeliveryProofController extends Controller
{
    public function store(StoreDeliveryProofRequest $request, Delivery $delivery): RedirectResponse
    {
        $file = $request->file('photo');
        $path = $file->storePublicly("delivery-proofs/{$delivery->id}", ['disk' => 'public']);

        DeliveryProof::create([
            'delivery_id' => $delivery->id,
            'uploaded_by' => $request->user()->id,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Proof photo uploaded.');
    }
}


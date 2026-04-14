<?php

namespace App\Http\Requests;

use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;

class StoreDeliveryProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Delivery|null $delivery */
        $delivery = $this->route('delivery');

        return $delivery !== null && $this->user()?->can('update', $delivery) === true;
    }

    public function rules(): array
    {
        return [
            'photo' => ['required', 'file', 'image', 'max:5120'],
        ];
    }
}


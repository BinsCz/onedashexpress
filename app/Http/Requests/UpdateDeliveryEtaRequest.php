<?php

namespace App\Http\Requests;

use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDeliveryEtaRequest extends FormRequest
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
            'eta_minutes' => ['required', 'integer', 'min:1', 'max:360'],
            'eta_note' => ['nullable', 'string', 'max:255'],
        ];
    }
}


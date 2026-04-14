<?php

namespace App\Http\Requests;

use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;

class StoreDeliveryMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Delivery|null $delivery */
        $delivery = $this->route('delivery');

        return $delivery !== null && $this->user()?->can('view', $delivery) === true;
    }

    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:2000', 'regex:/\\S/'],
        ];
    }
}

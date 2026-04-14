<?php

namespace App\Http\Requests;

use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDeliveryIssueRequest extends FormRequest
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
            'type' => ['required', 'string', Rule::in(['pickup_delay', 'shop_unreachable', 'item_missing', 'address_issue', 'customer_unreachable', 'other'])],
            'description' => ['required', 'string', 'max:2000', 'regex:/\\S/'],
        ];
    }
}


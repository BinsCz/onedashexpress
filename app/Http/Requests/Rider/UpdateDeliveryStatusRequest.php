<?php

namespace App\Http\Requests\Rider;

use App\Enums\DeliveryStatus;
use App\Models\Delivery;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateDeliveryStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Delivery|null $delivery */
        $delivery = $this->route('delivery');

        return $delivery !== null && $this->user()?->can('update', $delivery) === true;
    }

    public function rules(): array
    {
        $allowed = collect(DeliveryStatus::cases())->map(fn (DeliveryStatus $s) => $s->value)->all();

        return [
            'status' => ['required', 'string', Rule::in($allowed)],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            /** @var Delivery|null $delivery */
            $delivery = $this->route('delivery');
            if (! $delivery) {
                return;
            }

            $status = $this->input('status');
            if (! is_string($status) || $status === '') {
                return;
            }

            $next = DeliveryStatus::tryFrom($status);
            if (! $next) {
                return;
            }

            if (! $delivery->canTransitionTo($next)) {
                $validator->errors()->add('status', 'That status change is not allowed.');
            }

            if ($next === DeliveryStatus::Delivered && $delivery->proofs()->count() === 0) {
                $validator->errors()->add('status', 'Please upload a proof-of-delivery photo before marking delivered.');
            }
        });
    }
}

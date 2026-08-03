<?php

namespace App\Http\Requests\Business;

use Illuminate\Foundation\Http\FormRequest;

class StoreRewardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isBusinessOwner();
    }

    public function rules(): array
    {
        return [
            'name'                => ['required', 'string', 'max:255'],
            'description'         => ['nullable', 'string', 'max:1000'],
            'type'                => ['required', 'in:discount_amount,discount_percentage,free_product,free_service,bogo,custom'],
            'discount_amount'     => ['required_if:type,discount_amount', 'nullable', 'numeric', 'min:0'],
            'discount_percentage' => ['required_if:type,discount_percentage', 'nullable', 'numeric', 'min:0', 'max:100'],
            'free_item_name'      => ['required_if:type,free_product,free_service', 'nullable', 'string', 'max:255'],
            'required_points'     => ['nullable', 'integer', 'min:0'],
            'required_visits'     => ['nullable', 'integer', 'min:0'],
            'required_stamps'     => ['nullable', 'integer', 'min:0'],
            'starts_at'           => ['nullable', 'date'],
            'expires_at'          => ['nullable', 'date', 'after:starts_at'],
            'usage_limit'         => ['nullable', 'integer', 'min:1'],
            'per_customer_limit'  => ['nullable', 'integer', 'min:1'],
            'is_active'           => ['boolean'],
            'image'               => ['nullable', 'image', 'max:1024', 'mimes:jpg,jpeg,png,webp'],
        ];
    }
}

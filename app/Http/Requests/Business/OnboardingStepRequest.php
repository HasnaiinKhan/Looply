<?php

namespace App\Http\Requests\Business;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingStepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isBusinessOwner();
    }

    public function rules(): array
    {
        $step = (int) $this->input('step', 1);

        return match($step) {
            1 => ['business_name' => ['required', 'string', 'max:255']],
            2 => ['business_category_id' => ['required', 'exists:business_categories,id']],
            3 => ['logo' => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp']],
            4 => ['phone' => ['required', 'string', 'max:20']],
            5 => ['email' => ['required', 'email', 'max:255']],
            6 => [
                'address' => ['required', 'string', 'max:500'],
                'city'    => ['required', 'string', 'max:100'],
            ],
            7 => [
                'loyalty_type'       => ['required', 'in:visit_based,points_based,spend_based'],
                'visits_per_reward'  => ['required_if:loyalty_type,visit_based', 'nullable', 'integer', 'min:1'],
                'points_per_visit'   => ['required_if:loyalty_type,points_based', 'nullable', 'integer', 'min:1'],
            ],
            default => [],
        };
    }
}

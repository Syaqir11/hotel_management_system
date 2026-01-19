<?php

namespace App\Http\Requests\Booking;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Step 1 (always required)
            'email' => 'required|email|max:255',

            // Walk-in guest fields (required only if email is NOT a registered user)
            'name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:30',

            // Step 2
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'occupancy' => 'required|integer|min:1',

            // Step 3
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $email = $this->input('email');

            $userExists = User::where('email', $email)->exists();

            // If NOT registered user => must provide guest details
            if (!$userExists) {
                if (!$this->filled('name')) {
                    $validator->errors()->add('name', 'Name is required for walk-in guest.');
                }
                if (!$this->filled('phone_number')) {
                    $validator->errors()->add('phone_number', 'Phone number is required for walk-in guest.');
                }
            }
        });
    }
}

<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $booking = Booking::inRandomOrder()->first();
        $checkIn = Carbon::parse($booking->check_in_date);
        $checkOut = Carbon::parse($booking->check_out_date);
        $days = $checkIn->diffInDays($checkOut);
        $total_amount = $booking->room->price_per_night*$days;
        return [
            'booking_id'=>$booking->id,
            'staff_id'=>$booking->user_id,
            'payment_method'=>fake()->randomElement([
                'card',
                'online banking',
                'cash'
            ]),
            'amount_paid'=>$total_amount,
            'change'=>0.0,
            'status'=>'completed',
        ];
    }
}

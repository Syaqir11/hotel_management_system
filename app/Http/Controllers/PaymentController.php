<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;

class PaymentController extends Controller
{
    /**
     * Show payment page for a specific booking
     */
    public function index($bookingId = null)
    {
        // If booking ID is provided, use it
        // Otherwise, get the latest booking
        
        $booking = $bookingId 
            ? Booking::with(['room.room_type'])->findOrFail($bookingId)
            : Booking::with(['room.room_type'])
                ->where('user_id', Auth::id())
                ->latest()
                ->first();

        if (!$booking) {
            return redirect()->route('home')->with('error', 'No booking found');
        }

        return view('customer.payment.index', compact('booking'));
    }

    /**
     * Store payment (JSON endpoint)
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'booking_id' => 'required|exists:bookings,id',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'required|string|in:QR,Debit,CC,Cash',
            ]);

            // Create payment
            $payment = Payment::create([
                'booking_id' => $validated['booking_id'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid', // or 'paid' for demo
            ]);

            // Load payment with booking details
            $payment->load(['booking.room.room_type']);

            return ApiResponse::success(
                'Payment created successfully',
                $payment
            );

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Throwable $e) {
            \Log::error('Payment creation failed: ' . $e->getMessage());
            
            return ApiResponse::error(
                'Failed to process payment: ' . $e->getMessage(),
                500
            );
        }
    }

    /**
     * Show payment gateway/success page
     */
    public function gateway($paymentId)
    {
        $payment = Payment::with(['booking.room.room_type'])->findOrFail($paymentId);
        
        return view('customer.payment.gateaway', compact('payment'));
    }
}
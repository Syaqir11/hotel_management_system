<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
                
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'paid', // or 'paid' for demo
                'staff_id' => Auth::user()->id,
                'amount_paid' => $validated['amount'],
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
                'errors' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            \Log::error('Payment creation failed: ' . $e->getMessage());

            return ApiResponse::error(
                'Failed to process payment: ' . $e->getMessage(),
                500
            );
        }
    }
    public function processPayment(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|in:Cash,Credit Card,QR DuitNow',
            'amount_paid' => 'required|numeric|min:0',
            'change' => 'nullable|numeric|min:0',
            'reference_number' => 'nullable|string',
        ]);
        $booking = Booking::with('room', 'user')->findOrFail($bookingId);

        if ($booking->payment_status === 'paid') {
            return response()->json([
                'message' => 'Booking is already paid',
                'payment' => $booking->payment,
            ], 400);
        }

        if ($validated['amount_paid'] < $booking->total_price) {
            return response()->json([
                'message' => 'Amount paid is less than total price',
                'required' => $booking->total_price,
                'received' => $validated['amount_paid'],
            ], 400);
        }

        DB::beginTransaction();
        try {
            $paymentData = [
                'booking_id' => $booking->id,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'change' => $validated['change'] ?? 0,
                'reference_number' => $validated['reference_number'] ?? null,
                'staff_id' => auth()->user()->id,
                'status' => 'completed',
            ];

            // Create payment record
            $payment = Payment::create($paymentData);

            // Update booking status
            $booking->update([
                'payment_status' => 'paid',
                'status' => 'confirmed',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Payment processed successfully',
                'payment' => $payment,
                'booking' => $booking->fresh(['payment', 'room', 'user']),
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'message' => 'Payment processing failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function getStaffHandlePaymentHistory(string $id)
    {
        $payment = Payment::where('staff_id', $id)->orderBy('created_at', 'desc')->get();

        return ApiResponse::success(
            'Fetch payment history succesfully',
            $payment
        );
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

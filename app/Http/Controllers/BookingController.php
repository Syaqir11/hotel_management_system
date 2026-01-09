<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\Booking\UpdateRequest;
use App\Http\Requests\Booking\StoreRequest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Enums\BookingStatus;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list(Request $request)
    {
        try {
            $user = Auth::user();

            if (!$user->hasAnyRole(['staff','admin'])) {
                $bookings = Booking::with('room.amenity')
                    ->where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                return ApiResponse::success(
                    'Fetch booking succesfully',
                    $bookings
                );
            }
            $query = $request->query('query');

            $bookings = Booking::query()
                ->when($query . function ($q) use ($query) {
                    $q->where('id', 'like', "%{$query}%")
                        ->orWhere('room_id', "%{$query}%")
                        ->orWhereHas('user', function ($u) use ($query) {
                            $u->where('name', 'like', "%{$query}%");
                        });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return ApiResponse::success(
                'Fetch booking succesfully',
                $bookings
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to created booking'
            );
        }
    }
    public function index()
    {
        return view('booking.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        
        // Forward any preselected room or dates into the form
        return view('booking.form', [
            'room_id' => $request->query('room_id'),
            'check_in_date' => $request->query('check_in_date'),
            'check_out_date' => $request->query('check_out_date'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        try {
            $booking = DB::transaction(function () use ($request) {
                return Booking::create($request->only([
                    'user_id',
                    'room_id',
                    'check_in_date',
                    'check_out_date',
                ]));
            });

            // Redirect to payment page with booking ID
            return redirect()->route('payment.index', ['booking' => $booking->id])
                ->with('success', 'Booking created successfully. Please proceed to payment.');

            return ApiResponse::success(
                'Booking created succesfully',
                $booking
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to created booking'
            );
        }
    }
    public function history(){  //booking history for current logged in user
        $bookings = Auth::user()->booking;
        return view('booking.history',['bookings'=>$bookings]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $booking = Booking::with('user', 'room.amenity')->findOrFail($id);

        return ApiResponse::success(
            "Fetch booking succesfully",
            $booking
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        try {
            $booking = DB::transaction(function () use ($request, $id) {
                $booking = Booking::findOrFail($id);
                $booking->update($request->only([
                    'room_id',
                    'check_in_date',
                    'check_out_date',
                ]));

                return $booking;
            });

            return ApiResponse::success(
                'Booking updated succesfully',
                $booking
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to update booking'
            );
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                Booking::findOrFail($id)->delete();
                return ApiResponse::success(
                    'Booking deleted successfully',
                );
            });
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to delete booking',
            );
        }
    }

    public function cancelBooking(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $booking = Booking::findOrFail($id);
                $booking->status = BookingStatus::CANCELLED->value;
                $booking->save();

                return ApiResponse::success(
                    'Booking canceled successfully',
                );
            });
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to cancel the booking',
            );
        }
    }

    public function checkIn(string $id, Request $request)
    {
        $booking = Booking::findOrFail($id);

        $query = $request->query('check_in');

        if ($booking->check_in_date < $query) {
            return ApiResponse::error(
                'Please checkin in the correct time'
            );
        }

        try {
            DB::transaction(function () use ($booking) {
                $booking->status = BookingStatus::ONGOING->value;
                $booking->save();

                return ApiResponse::success(
                    'Booking status changed to ongoing successfully'
                );
            });
        } catch (\Throwable) {
            return ApiResponse::error(
                'Something wrong when changing the status'
            );
        }
    }

    public function checkOut(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $booking = Booking::findOrFail($id);
                $booking->status = BookingStatus::COMPLETED->value;
                $booking->save();

                return ApiResponse::success(
                    'Booking status changed to complete succesfully'
                );
            });
        } catch (\Throwable) {
            return ApiResponse::error(
                'Something wrong when changin the status'
            );
        }
    }
}

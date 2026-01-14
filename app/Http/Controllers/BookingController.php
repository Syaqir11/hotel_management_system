<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Enums\BookingStatus;
use Carbon\Traits\ToStringFormat;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Booking\StoreRequest;
use App\Http\Requests\Booking\UpdateRequest;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getTotalBooking()
    {
        $bookingCount = Booking::count();

        return ApiResponse::success(
            'Fetch total booking successfully',
            $bookingCount
        );
    }
    public function list(Request $request)
    {
        try {
            
            $user = Auth::user();
            
            if (!$user->hasAnyRole(['staff','admin'])) {
                //buat untuk kalau xde data
                $bookings = Booking::with('room.amenity')
                    ->where('user_id', $user->id)
                
                $bookings = Booking::with(['room.room_type','payment'])->where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
                
                return ApiResponse::success(
                    'Fetch booking succesfully',
                    $bookings
                );
            }
            if ($request->query('from') === 'dashboard') {
                $bookings = Booking::with('room', 'user')
                    ->orderBy('created_at', 'desc')
                    ->limit(7)
                    ->get();

                return ApiResponse::success(
                    'Fetch booking successfully',
                    $bookings
                );
            }
            $query = $request->query('query');

            $bookings = Booking::query()->with('user', 'room')
                ->when($query, function ($q) use ($query) {
                    $q->where('id', 'like', "%{$query}%")
                        ->orWhere('room_id', 'like', "%{$query}%")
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
                'Failed to fetch booking - Controller',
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
        return view('customer.booking.form', [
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
                
                // Create the booking
                $booking = Booking::create($request->only([
                    'user_id',
                    'room_id',
                    'check_in_date',
                    'check_out_date',
                ]));
                
                // Update room status
                $room = Room::findOrFail($request->room_id);
                $room->update(['status' => 'occupied']);

                // Load relationships for response
                return $booking->load(['room.room_type']);
            });

            return ApiResponse::success(
                'Booking created succesfully',
                $booking->only([
                    'user_id',
                    'room_id',
                    'check_in_date',
                    'check_out_date',
                ])
            );

        } catch (\Throwable $e) { 
            return ApiResponse::error(
                'Failed to create booking: '
            );
        }
    }
    public function history(){  //booking history for current logged in user
        $bookings = Auth::user()->booking;
        
        return view('customer.booking.history',['bookings'=>$bookings]);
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

<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Guest;
use App\Models\User;
use App\Enums\BookingStatus;
use Carbon\Traits\ToStringFormat;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Booking\StoreRequest;
use App\Http\Requests\Booking\UpdateRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use SebastianBergmann\CodeCoverage\Report\Xml\Totals;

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

            if (!$user->hasAnyRole(['staff', 'admin'])) {
                $bookings = Booking::with(['room.room_type', 'payment'])
                    ->where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                return ApiResponse::success('Fetch booking successfully', $bookings);
            }

            if ($request->query('from') === 'dashboard') {
                $bookings = Booking::with(['room.room_type', 'user', 'guest'])
                    ->orderBy('created_at', 'desc')
                    ->limit(7)
                    ->get();

                return ApiResponse::success('Fetch booking successfully', $bookings);
            }

            $query = $request->query('query');

            $bookings = Booking::query()
                ->with(['user', 'guest', 'room.room_type'])
                ->when($query, function ($q) use ($query) {
                    $q->where(function ($qq) use ($query) {
                        $qq->where('id', 'like', "%{$query}%")
                            ->orWhere('room_id', 'like', "%{$query}%")
                            ->orWhereHas('user', function ($u) use ($query) {
                                $u->where('name', 'like', "%{$query}%")
                                  ->orWhere('email', 'like', "%{$query}%");
                            })
                            ->orWhereHas('guest', function ($g) use ($query) {
                                $g->where('name', 'like', "%{$query}%")
                                  ->orWhere('email', 'like', "%{$query}%")
                                  ->orWhere('phone_number', 'like', "%{$query}%");
                            });
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return ApiResponse::success('Fetch booking successfully', $bookings);
        } catch (\Throwable $e) {
            return ApiResponse::error('Failed to fetch booking - Controller');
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

                $userId = null;
                $guestId = null;

                $user = User::where('email', $request->email)->first();

                if ($user) {
                    $userId = $user->id;
                } else {
                    $guest = Guest::create($request->only([
                        'name',
                        'email',
                        'phone_number',
                    ]));
                    $guestId = $guest->id;
                }

                $payload = [
                    'user_id' => $userId,
                    'guest_id' => $guestId,
                    'room_id' => $request->room_id,
                    'check_in_date' => $request->check_in_date,
                    'check_out_date' => $request->check_out_date,
                    'occupancy' => $request->occupancy,
                    'status' => 'pending',
                ];

                $booking = Booking::create($payload);

                $booking->room()->update(['status' => 'occupied']);

                return $booking->load(['room.room_type', 'user', 'guest']);
            });

            return ApiResponse::success('Booking created successfully', $booking);
        } catch (\Throwable $e) {
            return ApiResponse::error('Failed to create booking', 500);
        }
    }
    public function history()  //booking history for current logged in user
    {
        $bookings = Auth::user()->booking;

        return view('customer.booking.history', ['bookings' => $bookings]);
    }

    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        $booking = Booking::with(['user', 'guest', 'room.room_type', 'payment'])->findOrFail($id);

        $total_days = Carbon::parse($booking->check_in_date)
            ->diffInDays(Carbon::parse($booking->check_out_date));

        $total_price = $total_days * (float) ($booking->room->price_per_night ?? 0);

        return ApiResponse::success(
            'Fetch booking successfully',
            [
                'booking' => $booking,
                'total_nights' => $total_days,
                'total_price' => $total_price,
            ]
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

    public function update(UpdateRequest $request, $id)
    {
        try {
            $booking = DB::transaction(function () use ($request, $id) {
                $booking = Booking::with(['room', 'user', 'payment'])->findOrFail($id);
                $booking->update($request->only([
                    'room_id',
                    'check_in_date',
                    'check_out_date',
                    'occupancy',
                    'status',
                ]));
                if ($booking->status === 'checked_out') {
                    $booking->room()->update(['status' => 'available']);
                }
                return $booking;
            });
            return ApiResponse::success(
                'Booking updated successfully',
                $booking->fresh(['room', 'user', 'payment'])
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Booking update failed',
            );
        }
    }

    /**
     * Check if a room is available for given dates.
     */


    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $booking = Booking::with(['room', 'payment'])->findOrFail($id);

        if (in_array($booking->status, ['checked_in', 'checked_out'])) {
            return response()->json([
                'message' => 'Cannot delete booking after check-in/check-out',
            ], 422);
        }

        DB::transaction(function () use ($booking) {
            if ($booking->payment) {
                $booking->payment->delete();
            }
            $booking->delete();
        });
        return ApiResponse::error(
            'Booking deleted successfully',
        );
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

    public function detail(Booking $booking){
        abort_if($booking->user_id !== Auth::user()->id, 404);
        return view('customer.booking.detail',compact('booking'));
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

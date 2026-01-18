<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Room::query();

        // Optional: filter by room type if user clicked from room_type page
        if ($request->filled('room_types_id')) {
            $roomTypesId = $request->room_types_id;
            $query->where('room_types_id', $roomTypesId);
        }

        // Filter out rooms that are occupied during the requested date range
        if ($request->filled('check_in_date', 'check_out_date', 'occupancy')) {
            $checkIn = $request->check_in_date;
            $checkOut = $request->check_out_date;
            $occupancy = $request->occupancy;
            // Only exclude rooms with active bookings (not cancelled)
            $query->where('max_occupancy', '>=', $occupancy)->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->where('check_out_date', '>', $checkIn)
                  ->where('check_in_date', '<', $checkOut)
                  ->whereIn('status', ['pending', 'confirmed']); // Only consider active bookings
            });
        }

        $rooms = $query->get();
        return view('customer.room.lists', compact('rooms'));
    }

    public function checkAvailableRooms(Request $request)
    {
        try {
            $validated = $request->validate([
                'check_in_date' => 'required|date|after_or_equal:today',
                'check_out_date' => 'required|date|after:check_in_date',
                'occupancy' => 'nullable|integer|min:1',
                'exclude_booking_id' => 'nullable|integer',
            ]);

            $checkIn = $validated['check_in_date'];
            $checkOut = $validated['check_out_date'];
            $occupancy = $validated['occupancy'] ?? 1;
            $excludeBookingId = $validated['exclude_booking_id'] ?? null;

            $availableRooms = Room::with('room_type')
                ->select('id', 'room_types_id', 'max_occupancy', 'price_per_night')
                ->where('max_occupancy', '>=', $occupancy)
                ->whereDoesntHave('bookings', function ($query) use ($checkIn, $checkOut, $excludeBookingId) {
                    $query
                        ->when($excludeBookingId, function ($q) use ($excludeBookingId) {
                            $q->where('id', '!=', $excludeBookingId);
                        })
                        ->where(function ($q) use ($checkIn, $checkOut) {
                            $q->whereBetween('check_in_date', [$checkIn, $checkOut])
                                ->orWhereBetween('check_out_date', [$checkIn, $checkOut])
                                ->orWhere(function ($overlap) use ($checkIn, $checkOut) {
                                    $overlap->where('check_in_date', '<=', $checkIn)
                                        ->where('check_out_date', '>=', $checkOut);
                                });
                        })
                        ->whereIn('status', ['pending', 'confirmed']);
                })
                ->orderBy('id')
                ->get();


            return ApiResponse::success(
                'Available rooms fetched successfully',
                $availableRooms
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ApiResponse::error(
                'Validation Error'
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to fetch available rooms'
            );
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(Room $rooms)
    {
        return redirect()->route('booking.create', ['room_id' => $rooms]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room $rooms)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room $rooms)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room $rooms)
    {
        //
    }
}

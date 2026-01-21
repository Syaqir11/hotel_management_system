<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use Illuminate\Support\Facades\DB;
use App\Enums\RoomStatus;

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
    public function list(Request $request)
    {
        try {
            $query = $request->query('query');
            $rooms = room::query()
                ->with('room_type')
                ->when($query, function ($q) use ($query) {
                    $q->where(function ($qq) use ($query) {
                        $qq->where('id', 'like', "%{$query}%")
                            ->orWhere('status', 'like', "%{$query}%")
                            ->orWhereHas('room_type', function ($rt) use ($query) {
                                $rt->where('name', 'like', "%{$query}%");
                            });
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return ApiResponse::success(
                'Fetch rooms successfully',
                $rooms,
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to fetch rooms'
            );
        }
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

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'room_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                'room_types_id' => 'required|integer|exists:room_types,id',
                'price_per_night' => 'required|numeric|min:0',
                'max_occupancy' => 'nullable|integer|min:1',
            ]);

            $room = DB::transaction(function () use ($validated) {
                return Room::create([
                    'room_types_id'   => $validated['room_types_id'],
                    'price_per_night' => $validated['price_per_night'],
                    'max_occupancy'   => $validated['max_occupancy'],
                    'status' => RoomStatus::AVAILABLE->value,
                ]);
            });

            return ApiResponse::success('Create room successfully', $room);
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(Room $rooms)
    {
        return redirect()->route('booking.create', ['room_id' => $rooms]);
    }

    public function showRoom(string $id)
    {
        $room = Room::with('room_type', 'bookings')->findOrFail($id);

        return ApiResponse::success(
            'Fetch room succesfully',
            $room
        );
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
    public function update(Request $request, string $id)
    {
        try {
            $validated = $request->validate([
                'room_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
                'room_types_id' => 'required|integer|exists:room_types,id',
                'price_per_night' => 'required|numeric|min:0',
                'max_occupancy' => 'nullable|integer|min:1',
            ]);

            $updatedRoom = DB::transaction(function () use ($validated, $id) {
                $room = Room::findOrFail($id);
                $room->update([
                    'room_types_id'   => $validated['room_types_id'],
                    'price_per_night' => $validated['price_per_night'],
                    'max_occupancy'   => $validated['max_occupancy'],
                    'status' => RoomStatus::AVAILABLE->value,
                ]);
                return $room;
            });

            return ApiResponse::success('Update room successfully', $updatedRoom);
        } catch (\Throwable $e) {
            return ApiResponse::error($e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        try {
            DB::transaction(function () use ($id) {
                return Room::findOrFail($id)->delete();
            });

            return ApiResponse::success(
                'Room deleted successfully',
            );
        } catch (\Throwable $e) {
            return ApiResponse::error(
                'Failed to delete room',
            );
        }
    }
}

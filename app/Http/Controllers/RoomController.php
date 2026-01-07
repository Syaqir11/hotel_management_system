<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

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
        if($request->filled('check_in_date') && $request->filled('check_out_date')){
            $checkIn = $request->check_in_date;
            $checkOut = $request->check_out_date;
            
            // Only exclude rooms with active bookings (not cancelled)
            $query->whereDoesntHave('bookings', function($q) use ($checkIn, $checkOut) {
                $q->where('check_out_date', '>', $checkIn)
                  ->where('check_in_date', '<', $checkOut)
                  ->whereIn('status', ['pending', 'confirmed']); // Only consider active bookings
            });
        }
        
        // Filter out rooms where max_occupancy is less than requested occupancy
        if($request->filled('occupancy')){
            $occupancy = $request->occupancy;
            $query->whereHas('room_type', function ($q) use ($occupancy) {
                $q->where('max_occupancy', '>=', $occupancy);
            });
        }
        
        $rooms = $query->with('room_type')->get();
        return view('room.lists', compact('rooms'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $rooms)
    {
        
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

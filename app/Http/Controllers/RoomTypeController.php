<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Room_type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get all room types that can accommodate the requested occupancy
        $roomTypes = Room_type::with(['amenities'])
            ->when($request->filled('occupancy'), function ($query) use ($request) {
                // Check if ANY room of this type meets the occupancy requirement
                $query->whereHas('room', function ($q) use ($request) {
                    $q->where('max_occupancy', '>=', $request->occupancy);
                });
            })
            ->limit(4)
            ->get();

        // Get one sample room from each room type for displaying price, etc.
        $rooms = collect();
        foreach ($roomTypes as $roomType) {
            // Get the cheapest available room of this type (or first available)
            $sampleRoom = $roomType->room()
                ->when($request->filled('occupancy'), function ($query) use ($request) {
                    $query->where('max_occupancy', '>=', $request->occupancy);
                })
                ->orderBy('price_per_night')
                ->first();
                
            if ($sampleRoom) {
                $rooms->push($sampleRoom);
            }
        }

        return view('customer.room.room_type', [
            'rooms' => $rooms,
            'filters' => $request->only(['check_in_date', 'check_out_date', 'occupancy']),
        ]);
    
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
    public function show(Room_type $room_type)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Room_type $room_type)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Room_type $room_type)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Room_type $room_type)
    {
        //
    }
}

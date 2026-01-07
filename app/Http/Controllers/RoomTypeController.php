<?php

namespace App\Http\Controllers;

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
        $query = Room_type::query()->with(['amenities', 'room']);

        // Filter by occupancy (only room types that can handle requested occupancy)
        if ($request->filled('occupancy','check_in_date','check_out_date')) {
            $occupancy = $request->occupancy;
            
            $query->where('max_occupancy', '>=', $occupancy);
        }

        $room_types = $query->get();
        /*foreach ($room_types as $room_type)
        {
            dd($room_type->amenity);
        }*/
        
        // Pass the original filters so we can keep them in the next step
        return view('room.room_type', [
            'room_types' => $room_types,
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

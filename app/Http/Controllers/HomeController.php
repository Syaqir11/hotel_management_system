<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Room_type;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredRooms = Room::where('is_featured',true)->first();
        $room=Room::where('is_featured',false)->get();
        $bestValueRoom=Room::orderBy('price_per_night')->first();
        $premiumRoom=Room::orderByDesc('max_occupancy')->first()->room;
        
        return view('homepage', compact('featuredRooms','room','bestValueRoom','premiumRoom'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredRooms = Room::where('is_featured',1)->get();
        
        return view('homepage', ['featuredRooms' => $featuredRooms]);
    }
}

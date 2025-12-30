<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Facility;

class HomeController extends Controller
{
    /**
     * Display homepage
     */
    public function index()
    {
        $featuredRooms = Room::available()->take(3)->get();
        $facilities = Facility::active()->take(6)->get();

        return view('home', compact('featuredRooms', 'facilities'));
    }
}

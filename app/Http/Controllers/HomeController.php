<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredHotels = Hotel::where('is_banned', false)
            ->with('rooms')
            ->where('star_rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        $recentHotels = Hotel::where('is_banned', false)
            ->with('rooms')
            ->latest()
            ->take(6)
            ->get();

        $totalHotels = Hotel::where('is_banned', false)->count();
        $totalRooms = Room::whereHas('hotel', function($query) {
            $query->where('is_banned', false);
        })->where('status', 'available')->count();

        return view('home', compact('featuredHotels', 'recentHotels', 'totalHotels', 'totalRooms'));
    }

    public function hotels()
    {
        $hotels = Hotel::where('is_banned', false)
            ->with('rooms')
            ->latest()
            ->paginate(12);

        return view('hotels.index', compact('hotels'));
    }

    public function showHotel($id)
    {
        $hotel = Hotel::where('is_banned', false)
            ->with('rooms')
            ->findOrFail($id);

        return view('hotels.show', compact('hotel'));
    }

    public function showRoom($hotelId, $roomId)
    {
        $hotel = Hotel::where('is_banned', false)->findOrFail($hotelId);
        $room = Room::where('hotel_id', $hotelId)->findOrFail($roomId);

        return view('rooms.show', compact('hotel', 'room'));
    }
}


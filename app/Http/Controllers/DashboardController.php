<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
  {
    $totalRooms = Room::count();
    $activeBookings = Booking::whereIn('status', ['pending', 'confirmed', 'checked_in'])->count();
    $availableRooms = Room::where('status', 'available')->count();

    return view('dashboard', compact('totalRooms', 'activeBookings', 'availableRooms'));
  }
}

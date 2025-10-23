<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
  public function index()
  {
    $bookings = Booking::with('room.roomType')->get();
    return view('bookings.index', compact('bookings'));
  }

  public function create()
  {
    $rooms = Room::where('status', 'available')->get();
    return view('bookings.create', compact('rooms'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'guest_name' => 'required|string|max:100',
      'guest_email' => 'required|email',
      'guest_phone' => 'required|string|max:20',
      'room_id' => 'required|exists:rooms,id',
      'check_in' => 'required|date|after_or_equal:today',
      'check_out' => 'required|date|after:check_in',
      'total_amount' => 'required|numeric|min:0',
      'status' => 'required|in:pending,confirmed,checked_in,checked_out'
    ]);

    Booking::create($request->all());

    if ($request->status == 'checked_in') {
      Room::where('id', $request->room_id)->update(['status' => 'occupied']);
    }

    return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil ditambahkan!');
  }

  public function show(Booking $booking)
  {
    return view('bookings.show', compact('booking'));
  }

  public function edit(Booking $booking)
  {
    $rooms = Room::all();
    return view('bookings.edit', compact('booking', 'rooms'));
  }

  public function update(Request $request, Booking $booking)
  {
    $request->validate([
      'guest_name' => 'required|string|max:100',
      'guest_email' => 'required|email',
      'guest_phone' => 'required|string|max:20',
      'room_id' => 'required|exists:rooms,id',
      'check_in' => 'required|date',
      'check_out' => 'required|date|after:check_in',
      'total_amount' => 'required|numeric|min:0',
      'status' => 'required|in:pending,confirmed,checked_in,checked_out'
    ]);

    $oldRoomId = $booking->room_id;
    $oldStatus = $booking->status;

    $booking->update($request->all());

    if ($request->status == 'checked_in') {
      Room::where('id', $request->room_id)->update(['status' => 'occupied']);
    } elseif ($oldStatus == 'checked_in' && $request->status != 'checked_in') {
      Room::where('id', $oldRoomId)->update(['status' => 'available']);
    }

    return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil diupdate!');
  }

  public function destroy(Booking $booking)
  {
    $booking->delete();
    return redirect()->route('bookings.index')->with('success', 'Pemesanan berhasil dihapus!');
  }
}

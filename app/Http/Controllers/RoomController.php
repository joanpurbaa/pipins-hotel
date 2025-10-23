<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
  public function index()
  {
    $rooms = Room::with('roomType')->get();
    return view('rooms.index', compact('rooms'));
  }

  public function create()
  {
    $roomTypes = RoomType::all();
    return view('rooms.create', compact('roomTypes'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'room_number' => 'required|string|unique:rooms,room_number',
      'room_type_id' => 'required|exists:room_types,id',
      'price_per_night' => 'required|numeric|min:0',
      'description' => 'required|string',
      'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
      'status' => 'required|in:available,occupied,maintenance'
    ]);

    $photoPath = $request->file('photo')->store('room-photos', 'public');

    Room::create([
      'room_number' => $request->room_number,
      'room_type_id' => $request->room_type_id,
      'price_per_night' => $request->price_per_night,
      'description' => $request->description,
      'photo' => $photoPath,
      'status' => $request->status
    ]);

    return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan!');
  }

  public function edit(Room $room)
  {
    $roomTypes = RoomType::all();
    return view('rooms.edit', compact('room', 'roomTypes'));
  }

  public function update(Request $request, Room $room)
  {
    $request->validate([
      'room_number' => 'required|string|unique:rooms,room_number,' . $room->id,
      'room_type_id' => 'required|exists:room_types,id',
      'price_per_night' => 'required|numeric|min:0',
      'description' => 'required|string',
      'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
      'status' => 'required|in:available,occupied,maintenance'
    ]);

    $data = $request->except('photo');

    if ($request->hasFile('photo')) {
      Storage::disk('public')->delete($room->photo);
      $data['photo'] = $request->file('photo')->store('room-photos', 'public');
    }

    $room->update($data);

    return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diupdate!');
  }

  public function destroy(Room $room)
  {
    Storage::disk('public')->delete($room->photo);
    $room->delete();

    return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus!');
  }
}

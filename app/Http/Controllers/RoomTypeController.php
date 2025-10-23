<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
  public function index()
  {
    $roomTypes = RoomType::all();
    return view('room-types.index', compact('roomTypes'));
  }

  public function create()
  {
    return view('room-types.create');
  }

  public function store(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:100',
      'facilities' => 'required|string'
    ]);

    RoomType::create($request->all());

    return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil ditambahkan!');
  }

  public function edit(RoomType $roomType)
  {
    return view('room-types.edit', compact('roomType'));
  }

  public function update(Request $request, RoomType $roomType)
  {
    $request->validate([
      'name' => 'required|string|max:100',
      'facilities' => 'required|string'
    ]);

    $roomType->update($request->all());

    return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil diupdate!');
  }

  public function destroy(RoomType $roomType)
  {
    $roomType->delete();
    return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil dihapus!');
  }
}

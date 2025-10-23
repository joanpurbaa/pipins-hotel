@extends('layouts.app')

@section('content')
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Kamar</h1>

    <div class="bg-white rounded-lg shadow p-6">
      <form action="{{ route('rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="room_number" class="block text-sm font-medium text-gray-700">Nomor Kamar</label>
            <input type="text" name="room_number" id="room_number" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('room_number', $room->room_number) }}">
          </div>

          <div>
            <label for="room_type_id" class="block text-sm font-medium text-gray-700">Tipe Kamar</label>
            <select name="room_type_id" id="room_type_id" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
              <option value="">Pilih Tipe Kamar</option>
              @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}"
                  {{ old('room_type_id', $room->room_type_id) == $roomType->id ? 'selected' : '' }}>
                  {{ $roomType->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="mb-4">
          <label for="price_per_night" class="block text-sm font-medium text-gray-700">Harga per Malam</label>
          <input type="number" name="price_per_night" id="price_per_night" required min="0"
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
            value="{{ old('price_per_night', $room->price_per_night) }}">
        </div>

        <div class="mb-4">
          <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
          <textarea name="description" id="description" rows="3" required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">{{ old('description', $room->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="photo" class="block text-sm font-medium text-gray-700">Foto Kamar</label>
            <input type="file" name="photo" id="photo" accept="image/*"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
            @if ($room->photo)
              <div class="mt-2">
                <p class="text-sm text-gray-600">Foto saat ini:</p>
                <img src="{{ asset('storage/' . $room->photo) }}" alt="Current Photo"
                  class="w-32 h-32 object-cover rounded mt-2">
              </div>
            @endif
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
              <option value="available" {{ old('status', $room->status) == 'available' ? 'selected' : '' }}>Tersedia
              </option>
              <option value="occupied" {{ old('status', $room->status) == 'occupied' ? 'selected' : '' }}>Ditempati
              </option>
              <option value="maintenance" {{ old('status', $room->status) == 'maintenance' ? 'selected' : '' }}>
                Maintenance</option>
            </select>
          </div>
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
            Update Kamar
          </button>
          <a href="{{ route('rooms.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection

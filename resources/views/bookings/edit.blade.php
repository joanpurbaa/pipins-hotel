@extends('layouts.app')

@section('content')
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Pemesanan</h1>

    <div class="bg-white rounded-lg shadow p-6">
      <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="guest_name" class="block text-sm font-medium text-gray-700">Nama Tamu</label>
            <input type="text" name="guest_name" id="guest_name" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('guest_name', $booking->guest_name) }}">
          </div>

          <div>
            <label for="guest_email" class="block text-sm font-medium text-gray-700">Email Tamu</label>
            <input type="email" name="guest_email" id="guest_email" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('guest_email', $booking->guest_email) }}">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="guest_phone" class="block text-sm font-medium text-gray-700">Telepon Tamu</label>
            <input type="text" name="guest_phone" id="guest_phone" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('guest_phone', $booking->guest_phone) }}">
          </div>

          <div>
            <label for="room_id" class="block text-sm font-medium text-gray-700">Kamar</label>
            <select name="room_id" id="room_id" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
              <option value="">Pilih Kamar</option>
              @foreach ($rooms as $room)
                <option value="{{ $room->id }}"
                  {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                  {{ $room->room_number }} - {{ $room->roomType->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="check_in" class="block text-sm font-medium text-gray-700">Check-in</label>
            <input type="date" name="check_in" id="check_in" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('check_in', $booking->check_in->format('Y-m-d')) }}">
          </div>

          <div>
            <label for="check_out" class="block text-sm font-medium text-gray-700">Check-out</label>
            <input type="date" name="check_out" id="check_out" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('check_out', $booking->check_out->format('Y-m-d')) }}">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label for="total_amount" class="block text-sm font-medium text-gray-700">Total Amount</label>
            <input type="number" name="total_amount" id="total_amount" required min="0" step="0.01"
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2"
              value="{{ old('total_amount', $booking->total_amount) }}">
          </div>

          <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status" required
              class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
              <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending
              </option>
              <option value="confirmed" {{ old('status', $booking->status) == 'confirmed' ? 'selected' : '' }}>Confirmed
              </option>
              <option value="checked_in" {{ old('status', $booking->status) == 'checked_in' ? 'selected' : '' }}>Checked
                In</option>
              <option value="checked_out" {{ old('status', $booking->status) == 'checked_out' ? 'selected' : '' }}>
                Checked Out</option>
            </select>
          </div>
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
            Update Pemesanan
          </button>
          <a href="{{ route('bookings.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection

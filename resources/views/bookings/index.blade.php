@extends('layouts.app')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Pemesanan</h1>
    <a href="{{ route('bookings.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
      + Tambah Pemesanan
    </a>
  </div>

  <div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Tamu</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-in</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-out</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($bookings as $booking)
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="font-semibold">{{ $booking->guest_name }}</div>
              <div class="text-sm text-gray-500">{{ $booking->guest_email }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="font-semibold">{{ $booking->room->room_number }}</div>
              <div class="text-sm text-gray-500">{{ $booking->room->roomType->name }}</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->check_in->format('d M Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ $booking->check_out->format('d M Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if ($booking->status == 'pending')
                <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs">Pending</span>
              @elseif($booking->status == 'confirmed')
                <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs">Confirmed</span>
              @elseif($booking->status == 'checked_in')
                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">Checked In</span>
              @else
                <span class="bg-gray-100 text-gray-800 py-1 px-3 rounded-full text-xs">Checked Out</span>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap space-x-2">
              <a href="{{ route('bookings.edit', $booking->id) }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm">
                Edit
              </a>
              <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm"
                  onclick="return confirm('Hapus pemesanan?')">
                  Hapus
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endsection

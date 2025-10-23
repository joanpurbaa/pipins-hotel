@extends('layouts.app')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Kamar</h1>
    <a href="{{ route('rooms.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
      + Tambah Kamar
    </a>
  </div>

  <div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nomor Kamar</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe Kamar</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga/Malam</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($rooms as $room)
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <img src="{{ asset('storage/' . $room->photo) }}" alt="Room Photo" class="w-16 h-16 object-cover rounded">
            </td>
            <td class="px-6 py-4 whitespace-nowrap font-semibold">{{ $room->room_number }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ $room->roomType->name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if ($room->status == 'available')
                <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs">Tersedia</span>
              @elseif($room->status == 'occupied')
                <span class="bg-red-100 text-red-800 py-1 px-3 rounded-full text-xs">Ditempati</span>
              @else
                <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs">Maintenance</span>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap space-x-2">
              <a href="{{ route('rooms.edit', $room->id) }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm">
                Edit
              </a>
              <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm"
                  onclick="return confirm('Hapus kamar?')">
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

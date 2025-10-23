@extends('layouts.app')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Manajemen Tipe Kamar</h1>
    <a href="{{ route('room-types.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
      + Tambah Tipe Kamar
    </a>
  </div>

  <div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Tipe</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fasilitas</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($roomTypes as $roomType)
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ $roomType->name }}</td>
            <td class="px-6 py-4">{{ $roomType->facilities }}</td>
            <td class="px-6 py-4 whitespace-nowrap space-x-2">
              <a href="{{ route('room-types.edit', $roomType->id) }}"
                class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm">
                Edit
              </a>
              <form action="{{ route('room-types.destroy', $roomType->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-sm"
                  onclick="return confirm('Hapus tipe kamar?')">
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

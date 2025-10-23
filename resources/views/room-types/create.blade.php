@extends('layouts.app')

@section('content')
  <div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Tambah Tipe Kamar Baru</h1>

    <div class="bg-white rounded-lg shadow p-6">
      <form action="{{ route('room-types.store') }}" method="POST">
        @csrf

        <div class="mb-4">
          <label for="name" class="block text-sm font-medium text-gray-700">Nama Tipe Kamar</label>
          <input type="text" name="name" id="name" required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" value="{{ old('name') }}">
        </div>

        <div class="mb-4">
          <label for="facilities" class="block text-sm font-medium text-gray-700">Fasilitas</label>
          <textarea name="facilities" id="facilities" rows="4" required
            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">{{ old('facilities') }}</textarea>
        </div>

        <div class="flex space-x-4">
          <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded">
            Simpan
          </button>
          <a href="{{ route('room-types.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded">
            Batal
          </a>
        </div>
      </form>
    </div>
  </div>
@endsection

@extends('layouts.app')

@section('content')
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600">Selamat datang di sistem manajemen Pipins Hotel</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
      <h3 class="text-lg font-semibold text-gray-700">Total Kamar</h3>
      <p class="text-3xl font-bold text-blue-600">{{ $totalRooms }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
      <h3 class="text-lg font-semibold text-gray-700">Pemesanan Aktif</h3>
      <p class="text-3xl font-bold text-green-600">{{ $activeBookings }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
      <h3 class="text-lg font-semibold text-gray-700">Kamar Tersedia</h3>
      <p class="text-3xl font-bold text-orange-600">{{ $availableRooms }}</p>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Akses Cepat</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <a href="{{ route('room-types.create') }}"
        class="bg-blue-500 hover:bg-blue-600 text-white py-3 px-4 rounded text-center">
        + Tipe Kamar
      </a>
      <a href="{{ route('rooms.create') }}"
        class="bg-green-500 hover:bg-green-600 text-white py-3 px-4 rounded text-center">
        + Kamar
      </a>
      <a href="{{ route('bookings.create') }}"
        class="bg-orange-500 hover:bg-orange-600 text-white py-3 px-4 rounded text-center">
        + Pemesanan
      </a>
      <a href="{{ route('reports.index') }}"
        class="bg-purple-500 hover:bg-purple-600 text-white py-3 px-4 rounded text-center">
        📊 Laporan
      </a>
    </div>
  </div>
@endsection

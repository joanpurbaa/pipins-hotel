@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Laporan Pemesanan</h1>
    <div class="space-x-2">
        <a href="{{ route('reports.download-pdf') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white py-3 px-6 rounded-lg flex items-center shadow-md transition duration-300">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Download PDF Report
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-600">Total Pemesanan</div>
        <div class="text-2xl font-bold text-blue-600">{{ $bookings->count() }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-600">Pending</div>
        <div class="text-2xl font-bold text-yellow-600">{{ $bookings->where('status', 'pending')->count() }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-600">Checked In</div>
        <div class="text-2xl font-bold text-green-600">{{ $bookings->where('status', 'checked_in')->count() }}</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4">
        <div class="text-sm text-gray-600">Total Revenue</div>
        <div class="text-2xl font-bold text-purple-600">Rp {{ number_format($bookings->sum('total_amount'), 0, ',', '.') }}</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="p-4 bg-gray-50 border-b">
        <p class="text-gray-600">
            <strong>Total Data:</strong> {{ $bookings->count() }} pemesanan | 
            <strong>Period:</strong> {{ date('d F Y') }}
        </p>
    </div>
    
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tamu</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-in</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check-out</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($bookings as $booking)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    <div class="font-semibold text-gray-900">{{ $booking->guest_name }}</div>
                    <div class="text-sm text-gray-500">{{ $booking->guest_email }}</div>
                    <div class="text-sm text-gray-500">{{ $booking->guest_phone }}</div>
                </td>
                <td class="px-4 py-3">
                    <div class="font-semibold">Kamar {{ $booking->room->room_number }}</div>
                    <div class="text-sm text-gray-500">{{ $booking->room->roomType->name }}</div>
                    <div class="text-xs text-gray-400">Rp {{ number_format($booking->room->price_per_night, 0, ',', '.') }}/malam</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $booking->check_in->format('d M Y') }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-sm">{{ $booking->check_out->format('d M Y') }}</td>
                <td class="px-4 py-3 whitespace-nowrap font-semibold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    @if($booking->status == 'pending')
                        <span class="bg-yellow-100 text-yellow-800 py-1 px-3 rounded-full text-xs font-medium">Pending</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="bg-blue-100 text-blue-800 py-1 px-3 rounded-full text-xs font-medium">Confirmed</span>
                    @elseif($booking->status == 'checked_in')
                        <span class="bg-green-100 text-green-800 py-1 px-3 rounded-full text-xs font-medium">Checked In</span>
                    @else
                        <span class="bg-gray-100 text-gray-800 py-1 px-3 rounded-full text-xs font-medium">Checked Out</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                    <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="mt-2">Belum ada data pemesanan</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(session('success'))
<div class="fixed bottom-4 right-4 bg-green-500 text-white p-4 rounded-lg shadow-lg">
    ✅ {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="fixed bottom-4 right-4 bg-red-500 text-white p-4 rounded-lg shadow-lg">
    ❌ {{ session('error') }}
</div>
@endif
@endsection
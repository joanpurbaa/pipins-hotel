<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pipins Hotel Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
  <nav class="bg-blue-600 text-white shadow-lg">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center py-4">
        <a href="{{ url('/') }}" class="text-2xl font-bold">🏨 Pipins Hotel</a>
        <div class="space-x-4">
          <a href="{{ url('/') }}" class="hover:text-blue-200">Dashboard</a>
          <a href="{{ route('room-types.index') }}" class="hover:text-blue-200">Tipe Kamar</a>
          <a href="{{ route('rooms.index') }}" class="hover:text-blue-200">Kamar</a>
          <a href="{{ route('bookings.index') }}" class="hover:text-blue-200">Pemesanan</a>
          <a href="{{ route('reports.index') }}" class="hover:text-blue-200">Laporan</a>
        </div>
      </div>
    </div>
  </nav>

  <main class="container mx-auto px-4 py-8">
    @if (session('success'))
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="fixed bottom-0 w-full bg-gray-800 text-white py-4 mt-8">
    <div class="container mx-auto px-4 text-center">
      &copy; 2024 Pipins Hotel Management System
    </div>
  </footer>
</body>

</html>

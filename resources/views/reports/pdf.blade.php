<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Laporan Pemesanan - Pipins Hotel</title>
  <style>
    body {
      font-family: 'DejaVu Sans', Arial, sans-serif;
      font-size: 12px;
      line-height: 1.4;
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #4a5568;
      padding-bottom: 15px;
    }

    .header h1 {
      color: #2d3748;
      margin: 0;
      font-size: 24px;
    }

    .header .subtitle {
      color: #718096;
      margin: 5px 0;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 10px;
    }

    th,
    td {
      border: 1px solid #cbd5e0;
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #4a5568;
      color: white;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: #f7fafc;
    }

    .footer {
      margin-top: 20px;
      text-align: center;
      color: #718096;
      font-size: 10px;
      border-top: 1px solid #e2e8f0;
      padding-top: 10px;
    }

    .status-pending {
      background-color: #fef3c7;
      color: #92400e;
      padding: 2px 6px;
      border-radius: 4px;
    }

    .status-confirmed {
      background-color: #dbeafe;
      color: #1e40af;
      padding: 2px 6px;
      border-radius: 4px;
    }

    .status-checked_in {
      background-color: #d1fae5;
      color: #065f46;
      padding: 2px 6px;
      border-radius: 4px;
    }

    .status-checked_out {
      background-color: #f3f4f6;
      color: #374151;
      padding: 2px 6px;
      border-radius: 4px;
    }

    .summary {
      background-color: #edf2f7;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
    }
  </style>
</head>

<body>
  <div class="header">
    <h1>PIPINS HOTEL</h1>
    <div class="subtitle">Laporan Data Pemesanan</div>
    <div class="subtitle">Periode: {{ date('d F Y') }}</div>
  </div>

  <div class="summary">
    <strong>Total Pemesanan:</strong> {{ $bookings->count() }} |
    <strong>Total Revenue:</strong> Rp {{ number_format($bookings->sum('total_amount'), 0, ',', '.') }}
  </div>

  <table>
    <thead>
      <tr>
        <th width="5%">No</th>
        <th width="20%">Tamu</th>
        <th width="15%">Kamar</th>
        <th width="10%">Check-in</th>
        <th width="10%">Check-out</th>
        <th width="15%">Total</th>
        <th width="10%">Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($bookings as $booking)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>
            <strong>{{ $booking->guest_name }}</strong><br>
            <small>{{ $booking->guest_email }}</small><br>
            <small>{{ $booking->guest_phone }}</small>
          </td>
          <td>
            <strong>Kamar {{ $booking->room->room_number }}</strong><br>
            <small>{{ $booking->room->roomType->name }}</small>
          </td>
          <td>{{ $booking->check_in->format('d/m/Y') }}</td>
          <td>{{ $booking->check_out->format('d/m/Y') }}</td>
          <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
          <td>
            @if ($booking->status == 'pending')
              <span class="status-pending">Pending</span>
            @elseif($booking->status == 'confirmed')
              <span class="status-confirmed">Confirmed</span>
            @elseif($booking->status == 'checked_in')
              <span class="status-checked_in">Checked In</span>
            @else
              <span class="status-checked_out">Checked Out</span>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  @if ($bookings->count() > 0)
    <div style="margin-top: 15px; padding: 10px; background-color: #f0fff4; border-radius: 5px;">
      <strong>Summary:</strong><br>
      - Pending: {{ $bookings->where('status', 'pending')->count() }}<br>
      - Confirmed: {{ $bookings->where('status', 'confirmed')->count() }}<br>
      - Checked In: {{ $bookings->where('status', 'checked_in')->count() }}<br>
      - Checked Out: {{ $bookings->where('status', 'checked_out')->count() }}
    </div>
  @endif

  <div class="footer">
    <p>Dicetak oleh: Sistem Pipins Hotel | Tanggal: {{ date('d F Y H:i:s') }}</p>
    <p>Jl. Contoh No. 123, Bandung | Telp: (022) 123-4567</p>
  </div>
</body>

</html>

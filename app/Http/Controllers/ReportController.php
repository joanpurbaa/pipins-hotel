<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
  public function index()
  {
    $bookings = Booking::with('room.roomType')->get();
    return view('reports.index', compact('bookings'));
  }

  public function downloadPdf()
  {
    $bookings = Booking::with('room.roomType')->get();

    $pdf = Pdf::loadView('reports.pdf', compact('bookings'));
    return $pdf->download('laporan-pemesanan-pipins-hotel-' . date('Y-m-d') . '.pdf');
  }

  public function downloadExcel()
  {
    return redirect()->route('reports.index')->with('error', 'Fitur Excel sedang dalam pengembangan.');
  }
}

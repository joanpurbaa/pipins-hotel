<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
  use HasFactory;

  protected $fillable = [
    'guest_name',
    'guest_email',
    'guest_phone',
    'room_id',
    'check_in',
    'check_out',
    'total_amount',
    'status'
  ];

  protected $casts = [
    'check_in' => 'date',
    'check_out' => 'date',
  ];

  public function room()
  {
    return $this->belongsTo(Room::class);
  }
}

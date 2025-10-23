<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
  public function run()
  {
    $roomTypeStandard = RoomType::where('name', 'Standard')->first();
    $roomTypeDeluxe = RoomType::where('name', 'Deluxe')->first();
    $roomTypeSuite = RoomType::where('name', 'Suite')->first();

    $rooms = [
      [
        'room_number' => '101',
        'room_type_id' => $roomTypeStandard->id,
        'price_per_night' => 300000,
        'description' => 'Kamar standar nyaman dengan view taman',
        'photo' => 'room-photos/default-room.jpg',
        'status' => 'available'
      ],
      [
        'room_number' => '102',
        'room_type_id' => $roomTypeStandard->id,
        'price_per_night' => 300000,
        'description' => 'Kamar standar dengan fasilitas lengkap',
        'photo' => 'room-photos/default-room.jpg',
        'status' => 'available'
      ],

      [
        'room_number' => '201',
        'room_type_id' => $roomTypeDeluxe->id,
        'price_per_night' => 500000,
        'description' => 'Kamar deluxe dengan view kota',
        'photo' => 'room-photos/default-room.jpg',
        'status' => 'available'
      ],
      [
        'room_number' => '202',
        'room_type_id' => $roomTypeDeluxe->id,
        'price_per_night' => 500000,
        'description' => 'Kamar deluxe dengan balkon',
        'photo' => 'room-photos/default-room.jpg',
        'status' => 'occupied'
      ],

      [
        'room_number' => '301',
        'room_type_id' => $roomTypeSuite->id,
        'price_per_night' => 800000,
        'description' => 'Suite room mewah dengan living area',
        'photo' => 'room-photos/default-room.jpg',
        'status' => 'available'
      ]
    ];

    foreach ($rooms as $room) {
      Room::create($room);
    }

    $this->command->info('Rooms seeded successfully!');
  }
}

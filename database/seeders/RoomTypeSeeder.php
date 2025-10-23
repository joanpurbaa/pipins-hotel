<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
  public function run()
  {
    $roomTypes = [
      [
        'name' => 'Standard',
        'facilities' => 'AC, TV, Kamar Mandi Dalam, Free WiFi'
      ],
      [
        'name' => 'Deluxe',
        'facilities' => 'AC, TV LED 32", Mini Bar, Kamar Mandi Luas, Free WiFi'
      ],
      [
        'name' => 'Suite',
        'facilities' => 'AC, TV LED 42", Living Room, Kitchenette, Bath Tub, Free WiFi'
      ]
    ];

    foreach ($roomTypes as $roomType) {
      RoomType::create($roomType);
    }

    $this->command->info('Room types seeded successfully!');
  }
}

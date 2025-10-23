<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('bookings', function (Blueprint $table) {
      $table->id();
      $table->string('guest_name');
      $table->string('guest_email');
      $table->string('guest_phone');
      $table->foreignId('room_id')->constrained()->onDelete('cascade');
      $table->date('check_in');
      $table->date('check_out');
      $table->decimal('total_amount', 10, 2);
      $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out'])->default('pending');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('bookings');
  }
}

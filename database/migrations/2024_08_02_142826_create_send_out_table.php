<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSendOutTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('send_out', function (Blueprint $table) {
      $table->id();
      $table->double('total_mmbtu')->nullable();
      $table->double('total_m3')->nullable();
      $table->double('pgn_mmbtu')->nullable();
      $table->double('pgn_m3')->nullable();
      $table->double('pln_mmbtu')->nullable();
      $table->double('pln_m3')->nullable();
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
    Schema::dropIfExists('send_out');
  }
}

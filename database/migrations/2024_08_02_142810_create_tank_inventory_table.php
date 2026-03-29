<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTankInventoryTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('tank_inventory', function (Blueprint $table) {
      $table->id();
      $table->double('total_m3')->nullable();
      $table->double('total_mmbtu')->nullable();
      $table->double('liquid_m3_ct1')->nullable();
      $table->double('liquid_m3_ct2')->nullable();
      $table->double('liquid_m3_ct3')->nullable();
      $table->double('liquid_m3_ct4')->nullable();
      $table->double('pgn_m3')->nullable();
      $table->double('pgn_mmbtu')->nullable();
      $table->double('pln_m3')->nullable();
      $table->double('pln_mmbtu')->nullable();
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
    Schema::dropIfExists('tank_inventory');
  }
}

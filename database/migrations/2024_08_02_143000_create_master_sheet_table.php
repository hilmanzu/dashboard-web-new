<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterSheetTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('master_sheet', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('tank_inventory_id');
      $table->unsignedBigInteger('linepack_id');
      $table->unsignedBigInteger('send_out_id');
      $table->unsignedBigInteger('bog_id');
      $table->unsignedBigInteger('uag_id');
      $table->date('date');
      $table->timestamps();

      $table->foreign('tank_inventory_id')->references('id')->on('tank_inventory');
      $table->foreign('linepack_id')->references('id')->on('linepack');
      $table->foreign('send_out_id')->references('id')->on('send_out');
      $table->foreign('bog_id')->references('id')->on('bog');
      $table->foreign('uag_id')->references('id')->on('uag');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('master_sheet');
  }
}

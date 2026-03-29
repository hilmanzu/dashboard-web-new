<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBogTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('bog', function (Blueprint $table) {
      $table->id();
      $table->double('total_mmbtu')->nullable();
      $table->double('total_m3')->nullable();
      $table->double('total_percentage')->nullable();
      $table->double('pgn_mmbtu')->nullable();
      $table->double('pgn_m3')->nullable();
      $table->double('pgn_percentage')->nullable();
      $table->double('pln_mmbtu')->nullable();
      $table->double('pln_m3')->nullable();
      $table->double('pln_percentage')->nullable();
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
    Schema::dropIfExists('bog');
  }
}

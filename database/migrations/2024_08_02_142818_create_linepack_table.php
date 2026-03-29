<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLinepackTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('linepack', function (Blueprint $table) {
      $table->id();
      $table->double('total_mmbtu')->nullable();
      $table->double('pgn_mmbtu')->nullable();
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
    Schema::dropIfExists('linepack');
  }
}

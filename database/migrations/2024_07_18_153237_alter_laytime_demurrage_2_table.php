<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLaytimeDemurrage2Table extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('laytime_demurrage', function (Blueprint $table) {
      $table->unsignedBigInteger('laytime_formula_id')->nullable();
      $table->foreign('laytime_formula_id')->references('id')->on('laytime_formula');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('laytime_demurrage', function (Blueprint $table) {
      $table->dropForeign('laytime_demurrage_laytime_formula_id_foreign');
      $table->dropColumn('laytime_formula_id');
    });
  }
}

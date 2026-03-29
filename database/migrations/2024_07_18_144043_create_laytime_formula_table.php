<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaytimeFormulaTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('laytime_formula', function (Blueprint $table) {
      $table->id();
      $table->string('formula_name')->nullable();
      $table->string('start_column_name_start')->nullable();
      $table->string('start_column_name_end')->nullable();
      $table->string('end_column_name_start')->nullable();
      $table->string('end_column_name_end')->nullable();
      $table->string('formula')->nullable();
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
    Schema::dropIfExists('laytime_formula');
  }
}

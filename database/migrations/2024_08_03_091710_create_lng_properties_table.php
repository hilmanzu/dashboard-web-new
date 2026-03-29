<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLngPropertiesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('lng_properties', function (Blueprint $table) {
      $table->id();
      $table->date('start_date')->nullable();
      $table->date('end_date')->nullable();
      $table->string('publisher')->nullable();
      $table->string('lng_source')->nullable();
      $table->double('mix_properties_caloric_value')->nullable();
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
    Schema::dropIfExists('lng_properties');
  }
}

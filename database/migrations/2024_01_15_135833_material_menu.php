<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MaterialMenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::create('material_menu', function (Blueprint $table) {
        $table->id();
        $table->string('material_name');
        $table->string('category');
        $table->string('material_specification')->nullable();
        $table->string('brand')->nullable();
        $table->string('vendor')->nullable();
        $table->string('material_code')->nullable();
        $table->string('unit')->nullable();
        $table->string('currency',3);
        $table->unsignedDecimal('material_price',65,3)->nullable();
        $table->date('quotation_date');
        $table->string('document');
        $table->timestamps('');

    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::dropIfExists('material_menu');
    }
}

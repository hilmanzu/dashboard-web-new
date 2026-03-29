<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeLngNominatedColumnOnLngSupplyProjectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lng_supply_projections', function (Blueprint $table) {
            $table->bigInteger('lng_nominated')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('lng_supply_projections', function (Blueprint $table) {
            $table->integer('lng_nominated')->change();
        });
    }
}

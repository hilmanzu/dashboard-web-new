<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SetNullableAdministrationStatusInLngSupplyProjectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lng_supply_projections', function (Blueprint $table) {
            $table->date('est_departure')->change();
            $table->date('est_arrival')->change();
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
            $table->datetime('est_departure')->change();
            $table->datetime('est_arrival')->change();
        });
    }
}

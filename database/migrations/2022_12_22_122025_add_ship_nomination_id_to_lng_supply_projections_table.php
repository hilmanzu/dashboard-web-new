<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddShipNominationIdToLngSupplyProjectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lng_supply_projections', function (Blueprint $table) {
            $table->foreignId('ship_nomination_id')->nullable()->constrained('ship_nominations');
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
            $table->dropColumn('ship_nomination_id');
        });
    }
}

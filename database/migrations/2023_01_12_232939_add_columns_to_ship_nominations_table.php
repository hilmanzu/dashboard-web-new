<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToShipNominationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ship_nominations', function (Blueprint $table) {
            $table->string('signatory_name')->nullable();
            $table->string('signatory_position')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ship_nominations', function (Blueprint $table) {
            $table->dropColumn('signatory_name');
            $table->dropColumn('signatory_position');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLaytimeDemurrageIdToShipNominationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ship_nominations', function (Blueprint $table) {
            $table->foreignId('laytime_demurrage_id')->nullable()->constrained('laytime_demurrage');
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
            $table->dropColumn('laytime_demurrage_id');
        });
    }
}

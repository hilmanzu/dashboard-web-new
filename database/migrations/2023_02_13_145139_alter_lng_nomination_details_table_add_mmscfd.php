<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLngNominationDetailsTableAddMmscfd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        Schema::table('lng_nomination_details', function (Blueprint $table) {
            $table->double('tua_mmscfd')->default(0);
            $table->double('pgn_mmscfd')->default(0);
            $table->double('total_mmscfd')->default(0);
            $table->double('availability_mmscfd')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}

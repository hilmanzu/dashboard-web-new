<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsDemurrageToLaytimeDemurrageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('laytime_demurrage', function (Blueprint $table) {
            $table->boolean('is_demurrage')->nullable();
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
            $table->dropColumn('is_demurrage');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsOnLaytimeDemurrageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('laytime_demurrage', function (Blueprint $table) {
            $table->string('cargo_number')->nullable();
            $table->string('cargo_owner')->nullable();
            $table->string('lng_carrier')->nullable();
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
            $table->dropColumn('cargo_number');
            $table->dropColumn('cargo_owner');
            $table->dropColumn('lng_carrier');
        });
    }
}

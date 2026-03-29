<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->string('origin_id')->nullable();
            $table->integer('level')->nullable();
            $table->string('code')->nullable();
            $table->string('direct_supervisor')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropColumn('origin_id');
            $table->dropColumn('level');
            $table->dropColumn('code');
            $table->dropColumn('direct_supervisor');
        });
    }
}

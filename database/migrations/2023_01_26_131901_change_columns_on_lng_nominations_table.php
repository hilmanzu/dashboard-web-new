<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsOnLngNominationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('lng_nominations', function (Blueprint $table) {
          $table->dateTime('nomination_date')->change();
          $table->dateTime('distribution_date')->change();
          $table->dateTime('revision_date')->change();
          $table->dateTime('effective_date')->change();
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

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLNGNominationDaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lng_nomination_days', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lng_nomination_id')->constrained('lng_nominations')->onDelete('cascade');
            $table->smallInteger('operation_day');
            $table->date('operation_date');
            $table->timestamps();
            $table->unique(['lng_nomination_id','operation_day']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lng_nomination_days');
    }
}

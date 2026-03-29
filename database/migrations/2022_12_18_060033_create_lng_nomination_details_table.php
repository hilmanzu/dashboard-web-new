<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLNGNominationDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lng_nomination_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lng_nomination_day_id')->constrained('lng_nomination_days')->onDelete('cascade');
            $table->time('start_time');
            $table->time('end_time');
            $table->double('tua')->default(0);
            $table->double('pgn')->default(0);
            $table->double('total')->default(0);
            $table->double('pli_availability')->default(0);
            $table->boolean('is_revision');
            $table->timestamps();
            $table->unique(['lng_nomination_day_id','start_time','end_time'],'details_unique_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lng_nomination_details');
    }
}

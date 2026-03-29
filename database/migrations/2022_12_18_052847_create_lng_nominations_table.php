<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLNGNominationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lng_nominations', function (Blueprint $table) {
            $table->id();
            $table->date('nomination_date');
            $table->dateTime('time_to_receive_nomination')->nullable();
            $table->date('distribution_date')->nullable();
            $table->date('revision_date')->nullable();
            $table->date('effective_date')->nullable();
            $table->double('tua_bbtud')->default(0);
            $table->double('pgn_bbtud')->default(0);
            $table->double('total_bbtud')->default(0);
            $table->double('confirmation_bbtud')->default(0);
            $table->double('ghv')->default(0)->comment("Input GHV");
            $table->double('conversion_unit')->default(0)->comment('BBTUD to MMSCFD unit conversion');
            $table->double('tua_mmscfd')->default(0);
            $table->double('pgn_mmscfd')->default(0);
            $table->double('total_mmscfd')->default(0);
            $table->double('availability_mmscfd')->default(0);
            $table->integer('total_revision')->nullable()->default(0);
            $table->string('status', 100);
            $table->foreignId('created_by')->constrained('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lng_nominations');
    }
}

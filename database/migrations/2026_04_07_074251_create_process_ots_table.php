<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::connection('mysql_simom')->create('process_ots', function (Blueprint $table) {
            $table->id();
            $table->dateTime('Date')->nullable();
            $table->string('Source')->nullable();
            $table->double('Pup')->nullable();
            $table->double('Tup')->nullable();
            $table->double('Pdown')->nullable();
            $table->double('Tdown')->nullable();
            $table->double('Volume_Delivery')->nullable();
            $table->double('Energy_Delivery')->nullable();
            $table->double('GHV')->nullable();
            $table->double('Dewpoint')->nullable();
            $table->string('Note_ots')->nullable();
            $table->string('Operator')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('mysql_simom')->dropIfExists('process_ots');
    }
};

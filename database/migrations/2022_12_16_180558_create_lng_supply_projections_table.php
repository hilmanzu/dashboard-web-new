<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lng_supply_projections', function (Blueprint $table) {
            $table->id();
            $table->dateTime('est_departure');
            $table->dateTime('est_arrival');
            $table->String('lng_source');
            $table->String('lng_carrier');
            $table->String('terminal');
            $table->double('lng_nominated');
            $table->char('cargo_number', 100);
            $table->char('administration_status', 50)->nullable(); //Info, Nominated, SSCS (on progress), SSCS (completed), Completed, Cancelled
            $table->char('operational_status', 50)->nullable(); // Not Started, Sail to Terminal, Unloading Process, Competed, Pending, Cancelled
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
        Schema::dropIfExists('lng_supply_projections');
    }
};

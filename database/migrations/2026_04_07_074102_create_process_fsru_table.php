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
        Schema::connection('mysql_simom')->create('process_fsru', function (Blueprint $table) {
            $table->id();
            $table->dateTime('Date')->nullable();
            $table->double('LNG_Inventory')->nullable();
            $table->double('MDO_Stock')->nullable();
            $table->double('BOG')->nullable();
            $table->double('P_FSRU')->nullable();
            $table->double('T_FSRU')->nullable();
            $table->double('L1')->nullable();
            $table->double('L2')->nullable();
            $table->double('L3')->nullable();
            $table->double('L4')->nullable();
            $table->double('T1')->nullable();
            $table->double('T2')->nullable();
            $table->double('T3')->nullable();
            $table->double('T4')->nullable();
            $table->double('P1')->nullable();
            $table->double('P2')->nullable();
            $table->double('P3')->nullable();
            $table->double('P4')->nullable();
            $table->string('Cargo_Aktivities')->nullable();
            $table->string('Note_FSRU')->nullable();
            $table->string('Operator')->nullable();
            $table->double('LNG_Density')->nullable();
            $table->double('LNG_GHV')->nullable();
            $table->double('Vapour_Density')->nullable();
            $table->double('Vapour_GHV')->nullable();
            $table->double('Total_NG_Consumption')->nullable();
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
        Schema::connection('mysql_simom')->dropIfExists('process_fsru');
    }
};

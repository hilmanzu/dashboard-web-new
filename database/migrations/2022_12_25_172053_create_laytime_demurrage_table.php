<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaytimeDemurrageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laytime_demurrage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ship_nomination_id')->constrained('ship_nominations');
            $table->date('sts_start_time')->nullable();
            $table->date('sts_end_time')->nullable();
            $table->String('tank_condition')->nullable();
            $table->integer('gross_volume')->nullable();
            $table->integer('net_energy')->nullable();
            $table->dateTime('scheduled_sts')->nullable();
            $table->dateTime('nor_tendered')->nullable();
            $table->dateTime('pilot_on_board')->nullable();
            $table->dateTime('all_fast')->nullable();
            $table->dateTime('surveyor_on_board')->nullable();
            $table->dateTime('nor_accepted')->nullable();
            $table->dateTime('command_connection_of_vapor_hose')->nullable();
            $table->dateTime('completed_connection_of_vapor_hose')->nullable();
            $table->dateTime('commenced_connection_of_liquid_hose')->nullable();
            $table->dateTime('opening_custody_transfer_inspection')->nullable();
            $table->dateTime('commenced_cool_down_sts_hoses')->nullable();
            $table->dateTime('commenced_fsru_tank_cooldown')->nullable();
            $table->dateTime('completed_fsru_tank_cooldown_others')->nullable();
            $table->dateTime('commenced_discharge_of_cargo')->nullable();
            $table->dateTime('maximum_rate')->nullable();
            $table->dateTime('rate_down')->nullable();
            $table->dateTime('completed_discharge_of_cargo')->nullable();
            $table->dateTime('commenced_disconnection_of_liquid_hose')->nullable();
            $table->dateTime('completed_disconnection_of_liquid_hose')->nullable();
            $table->dateTime('commenced_disconnection_of_vapor_hose')->nullable();
            $table->dateTime('completed_disconnection_of_vapor_hose')->nullable();
            $table->dateTime('closing_custody_transfer_inspection')->nullable();
            $table->dateTime('document_on_board')->nullable();
            $table->dateTime('closing_meeting_at_ship_side')->nullable();
            $table->dateTime('surveyor_left_vessel')->nullable();
            $table->dateTime('vessel_sailed')->nullable();
            $table->dateTime('eta_next_port_tlng')->nullable();
            $table->dateTime('start_purging_vapor_line')->nullable();
            $table->dateTime('completed_purging_vapor_line')->nullable();
            $table->dateTime('start_purging_liquid_line')->nullable();
            $table->dateTime('completed_purging_liquid_line')->nullable();
            $table->dateTime('lngc_resume_dual_burning')->nullable();
            $table->dateTime('start_warm_esd_test')->nullable();
            $table->dateTime('completed_warm_esd_test')->nullable();
            $table->dateTime('start_cold_esd_test')->nullable();
            $table->dateTime('completed_cold_esd_test')->nullable();
            $table->dateTime('start_purging_liquid_hose')->nullable();
            $table->dateTime('completed_purging_liquid_hose')->nullable();
            $table->dateTime('start_purging_vapor_hose')->nullable();
            $table->dateTime('completed_purging_vapor_hose')->nullable();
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
        Schema::dropIfExists('laytime_demurrage');
    }
}

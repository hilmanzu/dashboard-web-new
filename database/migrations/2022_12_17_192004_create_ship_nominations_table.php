<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShipNominationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ship_nominations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('clients');
            $table->foreignId('ship_id')->nullable()->constrained('ships');
            $table->foreignId('ship_operator_id')->nullable()->constrained('ship_operators');
            $table->foreignId('ship_management_engineer_id')->nullable()->constrained('ship_management_engineers');
            $table->foreignId('lng_supply_projection_id')->nullable()->constrained('lng_supply_projections');
            $table->char('request_type', 50)->nullable(); // new_vessel_compatibility_study, registered_approved_vessel_safety_screening
            $table->double('quantity')->nullable(); // In m3
            $table->double('density')->nullable(); // In kg/m3
            $table->char('signature_type', 20)->nullable(); // Digital, Basah
            $table->String('signature_url')->nullable();
            $table->String('additional_info')->nullable();
            $table->String('status')->nullable();
            $table->String('form_status')->nullable();
            $table->date('scheduled_loading')->nullable();
            $table->date('scheduled_unloading')->nullable();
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
        Schema::dropIfExists('ship_nominations');
    }
}

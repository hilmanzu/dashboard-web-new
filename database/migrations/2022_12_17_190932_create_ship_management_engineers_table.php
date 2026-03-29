<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShipManagementEngineersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ship_management_engineers', function (Blueprint $table) {
            $table->id();
            $table->String('name');
            $table->String('contact_name');
            $table->char('telephone', 50);
            $table->char('handphone', 50);
            $table->char('fax', 50)->nullable();
            $table->String('email');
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
        Schema::dropIfExists('ship_management_engineers');
    }
}

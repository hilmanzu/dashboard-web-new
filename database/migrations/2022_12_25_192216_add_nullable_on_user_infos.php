<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNullableOnUserInfos extends Migration
{
   /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_infos', function (Blueprint $table) {
            $table->string('position_id')->nullable()->change();
            $table->string('department_id')->nullable()->change();
            $table->string('attributes')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_infos', function (Blueprint $table) {
            $table->string('position_id')->nullable(false);
            $table->string('department_id')->nullable(false);
            $table->string('attributes')->nullable(false);
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlaceholderAndIsPrefilledColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('survey_customer_details', function (Blueprint $table) {
            $table->string('placeholder')->nullable();
            $table->integer('is_prefilled')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('survey_customer_details', function (Blueprint $table) {
            $table->dropColumn('placeholder');
            $table->dropColumn('is_prefilled');
        });
    }
}

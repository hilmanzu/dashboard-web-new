<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccessorNameAndDutyOnSurveyResponseConfirmationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('survey_response_confirmations', function (Blueprint $table) {
            $table->string('accessor_name')->nullable();
            $table->string('accessor_duty')->nullable();

            $table->string('signature_image_path')->change()->nullable();
            $table->string('signature_document_path')->change()->nullable();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('survey_response_confirmations', function (Blueprint $table) {
            $table->dropColumn('accessor_name');
            $table->dropColumn('accessor_duty');

            $table->string('signature_image_path')->change()->nullable(false);
            $table->string('signature_document_path')->change()->nullable(false);
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResponseSurveyTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->bigIncrements('id');
            // $table->bigInteger('survey_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();
            $table->integer('year');
            $table->integer('semester');
        
            $table->string('survey_name')->nullable();
            $table->string('survey_description')->nullable();
            $table->integer('survey_status')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            // $table->foreign('survey_id')->references('id')->on('surveys')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('survey_response_confirmations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_response_id')->unsigned();
            $table->string('notes');
            $table->integer('signature_type');
            $table->text('signature_image_path');
            $table->text('signature_document_path');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_response_id')->references('id')->on('survey_responses')->onDelete('cascade');
        });

        Schema::create('survey_response_customer_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_response_id')->unsigned();
            // $table->bigInteger('survey_customer_detail_id')->unsigned();
            $table->integer('survey_customer_detail_order');
            $table->integer('survey_customer_detail_type');
            $table->string('survey_customer_detail_text');
            $table->string('value');
            
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_response_id')->references('id')->on('survey_responses')->onDelete('cascade');
            // $table->foreign('survey_customer_detail_id', 'fc_srcd_scd')->references('id')->on('survey_customer_details')->onDelete('cascade');
           
        });

        Schema::create('survey_response_questions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_response_id')->unsigned();
         
            $table->string('survey_question_name');
            $table->integer('survey_question_order');
            
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_response_id')->references('id')->on('survey_responses')->onDelete('cascade');
        });

        Schema::create('survey_response_question_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_response_question_id')->unsigned();
         
            $table->string('survey_question_detail_name');
            $table->integer('survey_question_detail_order');
            
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_response_question_id', 'fk_srqd_srq')->references('id')->on('survey_response_questions')->onDelete('cascade');
        });


        Schema::create('survey_response_question_lists', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_response_question_detail_id')->unsigned();
          
            $table->integer('survey_question_lists_order');
            $table->integer('survey_question_lists_type');
            $table->string('survey_question_lists_text');
            $table->string('value');
            
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_response_question_detail_id', 'fk_srqd_srql')->references('id')->on('survey_response_question_details')->onDelete('cascade');
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_responses');
        Schema::dropIfExists('survey_response_confirmations');
        Schema::dropIfExists('survey_response_customer_details');
        Schema::dropIfExists('survey_response_question_lists');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CustomerSatisfactionSurvey extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('surveys', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('description');
            $table->integer('status');
            
            $table->integer('created_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });

        Schema::create('survey_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_id')->unsigned();
            $table->bigInteger('user_id')->unsigned();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_id')->references('id')->on('surveys')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
        
        Schema::create('survey_customer_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_id')->unsigned();
            $table->integer('order');
            $table->integer('type');
            $table->string('text');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_id')->references('id')->on('surveys')->onDelete('cascade');
        });

        Schema::create('survey_questions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_id')->unsigned();
            $table->string('name');
            $table->integer('order');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_id')->references('id')->on('surveys')->onDelete('cascade');
        });

        Schema::create('survey_question_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_question_id')->unsigned();
            $table->string('name');
            $table->integer('order');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_question_id')->references('id')->on('survey_questions')->onDelete('cascade');
        });

        Schema::create('survey_question_lists', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('survey_question_detail_id')->unsigned();
            $table->integer('order');
            $table->integer('type');
            $table->string('text');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('survey_question_detail_id')->references('id')->on('survey_question_details')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('surveys');
        Schema::dropIfExists('survey_customers');
        Schema::dropIfExists('survey_customer_details');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('survey_question_options');
    }
}

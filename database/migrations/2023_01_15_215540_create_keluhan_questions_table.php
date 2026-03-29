<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeluhanQuestionsTable extends Migration
{
    public function up(){
      Schema::create('keluhan_questions', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->text('question');
        $table->integer('type');
        $table->string('position',10);
        $table->integer('field_order',);

      });
    }

    public function down()
    {
        Schema::dropIfExists('keluhan_questions');
    }
}
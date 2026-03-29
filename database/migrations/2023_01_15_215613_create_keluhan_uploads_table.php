<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeluhanUploadsTable extends Migration
{
    public function up(){
      Schema::create('keluhan_uploads', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->text('filename');
        $table->integer('type');
        $table->integer('keluhan_id');
      });
    }

    public function down()
    {
      Schema::dropIfExists('keluhan_uploads');
    }
}
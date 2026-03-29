<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeluhanTable extends Migration
{
    public function up(){
      Schema::create('keluhan', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->integer('pelapor_id',);
        $table->string('no_keluhan',50);
        $table->string('identitas_pelapor');
        $table->string('nama_perusahaan');
        $table->string('email');
        $table->string('produk_keluhan');
        $table->text('additional_info')->nullable()->default(null);
        $table->text('rincian');
        $table->integer('status',)->default('0');
        $table->integer('penanggung_jawab_id',);
        $table->integer('penanggung_jawab_user_id',);
        $table->timestamp('tanggal_penerimaan')->nullable()->default(null);
        $table->integer('divisi_terkait_id',)->nullable()->default(null);
        $table->integer('divisi_terkait_user_id',)->nullable()->default(null);
        $table->timestamp('penyelesaian')->nullable()->default(null);
        $table->timestamp('waktu_selesai')->nullable()->default(null);
        $table->text('tindakan_perbaikan')->nullable()->default(null);
        $table->text('additional_info_penanganan')->nullable()->default(null);
        $table->timestamps();
      });
    }

    public function down(){
      Schema::dropIfExists('keluhan');
    }
}
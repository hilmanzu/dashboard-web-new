<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkReferenceDocumentRevisionsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('work_reference_document_revisions', function (Blueprint $table) {
      $table->id();
      $table->bigInteger('work_reference_document_id')->unsigned();
      $table->foreign('work_reference_document_id', 'wr_doc_rev_wr_doc_fk')
        ->references('id')->on('work_reference_documents');
      $table->string('url')->nullable();
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('work_reference_document_revisions');
  }
}

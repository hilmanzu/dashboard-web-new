<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWorkReferenceDocumentRevisionsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('work_reference_document_revisions', function (Blueprint $table) {
      $table->string('description')->after('url')->nullable();
      $table->date('revision_date')->after('description')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('work_reference_document_revisions', function (Blueprint $table) {
      $table->dropColumn('description');
      $table->dropColumn('revision_date');
    });
  }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWorkReferenceDocumentRevisions2table extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('work_reference_document_revisions', function (Blueprint $table) {
      $table->date('end_date')->nullable()->after('revision_date');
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
      $table->dropColumn('end_date');
    });
  }
}

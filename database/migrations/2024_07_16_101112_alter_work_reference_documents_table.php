<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWorkReferenceDocumentsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::table('work_reference_documents', function (Blueprint $table) {
      $table->string('document_number')->after('wrd_name')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::table('work_reference_documents', function (Blueprint $table) {
      $table->dropColumn('document_number');
    });
  }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkReferenceDocumentsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('work_reference_documents', function (Blueprint $table) {
      $table->id();
      $table->string('wrd_name')->nullable();
      $table->foreignId('division_id')->nullable()->constrained('divisions');
      $table->integer('document_type')->nullable();
      $table->text('description')->nullable();
      $table->date('start_date')->nullable();
      $table->date('end_date')->nullable();
      $table->foreignId('created_by')->nullable()->constrained('users');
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
    Schema::dropIfExists('work_reference_documents');
  }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterInventorySimulationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('inventory_simulation', function (Blueprint $table) {
        $table->date('template_name')->nullable()->after('pic');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
      Schema::table('inventory_simulation', function (Blueprint $table) {
        $table->dropColumn('template_name');
      });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('supports', function (Blueprint $table) {
        $table->enum('status', ['pending', 'processing', 'done'])->default('pending')->after('message');
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('supports', function (Blueprint $table) {
        $table->dropColumn('status');
    });
    }
};

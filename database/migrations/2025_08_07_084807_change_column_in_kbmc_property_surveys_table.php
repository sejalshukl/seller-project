<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->string('survey_no')->nullable()->change();
            $table->string('group_no')->nullable()->change();
            $table->string('part_no')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->integer('survey_no')->nullable()->change();
            $table->integer('group_no')->nullable()->change();
            $table->integer('part_no')->nullable()->change();
        });
    }
};

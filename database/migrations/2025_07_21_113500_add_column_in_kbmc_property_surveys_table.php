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
            $table->string('user_id')->nullable()->after('malmata_types');
            $table->boolean('is_draft')->default(true)->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->dropColumn('user_id');
            $table->dropColumn('is_draft');
        });
    }
};

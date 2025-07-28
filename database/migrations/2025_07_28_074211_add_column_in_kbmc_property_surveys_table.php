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
            $table->string('lattitude')->nullable()->after('geo_location');
            $table->string('longitude')->nullable()->after('lattitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->dropColumn('lattitude');
            $table->dropColumn('longitude');
        });
    }
};

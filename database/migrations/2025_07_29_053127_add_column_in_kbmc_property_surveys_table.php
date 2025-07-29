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
           $table->string('user')->nullable()->after('longitude');
           $table->string('present_condition')->nullable()->after('user');
           $table->string('is_it_in_use')->nullable()->after('present_condition');
           $table->string('is_it_rented')->nullable()->after('is_it_in_use');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->dropColumn('user');
            $table->dropColumn('present_condition');
            $table->dropColumn('is_it_in_use');
            $table->dropColumn('is_it_rented');
        });
    }
};

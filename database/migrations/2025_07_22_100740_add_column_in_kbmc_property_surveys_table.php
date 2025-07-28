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
            $table->string('pic_one')->nullable()->after('administrative_approval');
            $table->string('pic_two')->nullable()->after('pic_one');
            $table->string('pic_three')->nullable()->after('pic_two');
            $table->string('pic_four')->nullable()->after('pic_three');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->dropColumn('pic_one');
            $table->dropColumn('pic_two');
            $table->dropColumn('pic_three');
            $table->dropColumn('pic_four');
        });
    }
};

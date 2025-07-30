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
            $table->string('oc_cc_doc')->nullable()->after('other_doc');
            $table->string('conversion_deed')->nullable()->after('oc_cc_doc');
            $table->string('tdr_documents')->nullable()->after('conversion_deed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kbmc_property_surveys', function (Blueprint $table) {
            $table->dropColumn('oc_cc_doc');
            $table->dropColumn('conversion_deed');
            $table->dropColumn('tdr_documents');
        });
    }
};

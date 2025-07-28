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
        Schema::create('kbmc_property_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('malmata_types')->nullable();
            $table->string('ward')->nullable();
            $table->string('address')->nullable();
            $table->integer('survey_no')->nullable();
            $table->integer('group_no')->nullable();
            $table->integer('part_no')->nullable();
            $table->string('state_of_affairs')->nullable();
            $table->string('compound_wall')->nullable();
            $table->string('is_eligible_to_admission')->nullable();
            $table->string('area')->nullable();
            $table->string('type_of_property_transfer')->nullable();
            $table->string('construction_year')->nullable();
            $table->string('geo_location')->nullable();
            $table->string('other_information')->nullable();
            $table->string('property_layout')->nullable();
            $table->string('survey_no_doc')->nullable();
            $table->string('seven_tewelve')->nullable();
            $table->string('estimates')->nullable();
            $table->string('techinal_section')->nullable();
            $table->string('administrative_approval')->nullable();
            $table->string('final_bill')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kbmc_property_surveys');
    }
};

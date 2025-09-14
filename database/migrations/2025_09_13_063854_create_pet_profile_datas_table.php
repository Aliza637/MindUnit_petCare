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
        Schema::create('pet_profile_datas', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name')->nullable();
            $table->string('pet_img')->nullable();
            $table->string('pet_age')->nullable();
            $table->string('pet_breed')->nullable();
            $table->string('pet_color')->nullable();
            $table->string('pet_weight')->nullable();
            $table->string('pet_medical_history')->nullable();
            $table->string('owner_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_profile_datas');
    }
};

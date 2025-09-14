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
        Schema::create('add_pets', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name');
            $table->string('pet_age');
            $table->string('pet_breed');
            $table->string('pet_health_status');
            $table->string('pet_other_details');
            $table->string('pet_image');
            $table->string('shelter_admin_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_pets');
    }
};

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
        Schema::create('pet_owner_profile_data', function (Blueprint $table) {
            $table->id();
            $table->string('owner_img')->nullable();
            $table->string('owner_name');
            $table->string('number')->nullable();
            $table->string('email');
            $table->string('address')->nullable();
            $table->string('number_of_pets')->nullable();
            $table->integer('owner_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_owner_profile_data');
    }
};

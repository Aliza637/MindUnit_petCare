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
        Schema::create('animals_shelter_profile_datas', function (Blueprint $table) {
            $table->id();
             $table->string('shelter_img')->nullable();
            $table->string('shelter_name');
            $table->string('shelter_email');
            $table->string('shelter_number')->nullable();
            $table->string('shelter_address')->nullable();
            $table->string('shelter_admin_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animals_shelter_profile_datas');
    }
};

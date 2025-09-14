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
        Schema::create('pet_healthcare_records', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name')->nullable();
            $table->string('date')->nullable();
            $table->string('type')->nullable();
            $table->string('description')->nullable();
            $table->string('owner_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pet_healthcare_records');
    }
};

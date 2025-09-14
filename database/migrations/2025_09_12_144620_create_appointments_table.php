<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('owner_email');
            $table->string('owner_phone');
            $table->string('pet_name');
            $table->string('pet_type');
            $table->integer('pet_age');
            $table->text('message')->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // if linking to users table
            $table->timestamps();

           
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};



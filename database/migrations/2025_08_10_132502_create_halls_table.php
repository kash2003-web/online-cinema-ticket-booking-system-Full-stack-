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
        Schema::create('halls', function (Blueprint $table) { // cinema_db kiyna db eke  tables tika create krne meken 
    $table->id();
    $table->string('name');                                                                 // colums thmi me 
    $table->string('location');
    $table->string('contact_number');
    $table->string('image_path')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};

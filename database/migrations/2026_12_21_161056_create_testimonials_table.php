<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('client_name');
            $table->string('pet_name')->nullable();
            $table->string('pet_species', 30)->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index('is_visible');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};

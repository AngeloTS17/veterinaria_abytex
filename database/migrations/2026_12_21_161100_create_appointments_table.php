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
            $table->foreignId('owner_id')->nullable()->nullOnDelete();
            $table->foreignId('pet_id')->nullable()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->nullOnDelete();
            $table->foreignId('team_member_id')->nullable()->nullOnDelete();
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->string('owner_email', 191)->nullable();
            $table->string('pet_name');
            $table->string('pet_species', 30)->nullable();
            $table->date('preferred_date');
            $table->time('preferred_time')->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 30)->default('pendiente');
            $table->text('internal_notes')->nullable();
            $table->timestamps();

            $table->index(['status', 'preferred_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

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
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name', 100);
            $table->string('location');
            $table->text('address',255);
            $table->string('website',255)->nullable();
            $table->string('phone', 40);
            $table->json('working_hours')->nullable();
            $table->string('email')->unique()->nullable();
            $table->enum('status', ['Open', 'Closed', 'Busy'])->default('Open');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['clinic_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinics');
    }
};

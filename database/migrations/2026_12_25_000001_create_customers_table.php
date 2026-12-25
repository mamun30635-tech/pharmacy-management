<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $header) {
            $header->id();
            $header->string('name');
            $header->string('phone')->nullable();
            $header->string('type')->default('customer'); // customer, patient
            $header->integer('age')->nullable();
            $header->string('gender')->nullable();
            $header->text('address')->nullable();
            $header->text('medical_notes')->nullable();
            $header->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

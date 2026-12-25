<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $header) {
            $header->id();
            $header->foreignId('customer_id')->constrained()->onDelete('cascade');
            $header->string('doctor_name')->nullable();
            $header->text('diagnosis')->nullable();
            $header->text('advice')->nullable();
            $header->date('follow_up_date')->nullable();
            $header->timestamps();
        });

        Schema::create('prescription_items', function (Blueprint $header) {
            $header->id();
            $header->foreignId('prescription_id')->constrained()->onDelete('cascade');
            $header->foreignId('medicine_id')->constrained()->onDelete('cascade');
            $header->string('dosage')->nullable(); // e.g. 1+0+1
            $header->string('instruction')->nullable(); // before/after food
            $header->integer('days')->nullable();
            $header->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
    }
};

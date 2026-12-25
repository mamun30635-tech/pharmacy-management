<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $header) {
            $header->foreignId('customer_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            $header->foreignId('prescription_id')->nullable()->after('customer_id')->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $header) {
            $header->dropForeign(['customer_id']);
            $header->dropForeign(['prescription_id']);
            $header->dropColumn(['customer_id', 'prescription_id']);
        });
    }
};

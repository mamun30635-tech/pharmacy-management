<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_bn')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_bn');
            $table->text('description_bn')->nullable()->after('description');
            $table->text('description_en')->nullable()->after('description_bn');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('name_bn')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_bn');
            $table->text('address_bn')->nullable()->after('address');
            $table->text('address_en')->nullable()->after('address_bn');
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->string('name_bn')->nullable()->after('name');
            $table->string('name_en')->nullable()->after('name_bn');
        });
    }

    public function down(): void {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_bn', 'name_en', 'description_bn', 'description_en']);
        });
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['name_bn', 'name_en', 'address_bn', 'address_en']);
        });
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn(['name_bn', 'name_en']);
        });
    }
};

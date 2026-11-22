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
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('table_number')->unique();
            $table->string('name')->nullable();
            $table->string('token', 64)->unique();
            $table->boolean('is_active')->default(true);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Add table_id to orders table if not present
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'table_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('table_id')->nullable()->after('table_number')->constrained('restaurant_tables')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'table_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['table_id']);
                $table->dropColumn('table_id');
            });
        }

        Schema::dropIfExists('restaurant_tables');
    }
};

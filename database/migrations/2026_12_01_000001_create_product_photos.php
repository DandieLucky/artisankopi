<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_photos', function (Blueprint $table) {
            $table->string('filename')->primary();
            $table->string('mime');
            $table->longText('encoded');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_photos');
    }
};

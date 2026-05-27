<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2)->default(0);
        $table->integer('stock')->default(0);
    });


    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_users');
    }
};

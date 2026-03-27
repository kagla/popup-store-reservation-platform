<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('popup_store_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('current_stock')->default(0);
            $table->unsignedInteger('version')->default(0);
            $table->timestamps();

            $table->index('popup_store_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

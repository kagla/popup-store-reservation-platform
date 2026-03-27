<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('popup_stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('location');
            $table->string('image')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('open_time')->default('10:00');
            $table->time('close_time')->default('20:00');
            $table->integer('slot_duration')->default(30);
            $table->string('status')->default('upcoming');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('popup_stores');
    }
};

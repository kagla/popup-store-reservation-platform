<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waiting_queue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('popup_store_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('queue_number');
            $table->string('status')->default('waiting');
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['popup_store_id', 'status']);
            $table->unique(['user_id', 'popup_store_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiting_queue');
    }
};

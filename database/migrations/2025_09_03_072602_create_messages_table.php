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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();

            // Sender
            $table->unsignedBigInteger('from_user_id');
            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');

            // Receiver (nullable for group chat)
            $table->unsignedBigInteger('to_user_id')->nullable();
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');

            // Group chat (nullable for private chat)
            $table->unsignedBigInteger('group_id')->nullable();
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');

            // Message content
            $table->text('message')->nullable();

            // File attachment
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();

            // Read status
            $table->boolean('is_read')->default(false);

            $table->timestamps();

            // Indexes for faster queries
            $table->index(['from_user_id']);
            $table->index(['to_user_id']);
            $table->index(['group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};

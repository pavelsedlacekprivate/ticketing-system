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
         Schema::create('attachments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ticket_id')->nullable()->constrained()->onDelete('cascade');
        $table->foreignId('comment_id')->nullable()->constrained()->onDelete('cascade');
        $table->foreignId('uploaded_by_user_id')->constrained('users')->onDelete('cascade');
        $table->string('file_name');
        $table->string('file_path', 500);
        $table->integer('file_size');
        $table->string('mime_type', 100);
        $table->timestamp('created_at');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};

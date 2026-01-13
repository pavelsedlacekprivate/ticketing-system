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
         Schema::create('urgency_reminders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
        $table->foreignId('sent_to_user_id')->constrained('users')->onDelete('cascade');
        $table->timestamp('sent_at');
        $table->enum('reminder_type', ['approval_reminder'])->default('approval_reminder');
        $table->timestamp('created_at');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('urgency_reminders');
    }
};

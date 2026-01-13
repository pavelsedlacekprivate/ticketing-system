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
        Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->string('ticket_number', 10)->unique();
        $table->string('title', 90);
        $table->text('description');
        $table->enum('status', [
            'inquiry',
            'open',
            'on_hold',
            'awaiting_approval',
            'in_review',
            'closed'
        ])->default('inquiry');
        $table->foreignId('company_id')->constrained()->onDelete('cascade');
        $table->foreignId('created_by_user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('assignee_id')->nullable()->constrained('users')->onDelete('set null');
        
        $table->timestamp('inquiry_date');
        $table->timestamp('opened_date')->nullable();
        $table->timestamp('last_review_date')->nullable();
        $table->timestamp('closed_date')->nullable();
        
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

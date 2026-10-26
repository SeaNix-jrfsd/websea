<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('push_subscription_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->foreignId('quote_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->timestamp('scheduled_for');
            $table->timestamp('sent_at')->nullable();
            $table->enum('status', [
                'pending',
                'sent',
                'failed',
                'expired_subscription',
            ])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index('scheduled_for');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};

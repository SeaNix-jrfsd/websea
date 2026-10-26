<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('timezone', 60)->default('UTC')->after('password');
            $table->string('preferred_language', 5)->nullable()->after('timezone');
            $table->boolean('notification_enabled')->default(true)->after('preferred_language');
            $table->enum('schedule_type', ['fixed', 'rolling'])->default('fixed')->after('notification_enabled');
            $table->time('morning_time')->default('08:00:00')->after('schedule_type');
            $table->time('evening_time')->default('20:00:00')->after('morning_time');
            $table->timestamp('onboarding_completed_at')->nullable()->after('evening_time');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'timezone',
                'preferred_language',
                'notification_enabled',
                'schedule_type',
                'morning_time',
                'evening_time',
                'onboarding_completed_at',
            ]);
        });
    }
};

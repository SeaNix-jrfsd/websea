<?php

namespace App\Console\Commands;

use App\Models\NotificationLog;
use App\Models\User;
use App\Models\UserQuoteHistory;
use App\Services\PushService;
use App\Services\QuoteSelectionService;
use Illuminate\Console\Command;

class DispatchNotifications extends Command
{
    protected $signature = 'websea:dispatch';
    protected $description = 'Check all users and send due notifications';

    public function handle(
        QuoteSelectionService $selector,
        PushService $pushService
    ): int {
        $users = User::where('notification_enabled', true)->get();

        $this->info("Checking " . $users->count() . " user(s)…");

        foreach ($users as $user) {
            // Existing quote logic
            foreach (['morning', 'evening'] as $slot) {
                $this->processSlot($user, $slot, $selector, $pushService);
            }

            // Task reminder logic
            $this->processTasks($user, $pushService);
        }

        return self::SUCCESS;
    }

    protected function processSlot(
        User $user,
        string $slot,
        QuoteSelectionService $selector,
        PushService $pushService
    ): void {
        $timezone = $user->timezone ?: 'Africa/Lagos';
        $userNow = now()->setTimezone($timezone);

        $scheduledTime = $slot === 'morning'
            ? $user->morning_time
            : $user->evening_time;

        if (!$scheduledTime) {
            return;
        }

        $scheduledHour = (int) substr($scheduledTime, 0, 2);
        $scheduledMinute = (int) substr($scheduledTime, 3, 2);

        // Only fire during the exact minute
        if ($userNow->hour !== $scheduledHour || $userNow->minute !== $scheduledMinute) {
            return;
        }

        // Prevent duplicate sends within this minute
        $alreadySent = NotificationLog::where('user_id', $user->id)
            ->where('scheduled_for', $userNow->copy()->startOfMinute())
            ->whereIn('status', ['sent', 'pending'])
            ->exists();

        if ($alreadySent) {
            return;
        }

        $quote = $selector->pickFor($user, $slot);

        if (!$quote) {
            $this->warn("No quote available for user {$user->id} slot {$slot}");
            return;
        }

        $log = NotificationLog::create([
            'user_id' => $user->id,
            'quote_id' => $quote->id,
            'scheduled_for' => $userNow->copy()->startOfMinute(),
            'status' => 'pending',
        ]);

        $payload = [
            'title' => 'WEBSEA 🌊',
            'body' => $quote->body,
        ];

        $results = $pushService->sendToUser($user->id, $payload);

        $anySuccess = !empty(array_filter($results));

        $log->update([
            'sent_at' => $anySuccess ? now() : null,
            'status' => $anySuccess ? 'sent' : 'failed',
        ]);

        if ($anySuccess) {
            UserQuoteHistory::create([
                'user_id' => $user->id,
                'quote_id' => $quote->id,
                'sent_at' => now(),
            ]);

            $this->info("✅ Sent to user {$user->id} ({$slot}): {$quote->body}");
        } else {
            $this->error("❌ Failed for user {$user->id} ({$slot})");
        }
    }

    protected function processTasks(User $user, PushService $pushService): void
    {
        $timezone = $user->timezone ?: 'Africa/Lagos';
        $userNow = now()->setTimezone($timezone);

        // Find tasks that need a reminder right now
        $tasks = $user->tasks()
            ->where('status', 'pending')
            ->whereNotNull('reminder_at')
            ->where(function ($query) use ($userNow) {
                // 1. One-time tasks: exact date and time matches
                $query->where(function ($q) use ($userNow) {
                    $q->whereNull('recurrence')
                        ->where('reminder_at', '<=', $userNow)
                        ->where('reminder_at', '>=', $userNow->copy()->startOfMinute());
                })
                    // 2. Daily tasks: time of day matches (ignore the date)
                    ->orWhere(function ($q) use ($userNow) {
                        $q->where('recurrence', 'daily')
                            ->whereTime('reminder_at', $userNow->format('H:i'));
                    });
            })
            ->get();

        foreach ($tasks as $task) {
            $payload = [
                'title' => 'Task Reminder',
                'body' => "{$task->title} is due soon.",
            ];

            $pushService->sendToUser($user->id, $payload);

            // If it's a one-time task, clear the reminder so it doesn't fire again.
            // If it's daily, we DO NOT clear it, so it fires tomorrow.
            if ($task->recurrence !== 'daily') {
                $task->update(['reminder_at' => null]);
            }

            $this->info("✅ Task reminder sent to user {$user->id}: {$task->title}");
        }
    }
}

<?php

namespace App\Console\Commands;

use App\Services\PushService;
use Illuminate\Console\Command;

class SendTestPush extends Command
{
    protected $signature = 'push:test {--user=1}';
    protected $description = 'Send a test push notification to a user';

    public function handle(PushService $pushService): int
    {
        $userId = (int) $this->option('user');

        $this->info("Sending test push to user ID {$userId}…");

        $payload = [
            'title' => 'WEBSEA 🌊',
            'body' => "You don't need to understand the entire journey before taking the next step.",
        ];

        $results = $pushService->sendToUser($userId, $payload);

        if (empty($results)) {
            $this->error('No subscriptions found for this user.');
            return self::FAILURE;
        }

        foreach ($results as $subId => $success) {
            if ($success) {
                $this->info("✅ Subscription {$subId}: sent");
            } else {
                $this->error("❌ Subscription {$subId}: failed (check logs)");
            }
        }

        return self::SUCCESS;
    }
}

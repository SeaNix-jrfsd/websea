<?php

namespace App\Services;

use App\Models\PushSubscription;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class PushService
{
    protected WebPush $webPush;

    public function __construct()
    {
        $auth = [
            'VAPID' => [
                'subject' => config('services.vapid.subject'),
                'publicKey' => config('services.vapid.public_key'),
                'privateKey' => config('services.vapid.private_key'),
            ],
        ];

        $this->webPush = new WebPush($auth);
    }

    public function sendToSubscription(PushSubscription $pushSubscription, array $payload): bool
    {
        $subscription = Subscription::create([
            'endpoint' => $pushSubscription->endpoint,
            'publicKey' => $pushSubscription->public_key,
            'authToken' => $pushSubscription->auth_token,
            'contentEncoding' => $pushSubscription->content_encoding ?? 'aes128gcm',
        ]);

        $report = $this->webPush->sendOneNotification(
            $subscription,
            json_encode($payload)
        );

        $success = $report->isSuccess();

        if ($success) {
            $pushSubscription->update(['last_successful_delivery_at' => now()]);
        } else {
            if ($report->isSubscriptionExpired()) {
                $pushSubscription->delete();
            }

            \Log::warning('Push failed', [
                'subscription_id' => $pushSubscription->id,
                'reason' => $report->getReason(),
            ]);
        }

        return $success;
    }

    public function sendToUser(int $userId, array $payload): array
    {
        $subscriptions = PushSubscription::where('user_id', $userId)->get();
        $results = [];

        foreach ($subscriptions as $sub) {
            $results[$sub->id] = $this->sendToSubscription($sub, $payload);
        }

        return $results;
    }
}

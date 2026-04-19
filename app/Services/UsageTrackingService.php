<?php
namespace App\Services;

use App\Models\Subscription;

class UsageTrackingService
{
    public function recordUsage(
        Subscription $subscription,
        string $featureName,
        int $quantity = 1
    ): void {
        $subscription->usageRecords()->create([
            'feature_name' => $featureName,
            'quantity' => $quantity,
            'recorded_at' => now(),
        ]);
    }

        public function getUsage(Subscription $subscription, string $featureName): int
    {
        return $subscription->usageRecords()
            ->where('feature_name', $featureName)
            ->sum('quantity');
    }

}
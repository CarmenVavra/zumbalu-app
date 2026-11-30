<?php

namespace App\Services;

use App\Enums\PointType;
use App\Exceptions\InsufficientPointsException;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RewardRedemptionService
{
    /**
     * Redeems a reward by booking a negative ledger entry.
     *
     * @throws InsufficientPointsException
     */
    public function redeem(User $user, Reward $reward): PointTransaction
    {
        return DB::transaction(function () use ($user, $reward) {
            // Serialize concurrent redemptions for this user (no-op on SQLite).
            User::query()->whereKey($user->id)->lockForUpdate()->first();

            $balance = $user->pointBalance();
            if ($balance < $reward->points_cost) {
                throw new InsufficientPointsException($balance, $reward->points_cost);
            }

            $transaction = new PointTransaction([
                'reward_id' => $reward->id,
                'type' => PointType::Redeem,
                'points' => -$reward->points_cost,
                'reason' => $reward->title,
                'occurred_at' => now(),
            ]);
            $transaction->user()->associate($user);
            $transaction->save();

            return $transaction;
        });
    }
}

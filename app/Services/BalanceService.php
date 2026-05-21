<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BalanceService
{
    /**
     * Create a new class instance.
     */
    public function withdraw(User $user, $amount)
    {
        $denomination = [500, 200, 100, 50, 20, 10, 5, 1];

        if ($amount <= 0) {
            return ['success' => false, 'message' => 'Withdrawal amount must be greater than zero.'];
        }

        return DB::transaction(function () use ($user, $amount, $denomination) {

            //$user = User::lockForUpdate()->find($user->id);
            $amountForLoop = $amount;
            $cash = [];
            foreach ($denomination as $bill) {
                while ($amountForLoop >= $bill) {
                    $amountForLoop -= $bill;
                    $cash[] = $bill;
                }
            }

            $user->balance -= $amount;
            $user->save();

            $transaction = new Transaction();
            $transaction->user_id = $user->id;
            $transaction->amount = $amount;
            $transaction->save();

            return [
                'success' => true,
                'message' => 'Withdrawal successful.',
                'transaction' => $transaction,
                'cash' => $cash,
                'balance'=> $user->balance,
            ];
        });
    }
}

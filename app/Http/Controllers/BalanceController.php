<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\Http\Request;

class BalanceController extends Controller
{
    protected $balanceService;

    public function __construct(BalanceService $balanceService)
    {
        $this->balanceService = $balanceService;
    }
    public function withdraw(Request $request){

        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);
        $user_id = $request->user()->id;
        //dd($request->amount);
        $result = $this->balanceService->withdraw(User::find($user_id), $request->amount);

        if ($result['success']) {
            return response()->json($result, 200);
        }

        return response()->json($result, 400);

    }

    public function history(Request $request){
        return Transaction::where('user_id', $request->user()->id)->get();
    }

    public function delete($id){
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        if (auth()->user()->admin !== '1') {
            return response()->json(['message' => 'You don\'t have access'], 403);
        }

        $transaction->delete();

        return response()->json(['message' => 'Transaction is successfully deleted']);
    }
}

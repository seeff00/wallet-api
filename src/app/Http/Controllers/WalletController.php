<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

/**
 * @OA\Info(
 *     title="Wallet API",
 *     version="1.0.0"
 * )
 *
 * @OA\Tag(
 *     name="Wallet",
 *     description="Wallet operations"
 * )
 */
class WalletController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/wallet/balance",
     *     tags={"Wallet"},
     *     summary="Get wallet balance",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Current wallet balance"
     *     )
     * )
     */
    public function balance()
    {
        return response()->json([
            'balance' => Auth::user()->balanceInt,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/wallet/deposit",
     *     tags={"Wallet"},
     *     summary="Deposit into wallet",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"amount"},
     *             @OA\Property(property="amount", type="number", format="float", example=100)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Deposit successful"
     *     )
     * )
     */
    public function deposit(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        Auth::user()->deposit($validated['amount']);

        return response()->json([
            'message' => 'Deposit successful',
            'balance' => Auth::user()->balanceInt,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/wallet/withdraw",
     *     tags={"Wallet"},
     *     summary="Withdraw from wallet",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"amount"},
     *             @OA\Property(property="amount", type="number", format="float", example=50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Withdraw successful"
     *     )
     * )
     */
    public function withdraw(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $user = Auth::user();

        if ($user->balance < $validated['amount']) {
            return response()->json([
                'error' => 'Insufficient funds',
            ], 400);
        }

        $user->withdraw($validated['amount']);

        return response()->json([
            'message' => 'Withdraw successful',
            'balance' => $user->balanceInt,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/wallet/transfer",
     *     tags={"Wallet"},
     *     summary="Transfer to another user",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"receiver_id", "amount"},
     *             @OA\Property(property="receiver_id", type="integer", example=2),
     *             @OA\Property(property="amount", type="number", format="float", example=25)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Transfer successful"
     *     )
     * )
     */
    public function transfer(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|integer|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $sender = Auth::user();
        $receiver = User::findOrFail($validated['receiver_id']);

        if ($sender->id === $receiver->id) {
            return response()->json([
                'error' => 'You cannot transfer funds to yourself.',
            ], 400);
        }

        if ($sender->balance < $validated['amount']) {
            return response()->json([
                'error' => 'Insufficient funds.',
            ], 400);
        }

        $sender->transfer($receiver, $validated['amount']);

        return response()->json([
            'message' => 'Transfer successful',
            'from_user' => $sender->id,
            'to_user' => $receiver->id,
            'amount' => $validated['amount'],
            'balance' => $sender->balanceInt,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GameHistory;

class GameController extends Controller
{
    public function complete(Request $request)
    {
        $request->validate([
            'xp' => 'required|integer|min:1',
            'game' => 'required|string'
        ]);

        $user = Auth::user();
        $user->xp += $request->xp;
        $user->save();

        GameHistory::create([
            'user_id' => $user->id,
            'game_type' => $request->game,
            'xp_earned' => $request->xp,
        ]);

        return response()->json([
            'success' => true,
            'xp' => $user->xp,
            'message' => "Hebat! Kamu mendapatkan {$request->xp} XP!"
        ]);
    }
}

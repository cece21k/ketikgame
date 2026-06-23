<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Word;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index()
    {
        $words = Word::inRandomOrder()->take(10)->get();
        return view('game', compact('words'));
    }

    public function submit(Request $request)
    {
        $score = $request->input('score');
        $user = Auth::user();
        if ($score > $user->high_score) {
            $user->high_score = $score;
            $user->save();
        }
        return redirect()->route('game')->with('status', 'Skor berhasil disimpan!');
    }
}


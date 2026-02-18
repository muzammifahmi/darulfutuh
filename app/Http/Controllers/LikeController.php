<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(\App\Models\Article $article)
    {
        $user = auth()->user();
        
        if ($user) {
            $reaction = $article->reactions()->where('user_id', $user->id)->first();
        } else {
            $ip = request()->ip();
            $reaction = $article->reactions()->where('ip_address', $ip)->whereNull('user_id')->first();
        }

        if ($reaction) {
            $reaction->delete();
            $article->decrement('likes');
        } else {
            if ($user) {
                $article->reactions()->create(['user_id' => $user->id]);
            } else {
                $article->reactions()->create(['ip_address' => request()->ip()]);
            }
            $article->increment('likes');
        }

        return back();
    }
}

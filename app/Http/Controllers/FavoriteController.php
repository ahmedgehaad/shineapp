<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $favorites = auth()->user()->favoriteExperts()
            ->with('level', 'locations')
            ->latest('user_favorite_experts.created_at')
            ->get();

        return view('account.favorites', compact('favorites'));
    }

    public function toggle(Expert $expert)
    {
        $user = auth()->user();
        $exists = $user->favoriteExperts()->where('expert_id', $expert->id)->exists();

        if ($exists) {
            $user->favoriteExperts()->detach($expert->id);
            $message = 'تم إزالة الخبيرة من المفضلة';
        } else {
            $user->favoriteExperts()->attach($expert->id);
            $message = 'تم إضافة الخبيرة للمفضلة';
        }

        if (request()->wantsJson()) {
            return response()->json(['favorited' => !$exists, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}

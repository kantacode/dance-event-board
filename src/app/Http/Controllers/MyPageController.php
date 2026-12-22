<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyPageController extends Controller
{
    /**
     * マイページ：「出たい」で保存したイベントと、自分が投稿したイベント
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // 「出たい」を押したイベント（締切が近い順）
        $wantedEvents = $user->wantedEvents()
            ->with('genre')
            ->withCount('wantedBy')
            ->orderBy('entry_deadline')
            ->get();

        // 自分が投稿したイベント（新しい順）
        $myEvents = $user->events()
            ->with('genre')
            ->withCount('wantedBy')
            ->latest()
            ->get();

        return view('mypage.index', compact('wantedEvents', 'myEvents'));
    }
}

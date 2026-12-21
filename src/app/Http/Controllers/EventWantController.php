<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventWantController extends Controller
{
    /**
     * 「出たい」の保存・解除を切り替えて、JSON を返す（Ajax 用）
     * ログインしていないときは auth ミドルウェアが 401 を返す
     */
    public function toggle(Request $request, Event $event)
    {
        // toggle() は、まだなければ attach、あれば detach してくれる
        $result = $request->user()->wantedEvents()->toggle($event->id);

        return response()->json([
            'wanted' => count($result['attached']) > 0,
            'count' => $event->wantedBy()->count(),
        ]);
    }
}

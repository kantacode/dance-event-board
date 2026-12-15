<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\Genre;

class EventController extends Controller
{
    /**
     * イベント一覧（締切が今日以降のものを、締切が近い順に10件ずつ）
     */
    public function index()
    {
        $events = Event::with(['genre', 'user'])
            ->whereDate('entry_deadline', '>=', today())
            ->orderBy('entry_deadline')
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    /**
     * 投稿フォーム
     */
    public function create()
    {
        $genres = Genre::orderBy('id')->get();
        $prefectures = Event::PREFECTURES;

        return view('events.create', compact('genres', 'prefectures'));
    }

    /**
     * 投稿の保存
     */
    public function store(StoreEventRequest $request)
    {
        $data = $request->validated();

        // フォームの「flyer」はファイルそのものなので、保存したパスを flyer_path に入れ直す
        unset($data['flyer']);
        if ($request->hasFile('flyer')) {
            $data['flyer_path'] = $request->file('flyer')->store('flyers', 'public');
        }

        // チェックが外れているとき false にする
        $data['is_beginner_ok'] = $request->boolean('is_beginner_ok');

        // user_id はフォームから受け取らず、ログイン中のユーザーから入れる
        $event = $request->user()->events()->create($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'イベントを投稿しました！');
    }

    /**
     * イベント詳細
     */
    public function show(Event $event)
    {
        $event->load(['genre', 'user']);

        return view('events.show', compact('event'));
    }
}

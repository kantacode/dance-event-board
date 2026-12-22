<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * イベント一覧（絞り込み・キーワード検索つき）
     * 締切が今日以降のものを、締切が近い順に10件ずつ表示する
     */
    public function index(Request $request)
    {
        // with() でジャンル・投稿者をまとめて取得（N+1対策）
        // withCount() で「出たい」の数も1回のクエリで数える
        $query = Event::with(['genre', 'user'])
            ->withCount('wantedBy')
            ->whereDate('entry_deadline', '>=', today());

        // ジャンルで絞り込み（?genre=1）
        if ($request->filled('genre')) {
            $query->where('genre_id', $request->genre);
        }

        // エリア（都道府県）で絞り込み。複数選べる（?prefecture[]=東京都&prefecture[]=神奈川県）
        // array_intersect で、都道府県の一覧にない値は無視する
        $selectedPrefectures = array_values(array_intersect(Event::PREFECTURES, (array) $request->input('prefecture')));
        if ($selectedPrefectures) {
            $query->whereIn('prefecture', $selectedPrefectures);
        }

        // 初心者OKだけ（?beginner=1）
        if ($request->boolean('beginner')) {
            $query->where('is_beginner_ok', true);
        }

        // キーワード検索（?keyword=...）イベント名か説明に含むもの
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        // withQueryString() で、ページを送っても絞り込みの条件を引き継ぐ
        $events = $query->orderBy('entry_deadline')
            ->orderBy('held_at')
            ->paginate(10)
            ->withQueryString();

        // ログイン中なら、自分が「出たい」を押したイベントのIDをまとめて取っておく（N+1対策）
        $wantedIds = $request->user()
            ? $request->user()->wantedEvents()->pluck('events.id')->all()
            : [];

        $genres = Genre::orderBy('id')->get();
        $regions = Event::REGIONS;

        return view('events.index', compact('events', 'wantedIds', 'genres', 'regions', 'selectedPrefectures'));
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
    public function show(Request $request, Event $event)
    {
        $event->load(['genre', 'user'])->loadCount('wantedBy');

        // ログインしていないときは false
        $isWanted = $request->user()
            ? $request->user()->wantedEvents()->where('events.id', $event->id)->exists()
            : false;

        return view('events.show', compact('event', 'isWanted'));
    }

    /**
     * 編集フォーム（自分のイベントだけ）
     */
    public function edit(Event $event)
    {
        $this->authorize('update', $event); // 他人のイベントなら 403

        $genres = Genre::orderBy('id')->get();
        $prefectures = Event::PREFECTURES;

        return view('events.edit', compact('event', 'genres', 'prefectures'));
    }

    /**
     * 更新（自分のイベントだけ）
     */
    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->validated();
        unset($data['flyer']);

        // 新しいフライヤーが選ばれたら、古い画像を削除してから保存する
        if ($request->hasFile('flyer')) {
            if ($event->flyer_path) {
                Storage::disk('public')->delete($event->flyer_path);
            }
            $data['flyer_path'] = $request->file('flyer')->store('flyers', 'public');
        }

        $data['is_beginner_ok'] = $request->boolean('is_beginner_ok');

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'イベントを更新しました！');
    }

    /**
     * 削除（自分のイベントだけ）
     */
    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        // フライヤー画像も一緒に削除する
        if ($event->flyer_path) {
            Storage::disk('public')->delete($event->flyer_path);
        }

        $event->delete();

        return redirect()->route('mypage')
            ->with('success', 'イベントを削除しました');
    }
}

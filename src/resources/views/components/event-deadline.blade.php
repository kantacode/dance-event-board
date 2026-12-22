{{-- 締切の表示。過ぎたら「募集終了」、3日以内なら赤い「締切間近」 --}}
@props(['event'])

@if ($event->isClosed())
    <span class="dl closed">募集終了</span>
@elseif ($event->isDeadlineSoon())
    <span class="dl urgent">締切間近 {{ $event->entry_deadline->format('n/j') }}</span>
@else
    <span class="dl">締切 {{ $event->entry_deadline->format('n/j') }}</span>
@endif

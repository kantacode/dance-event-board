{{-- 「出たい」ボタン（ページを再読み込みせずに保存・解除する）
     流れ：fetch で POST → EventWantController が JSON を返す → Alpine.js で表示を変える --}}
@props(['event', 'wanted' => false, 'count' => 0])

@auth
    <div x-data="{
            wanted: @js((bool) $wanted),
            count: @js((int) $count),
            loading: false,
            async toggle() {
                if (this.loading) return;
                this.loading = true;
                try {
                    const res = await fetch(@js(route('events.want', $event)), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json',
                        },
                    });
                    if (res.status === 401) { window.location.href = @js(route('login')); return; }
                    if (!res.ok) throw new Error(res.status);
                    const data = await res.json();
                    this.wanted = data.wanted;
                    this.count = data.count;
                } catch (e) {
                    alert('保存できませんでした。もう一度試してください。');
                } finally {
                    this.loading = false;
                }
            }
        }">
        <button type="button" @click.prevent="toggle()" :disabled="loading"
                :class="wanted ? 'bg-pink-600 text-white border-pink-600' : 'bg-white text-pink-600 border-pink-300 hover:bg-pink-50'"
                class="inline-flex items-center gap-1 border rounded-full px-3 py-1 text-sm font-semibold transition disabled:opacity-50">
            <svg class="w-4 h-4" viewBox="0 0 20 20" :fill="wanted ? 'currentColor' : 'none'" stroke="currentColor" stroke-width="1.8">
                <path d="M10 17s-6.5-4.2-6.5-9A3.5 3.5 0 0 1 10 5.5 3.5 3.5 0 0 1 16.5 8c0 4.8-6.5 9-6.5 9z" stroke-linejoin="round"/>
            </svg>
            <span x-text="wanted ? '出たい済み' : '出たい'"></span>
            <span x-text="count" class="text-xs opacity-80"></span>
        </button>
    </div>
@else
    {{-- ログインしていないときは、ログイン画面へ --}}
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1 border border-pink-300 text-pink-600 rounded-full px-3 py-1 text-sm font-semibold hover:bg-pink-50">
        <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M10 17s-6.5-4.2-6.5-9A3.5 3.5 0 0 1 10 5.5 3.5 3.5 0 0 1 16.5 8c0 4.8-6.5 9-6.5 9z" stroke-linejoin="round"/>
        </svg>
        出たい <span class="text-xs opacity-80">{{ $count }}</span>
    </a>
@endauth

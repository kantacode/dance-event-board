// 「出たい」ボタン（ページを再読み込みせずに保存・解除する）
// 流れ：fetch で POST → EventWantController が JSON を返す → Alpine.js で表示を変える
export default ({ url, loginUrl, wanted, count }) => ({
    wanted,
    count,
    loading: false,
    popped: false,   // 押した直後だけ true（ハートが弾むアニメーション）

    async toggle() {
        if (this.loading) return;
        this.loading = true;
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                },
            });
            if (res.status === 401) {
                window.location.href = loginUrl;
                return;
            }
            if (!res.ok) throw new Error(res.status);

            const data = await res.json();
            this.wanted = data.wanted;
            this.count = data.count;
            this.popped = true;
            setTimeout(() => { this.popped = false; }, 650);
            this.$dispatch('toast', data.wanted ? '出たいに保存しました' : '保存を解除しました');
        } catch (e) {
            this.$dispatch('toast', '保存できませんでした。もう一度試してください');
        } finally {
            this.loading = false;
        }
    },
});

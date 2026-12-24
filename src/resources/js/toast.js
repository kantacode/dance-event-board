// 画面の下に出る短いメッセージ
// - 投稿・更新・削除のあと：Laravel のフラッシュメッセージ（session('success')）を表示する
// - JavaScript から：$dispatch('toast', 'メッセージ')
export default (first) => ({
    message: '',
    open: false,
    timer: null,

    init() {
        if (first) setTimeout(() => this.show(first), 100);
    },

    show(message) {
        this.message = message;
        this.open = true;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => { this.open = false; }, 3500);
    },
});

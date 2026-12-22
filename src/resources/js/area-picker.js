// 一覧の絞り込みで、エリア（都道府県）を複数選ぶ
// selected は、チェックが入っている都道府県の配列（Blade のチェックボックスと x-model でつながっている）
export default (selected) => ({
    selected,

    // 閉じているときに表示する文字
    get label() {
        if (this.selected.length === 0) return 'すべての地域';
        if (this.selected.length <= 2) return this.selected.join('、');
        return `${this.selected[0]} ほか${this.selected.length - 1}件`;
    },

    // その地方の都道府県が全部選ばれているか
    hasAll(names) {
        return names.every((name) => this.selected.includes(name));
    },

    // 全部選ばれていれば外す。1つでも足りなければ全部選ぶ
    toggleRegion(names) {
        const others = this.selected.filter((name) => !names.includes(name));
        this.selected = this.hasAll(names) ? others : [...others, ...names];
    },
});

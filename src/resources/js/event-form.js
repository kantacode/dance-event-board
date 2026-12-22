import { flyerSvg } from './flyer';

const WEEK = '日月火水木金土';

// 投稿・編集フォームの「一覧ではこう表示されます」と、画像の選択
// 入力チェックの本番は Laravel（StoreEventRequest）。ここは送る前に気づけるようにするだけ
export default (initial) => ({
    ...initial,        // name, genre, prefecture, venue, date, deadline, beginner, image, seed
    fileName: '',
    fileError: '',
    over: false,       // 画像をドラッグして重ねているとき true

    // 画像があれば画像、なければジャンルの色のフライヤー
    get art() {
        if (this.image) {
            const img = document.createElement('img');
            img.src = this.image;
            img.alt = '';
            return img.outerHTML;
        }
        return flyerSvg({ seed: this.seed, name: this.name, genre: this.genre, area: this.prefecture, date: this.date });
    },

    get dateText() {
        if (!this.date) return '日時 未定';
        const d = new Date(this.date);
        return `${d.getMonth() + 1}/${d.getDate()}(${WEEK[d.getDay()]}) ${d.getHours()}:${String(d.getMinutes()).padStart(2, '0')}`;
    },

    get placeText() {
        return [this.venue, this.prefecture].filter(Boolean).join(' / ') || '会場 未定';
    },

    get deadlineText() {
        if (!this.deadline) return '締切 未定';
        const [, month, day] = this.deadline.split('-').map(Number);
        return `締切 ${month}/${day}`;
    },

    choose(event) {
        this.take(event.target.files[0]);
    },

    drop(event) {
        this.over = false;
        const file = event.dataTransfer.files[0];
        if (!file) return;
        // ドラッグした画像を input に入れて、フォームと一緒に送られるようにする
        this.$refs.file.files = event.dataTransfer.files;
        this.take(file);
    },

    take(file) {
        this.fileError = '';
        if (!file) return;
        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            this.fileError = 'jpg か png の画像を選んでください';
        } else if (file.size > 5 * 1024 * 1024) {
            this.fileError = '5MB 以下の画像を選んでください';
        }
        if (this.fileError) {
            this.$refs.file.value = '';
            return;
        }
        this.fileName = file.name;
        this.image = URL.createObjectURL(file);
    },
});

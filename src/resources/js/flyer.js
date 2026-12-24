// フライヤー画像がないイベントに、ジャンルの色でフライヤー（SVG）を描く
// Blade では <div data-flyer='{"name":...}'></div> を置くだけ（components/event-flyer.blade.php）

// ジャンルごとの色（bg: 背景 / fg: 文字 / ac: 飾り）
const COLORS = {
    HIPHOP: { bg: '#2438ff', fg: '#ffffff', ac: '#ffc6dd' },
    HOUSE: { bg: '#ff5a1f', fg: '#ffffff', ac: '#ffe14d' },
    BREAKING: { bg: '#ffe14d', fg: '#10122b', ac: '#2438ff' },
    POP: { bg: '#ffc6dd', fg: '#10122b', ac: '#ff3b1f' },
    LOCK: { bg: '#10122b', fg: '#ffffff', ac: '#ffe14d' },
    JAZZ: { bg: '#7a1f3d', fg: '#ffffff', ac: '#ffc6dd' },
    WAACK: { bg: '#5b2bd9', fg: '#ffffff', ac: '#ffe14d' },
    'K-POP': { bg: '#ff4f9a', fg: '#ffffff', ac: '#10122b' },
};
const OTHER = { bg: '#3a3f5c', fg: '#ffffff', ac: '#ff5a1f' };

// ユーザーが入力した文字をそのまま HTML に入れると XSS になるので、必ずこれを通す
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => (
    { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
));

// event: { seed, name, genre, area, date: '2026-12-19T18:00' }
export function flyerSvg(event) {
    const color = COLORS[event.genre] || OTHER;

    // seed（イベントのID）から決まった乱数を作る。同じイベントはいつも同じ模様になる
    let n = [...String(event.seed || 'x')].reduce((a, c) => (a * 31 + c.charCodeAt(0)) % 2147483646, 7) + 1;
    const random = () => (n = n * 16807 % 2147483647) / 2147483647;
    random(); // 1回目はIDが近いと似た値になるので捨てる
    const cx = 110 + random() * 150;
    const cy = 70 + random() * 150;
    const r = 80 + random() * 60;
    const rotate = 15 + random() * 40;

    // "2026-12-19T18:00" → 月・日・時刻
    const m = /^\d+-(\d+)-(\d+)T(\d+):(\d+)/.exec(event.date || '');
    const day = m ? `${Number(m[1])}.${m[2]}` : '--.--';
    const start = m ? `START ${Number(m[3])}:${m[4]}` : '';
    const word = !event.genre || event.genre === 'その他' ? 'DANCE' : event.genre;

    const stripes = Array.from({ length: 12 }, (_, i) => `<rect x="${-160 + i * 46}" y="-120" width="14" height="640"/>`).join('');
    const dots = Array.from({ length: 30 }, (_, i) => `<circle cx="${120 + (i % 6) * 30}" cy="${236 + Math.floor(i / 6) * 14}" r="${2 + ((i * 7) % 3)}"/>`).join('');

    return `<svg viewBox="0 0 300 400" preserveAspectRatio="xMidYMid slice" role="img" aria-label="${esc(event.name || 'イベント')}のフライヤー">
<rect width="300" height="400" fill="${color.bg}"/>
<g fill="${color.ac}" opacity=".3" transform="rotate(${rotate} 150 200)">${stripes}</g>
<circle cx="${cx}" cy="${cy}" r="${r}" fill="${color.ac}"/><circle cx="${cx}" cy="${cy}" r="${r * 0.52}" fill="${color.bg}"/>
<g fill="${color.fg}" opacity=".5">${dots}</g>
<text x="82" y="386" transform="rotate(-90 82 386)" font-family="Dela Gothic One,sans-serif" font-size="64" fill="${color.fg}" textLength="360" lengthAdjust="spacingAndGlyphs">${esc(word)}</text>
<text x="262" y="40" text-anchor="end" font-family="Zen Kaku Gothic New,sans-serif" font-weight="900" font-size="17" fill="${color.fg}">${esc(start)}</text>
<text x="262" y="318" text-anchor="end" font-family="Zen Kaku Gothic New,sans-serif" font-weight="900" font-size="22" fill="${color.fg}">${esc(event.area)}</text>
<text x="264" y="378" text-anchor="end" font-family="Dela Gothic One,sans-serif" font-size="52" fill="${color.fg}">${esc(day)}</text>
</svg>`;
}

export function drawFlyers() {
    document.querySelectorAll('[data-flyer]').forEach((el) => {
        el.innerHTML = flyerSvg(JSON.parse(el.dataset.flyer));
    });
}

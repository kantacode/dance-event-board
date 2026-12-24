import './bootstrap';

import Alpine from 'alpinejs';
import { drawFlyers } from './flyer';
import wantButton from './want-button';
import areaPicker from './area-picker';
import eventForm from './event-form';
import toast from './toast';

window.Alpine = Alpine;

// Blade の x-data="wantButton(...)" などで使えるように登録する
Alpine.data('wantButton', wantButton);
Alpine.data('areaPicker', areaPicker);
Alpine.data('eventForm', eventForm);
Alpine.data('toast', toast);

Alpine.start();

// 画像のないイベントに、ジャンルの色でフライヤーを描く
drawFlyers();

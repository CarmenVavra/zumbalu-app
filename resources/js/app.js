import './bootstrap';
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import { workoutTimer } from './timer';
import { initCatalogFilter } from './catalog-filter';

Alpine.plugin(focus);

/**
 * Generic custom dialog / sheet (never native alert/confirm/prompt).
 * Open from anywhere:  $dispatch('open-dialog', { id: 'delete-video', ...payload })
 */
Alpine.data('dialog', (id, startOpen = false) => ({
    id,
    open: startOpen,
    payload: {},
    show(detail) {
        if (!detail || detail.id !== this.id) return;
        this.payload = detail;
        this.open = true;
    },
    close() {
        this.open = false;
        if (this.$el.dataset.closeUrl) {
            window.location.href = this.$el.dataset.closeUrl;
        }
    },
}));

/** Password field with show/hide toggle and an optional strength meter. */
Alpine.data('passwordField', () => ({
    visible: false,
    value: '',
    get strength() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (v.length >= 12) score++;
        if (/[A-ZÄÖÜ]/.test(v) && /[a-zäöüß]/.test(v)) score++;
        if (/\d/.test(v) || /[^A-Za-z0-9ÄÖÜäöüß]/.test(v)) score++;
        return v.length === 0 ? 0 : Math.max(1, score);
    },
    get strengthLabel() {
        return ['', 'Noch etwas kurz', 'Okay', 'Gut', 'Sehr stark'][this.strength];
    },
}));

/** Countdown for the "Erneut senden" button on the reset confirmation. */
Alpine.data('cooldown', (seconds) => ({
    left: seconds,
    init() {
        const end = Date.now() + seconds * 1000;
        const tick = () => {
            this.left = Math.max(0, Math.ceil((end - Date.now()) / 1000));
            if (this.left > 0) setTimeout(tick, 250);
        };
        tick();
    },
    get label() {
        const m = Math.floor(this.left / 60);
        const s = String(this.left % 60).padStart(2, '0');
        return `${m}:${s}`;
    },
}));

/** Minute stepper used in the video form and timer setup. */
Alpine.data('stepper', (value, min = 1, max = 180, step = 1) => ({
    value: value === null || value === '' ? null : Number(value),
    min,
    max,
    step,
    dec() {
        this.value = Math.max(this.min, (this.value ?? this.min + this.step) - this.step);
    },
    inc() {
        this.value = Math.min(this.max, (this.value ?? this.min - this.step) + this.step);
    },
}));

/** Post-session mood scale (1–5), saved in the background. */
Alpine.data('moodAfter', (url, initial) => ({
    value: initial,
    saving: false,
    saved: false,
    async pick(v) {
        this.value = v;
        this.saving = true;
        this.saved = false;
        try {
            await window.axios.patch(url, { mood_after: v });
            this.saved = true;
        } catch (e) {
            this.$dispatch('toast', { type: 'error', message: 'Konnte die Stimmung gerade nicht speichern.' });
        } finally {
            this.saving = false;
        }
    },
}));

/** Toast notifications (flash messages and client-side errors). */
Alpine.data('toasts', (initial = []) => ({
    items: [],
    init() {
        initial.forEach((t) => this.push(t));
    },
    push(t) {
        const id = Date.now() + Math.random();
        this.items.push({ id, ...t });
        setTimeout(() => this.remove(id), t.type === 'error' ? 7000 : 5000);
    },
    remove(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
}));

Alpine.data('workoutTimer', workoutTimer);

window.Alpine = Alpine;
Alpine.start();
initCatalogFilter();

// PWA: register the service worker (offline shell).
if ('serviceWorker' in navigator && window.location.protocol !== 'file:') {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

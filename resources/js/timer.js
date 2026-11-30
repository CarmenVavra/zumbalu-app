/**
 * Workout timer (Alpine component).
 *
 * Time is never counted by incrementing a counter: the server sends the
 * accumulated active/paused seconds at a known moment and the client adds
 * the wall-clock time since then. A locked screen or a reload therefore
 * never loses progress – the server is the source of truth.
 */
const pad = (n) => String(n).padStart(2, '0');

export function formatClock(totalSeconds) {
    const s = Math.max(0, Math.floor(totalSeconds));
    const h = Math.floor(s / 3600);
    const m = Math.floor((s % 3600) / 60);
    const sec = s % 60;
    return h > 0 ? `${h}:${pad(m)}:${pad(sec)}` : `${pad(m)}:${pad(sec)}`;
}

export function workoutTimer(config) {
    return {
        state: config.state,
        urls: config.urls,
        syncedAt: Date.now(),
        now: Date.now(),
        busy: false,
        wakeLock: null,
        interval: null,
        circumference: 2 * Math.PI * config.radius,

        init() {
            this.apply(this.state);
            this.interval = setInterval(() => (this.now = Date.now()), 250);
            document.addEventListener('visibilitychange', () => {
                this.now = Date.now();
                if (document.visibilityState === 'visible') this.syncWakeLock();
            });
        },

        destroy() {
            clearInterval(this.interval);
            this.releaseWakeLock();
        },

        apply(state) {
            this.state = state;
            this.syncedAt = Date.now();
            this.now = this.syncedAt;
            this.syncWakeLock();
        },

        get running() {
            return this.state.status === 'running';
        },

        get paused() {
            return this.state.status === 'paused';
        },

        get elapsedSinceSync() {
            return Math.max(0, (this.now - this.syncedAt) / 1000);
        },

        get activeSeconds() {
            return this.state.active_seconds + (this.running ? this.elapsedSinceSync : 0);
        },

        get pausedSeconds() {
            return this.state.paused_seconds + (this.paused ? this.elapsedSinceSync : 0);
        },

        get currentPauseSeconds() {
            return this.paused ? this.state.current_pause_seconds + this.elapsedSinceSync : 0;
        },

        get targetSeconds() {
            return this.state.target_minutes ? this.state.target_minutes * 60 : null;
        },

        get progress() {
            if (!this.targetSeconds) return (this.activeSeconds % 3600) / 3600;
            return this.activeSeconds / this.targetSeconds;
        },

        get mainOffset() {
            return this.circumference * (1 - Math.min(1, this.progress));
        },

        get bonusOffset() {
            const extra = Math.min(1, Math.max(0, this.progress - 1));
            return this.circumference * (1 - extra);
        },

        get clock() {
            return formatClock(this.activeSeconds);
        },

        get pauseClock() {
            return formatClock(this.pausedSeconds);
        },

        get currentPauseClock() {
            return formatClock(this.currentPauseSeconds);
        },

        get targetClock() {
            return this.targetSeconds ? formatClock(this.targetSeconds) : null;
        },

        get hint() {
            if (this.paused) return `Pause läuft: ${this.currentPauseClock}`;
            if (!this.targetSeconds) return 'Freies Training – tanz so lange, wie es sich gut anfühlt';
            const remaining = this.targetSeconds - this.activeSeconds;
            if (remaining <= 0) return 'Ziel erreicht – jede weitere Minute ist Bonus!';
            if (remaining <= 120) return `noch ${formatClock(remaining)} – gleich geschafft!`;
            return `noch ${formatClock(remaining)}`;
        },

        get goalReached() {
            return this.targetSeconds !== null && this.activeSeconds >= this.targetSeconds;
        },

        async toggle() {
            if (this.busy) return;
            this.busy = true;
            const url = this.running ? this.urls.pause : this.urls.resume;
            try {
                const { data } = await window.axios.post(url);
                this.apply(data.data);
            } catch (e) {
                this.$dispatch('toast', {
                    type: 'error',
                    message: 'Keine Verbindung – bitte gleich noch einmal tippen. Deine Zeit läuft sicher weiter.',
                });
            } finally {
                this.busy = false;
            }
        },

        async syncWakeLock() {
            if (!('wakeLock' in navigator)) return;
            try {
                if (this.running && document.visibilityState === 'visible' && !this.wakeLock) {
                    this.wakeLock = await navigator.wakeLock.request('screen');
                    this.wakeLock.addEventListener('release', () => (this.wakeLock = null));
                } else if (!this.running) {
                    this.releaseWakeLock();
                }
            } catch (e) {
                // Wake Lock not granted (battery saver etc.) – timer still works via timestamps.
            }
        },

        releaseWakeLock() {
            if (this.wakeLock) {
                this.wakeLock.release().catch(() => {});
                this.wakeLock = null;
            }
        },
    };
}

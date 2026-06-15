<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-ui-dark leading-tight flex items-center">
                <span class="mr-2">🐍</span> Ular Tangga
            </h2>
            <a href="{{ route('games.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                &larr; Menu Game
            </a>
        </div>
    </x-slot>

    <style>
        @keyframes snl-dice-roll {
            0% { transform: translate(-50%, -50%) scale(0.7) rotate(0deg); opacity: 0; }
            15% { transform: translate(-50%, -50%) scale(1.1) rotate(45deg); opacity: 1; }
            70% { transform: translate(-50%, -50%) scale(1.1) rotate(300deg); opacity: 1; }
            100% { transform: translate(-50%, -50%) scale(1) rotate(360deg); opacity: 1; }
        }
        @keyframes snl-pop {
            0% { transform: translate(-50%, -50%) scale(0.65); opacity: 0; }
            100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }
        @keyframes snl-swallow {
            0% { transform: translate(-50%, -50%) scale(1); filter: saturate(1); opacity: 1; }
            60% { transform: translate(-50%, -50%) scale(0.3); filter: saturate(0.6); opacity: 0.25; }
            100% { transform: translate(-50%, -50%) scale(0.2); filter: saturate(0.5); opacity: 0; }
        }
        @keyframes snl-climb {
            0% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.15); }
            100% { transform: translate(-50%, -50%) scale(1); }
        }
        @keyframes snl-confetti {
            0% { transform: translateY(-10vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            100% { transform: translateY(110vh) rotate(720deg); opacity: 0; }
        }
        @keyframes snl-glow {
            0%,100% { filter: drop-shadow(0 0 0 rgba(16,185,129,0)); }
            50% { filter: drop-shadow(0 0 16px rgba(16,185,129,0.55)); }
        }
        @keyframes snl-glow-rose {
            0%,100% { filter: drop-shadow(0 0 0 rgba(244,63,94,0)); }
            50% { filter: drop-shadow(0 0 16px rgba(244,63,94,0.55)); }
        }
            .snl-glass {
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(14px);
        }
        .snl-setup-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.97), rgba(249,250,251,0.94));
            border: 1px solid rgba(226,232,240,0.9);
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.06);
        }
        .snl-token-choice {
            min-height: 64px;
        }
        .snl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 3rem;
            padding: 0.75rem 1.25rem;
            border-radius: 1rem;
            font-weight: 900;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            transition: all 0.2s ease;
        }
        .snl-btn-block {
            display: flex;
            width: 100%;
        }
        .snl-btn-primary {
            color: #fff;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.18);
        }
        .snl-btn-secondary {
            background: #ffffff;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        .snl-btn-muted {
            background: #f8fafc;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        .snl-btn-dark {
            background: #111827;
            color: #fff;
            box-shadow: 0 10px 22px rgba(17, 24, 39, 0.18);
        }
        .snl-btn-icon {
            width: 3rem;
            min-width: 3rem;
            height: 3rem;
            padding: 0;
            border-radius: 1rem;
        }
    </style>

    <script>
        function snlGame() {
            return {
                rows: 5,
                cols: 7,
                end: 35,
                stage: 'setup',
                theme: 'forest',
                muted: false,
                setup: {
                    playerCount: 2,
                    players: [
                        { name: 'Pemain 1', token: '🧑‍🚀', color: '#60a5fa' },
                        { name: 'Pemain 2', token: '🧙', color: '#34d399' },
                        { name: 'Pemain 3', token: '🧑‍🎤', color: '#f472b6' },
                        { name: 'Pemain 4', token: '🦸', color: '#fbbf24' },
                    ]
                },
                tokens: [
                    { token: '🧑‍🚀', color: '#60a5fa' },
                    { token: '🧙', color: '#34d399' },
                    { token: '🧑‍🎤', color: '#f472b6' },
                    { token: '🦸', color: '#fbbf24' },
                    { token: '🧑‍💻', color: '#a78bfa' },
                    { token: '🧑‍🍳', color: '#fb7185' },
                    { token: '🧑‍🏫', color: '#22c55e' },
                    { token: '🧑‍🚒', color: '#ef4444' },
                ],
                themes: {
                    forest: {
                        label: '🌿 Hutan',
                        board: 'background: radial-gradient(1200px 600px at 20% 10%, rgba(16,185,129,0.18), rgba(255,255,255,0) 55%), radial-gradient(1200px 600px at 80% 90%, rgba(34,197,94,0.18), rgba(255,255,255,0) 55%), linear-gradient(135deg, #ecfdf5, #ffffff);',
                        accent: '#10b981',
                    },
                    space: {
                        label: '🚀 Luar Angkasa',
                        board: 'background: radial-gradient(900px 520px at 20% 20%, rgba(99,102,241,0.2), rgba(255,255,255,0) 60%), radial-gradient(900px 520px at 80% 80%, rgba(168,85,247,0.18), rgba(255,255,255,0) 60%), linear-gradient(135deg, #eef2ff, #ffffff);',
                        accent: '#6366f1',
                    },
                    beach: {
                        label: '🏖️ Pantai',
                        board: 'background: radial-gradient(900px 520px at 20% 20%, rgba(14,165,233,0.18), rgba(255,255,255,0) 60%), radial-gradient(900px 520px at 80% 80%, rgba(251,191,36,0.18), rgba(255,255,255,0) 60%), linear-gradient(135deg, #eff6ff, #ffffff);',
                        accent: '#0ea5e9',
                    },
                },
                ladders: { 6: 16, 11: 23, 20: 32 },
                snakes: { 27: 13, 29: 18, 34: 22, 35: 26 },
                players: [],
                currentIndex: 0,
                rolling: false,
                animating: false,
                dice: { face: 1, value: 0, overlay: false, center: false },
                turn: { seconds: 12, remaining: 12, interval: null },
                history: [],
                modal: {
                    open: false,
                    type: '',
                    tile: 1,
                    title: '',
                    text: '',
                    options: null,
                    correct: null,
                    explanation: '',
                    selected: null,
                    feedback: '',
                    challengeSeconds: 0,
                    challengeRemaining: 0,
                    challengeInterval: null,
                    lockConfirm: false,
                },
                confetti: { show: false, pieces: [] },
                audio: { ctx: null, master: null, bgmTimer: null, bgmStep: 0 },
                sessionXp: 0,

                init() {
                    this.ensureAudio();
                },

                ensureAudio() {
                    if (this.audio.ctx) return;
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContext) return;
                    this.audio.ctx = new AudioContext();
                    this.audio.master = this.audio.ctx.createGain();
                    this.audio.master.gain.value = 0.35;
                    this.audio.master.connect(this.audio.ctx.destination);
                    this.startBgm();
                },

                setMuted(next) {
                    this.muted = next;
                    if (this.audio.master) this.audio.master.gain.value = this.muted ? 0 : 0.35;
                },

                playTone(freq, durationMs, type = 'sine', gain = 0.18, detune = 0) {
                    if (this.muted || !this.audio.ctx || !this.audio.master) return;
                    const now = this.audio.ctx.currentTime;
                    const osc = this.audio.ctx.createOscillator();
                    const g = this.audio.ctx.createGain();
                    osc.type = type;
                    osc.frequency.value = freq;
                    osc.detune.value = detune;
                    g.gain.setValueAtTime(0.0001, now);
                    g.gain.exponentialRampToValueAtTime(gain, now + 0.01);
                    g.gain.exponentialRampToValueAtTime(0.0001, now + durationMs / 1000);
                    osc.connect(g);
                    g.connect(this.audio.master);
                    osc.start(now);
                    osc.stop(now + durationMs / 1000 + 0.02);
                },

                playDiceSound() {
                    this.playTone(220, 180, 'square', 0.08, -20);
                    this.playTone(330, 220, 'square', 0.07, 30);
                    this.playTone(440, 260, 'square', 0.06, 10);
                },

                playLadderSound() {
                    this.playTone(392, 120, 'sine', 0.12);
                    setTimeout(() => this.playTone(523.25, 160, 'sine', 0.14), 60);
                    setTimeout(() => this.playTone(659.25, 200, 'sine', 0.16), 120);
                },

                playSnakeSound() {
                    this.playTone(220, 240, 'sawtooth', 0.12);
                    setTimeout(() => this.playTone(164.81, 240, 'sawtooth', 0.11), 80);
                    setTimeout(() => this.playTone(130.81, 260, 'sawtooth', 0.1), 160);
                },

                playWinSound() {
                    this.playTone(523.25, 220, 'triangle', 0.16);
                    setTimeout(() => this.playTone(659.25, 220, 'triangle', 0.16), 120);
                    setTimeout(() => this.playTone(783.99, 320, 'triangle', 0.18), 240);
                },

                startBgm() {
                    if (!this.audio.ctx || !this.audio.master) return;
                    if (this.audio.bgmTimer) return;
                    const seq = [261.63, 329.63, 392.0, 329.63, 293.66, 349.23, 440.0, 349.23];
                    this.audio.bgmStep = 0;
                    this.audio.bgmTimer = setInterval(() => {
                        if (this.muted) return;
                        const f = seq[this.audio.bgmStep % seq.length];
                        this.playTone(f, 120, 'sine', 0.03);
                        this.audio.bgmStep++;
                    }, 180);
                },

                stopBgm() {
                    if (this.audio.bgmTimer) clearInterval(this.audio.bgmTimer);
                    this.audio.bgmTimer = null;
                },

                cellsForRender() {
                    const out = [];
                    for (let rowTop = 0; rowTop < this.rows; rowTop++) {
                        const rowFromBottom = this.rows - 1 - rowTop;
                        const start = rowFromBottom * this.cols + 1;
                        const rowNums = Array.from({ length: this.cols }, (_, i) => start + i);
                        if (rowFromBottom % 2 === 1) rowNums.reverse();
                        out.push(...rowNums);
                    }
                    return out;
                },

                centerPct(tile) {
                    const rowFromBottom = Math.floor((tile - 1) / this.cols);
                    const posInRow = (tile - 1) % this.cols;
                    const col = rowFromBottom % 2 === 0 ? posInRow : (this.cols - 1 - posInRow);
                    const rowFromTop = this.rows - 1 - rowFromBottom;
                    return {
                        x: ((col + 0.5) / this.cols) * 100,
                        y: ((rowFromTop + 0.5) / this.rows) * 100,
                    };
                },

                isLadderStart(n) {
                    return Object.prototype.hasOwnProperty.call(this.ladders, n);
                },

                isSnakeStart(n) {
                    return Object.prototype.hasOwnProperty.call(this.snakes, n);
                },

                snakeOrLadderHoverClass(n) {
                    if (this.isLadderStart(n)) return 'hover:ring-4 hover:ring-emerald-300 hover:shadow-[0_0_26px_rgba(16,185,129,0.35)]';
                    if (this.isSnakeStart(n)) return 'hover:ring-4 hover:ring-rose-300 hover:shadow-[0_0_26px_rgba(244,63,94,0.35)]';
                    return 'hover:shadow-lg';
                },

                playerTokenStyle(player) {
                    const c = this.centerPct(player.pos);
                    const same = this.players.filter(x => x.pos === player.pos).map(x => x.id);
                    const at = same.indexOf(player.id);
                    const offsets = [
                        { x: 0, y: 0 },
                        { x: -14, y: -12 },
                        { x: 14, y: -12 },
                        { x: 0, y: 14 },
                    ];
                    const pick = offsets[at] || { x: 0, y: 0 };
                    return `left:${c.x}%; top:${c.y}%; transform: translate(calc(-50% + ${pick.x}px), calc(-50% + ${pick.y}px)); transition: left 220ms ease, top 220ms ease, transform 220ms ease;`;
                },

                tileBg(n) {
                    const accent = this.themes[this.theme]?.accent || '#10b981';
                    const hue = (n * 31) % 360;
                    const a = `hsl(${hue} 88% 96%)`;
                    const b = `hsl(${(hue + 18) % 360} 88% 92%)`;
                    return `background: linear-gradient(135deg, ${a}, ${b}); border-color: rgba(17,24,39,0.06);`;
                },

                startGame() {
                    this.players = [];
                    for (let i = 0; i < this.setup.playerCount; i++) {
                        const p = this.setup.players[i];
                        this.players.push({
                            id: i + 1,
                            name: p.name?.trim() || `Pemain ${i + 1}`,
                            token: p.token,
                            color: p.color,
                            pos: 1,
                            effect: '',
                        });
                    }
                    this.currentIndex = 0;
                    this.stage = 'playing';
                    this.history = [];
                    this.dice.value = 0;
                    this.dice.face = 1;
                    this.confetti.show = false;
                    this.confetti.pieces = [];
                    this.openTileEvent(1);
                    this.startTurnTimer();
                },

                currentPlayer() {
                    return this.players[this.currentIndex] || null;
                },

                startTurnTimer() {
                    if (this.turn.interval) clearInterval(this.turn.interval);
                    this.turn.remaining = this.turn.seconds;
                    this.turn.interval = setInterval(() => {
                        if (this.stage !== 'playing') return;
                        if (this.modal.open || this.rolling || this.animating) return;
                        this.turn.remaining = Math.max(0, this.turn.remaining - 1);
                        if (this.turn.remaining === 0) {
                            this.rollDice(true);
                        }
                    }, 1000);
                },

                nextTurn() {
                    if (this.stage !== 'playing') return;
                    this.currentIndex = (this.currentIndex + 1) % this.players.length;
                    this.startTurnTimer();
                },

                async rollDice(auto = false) {
                    if (this.stage !== 'playing') return;
                    if (this.modal.open || this.rolling || this.animating) return;
                    this.ensureAudio();
                    try { await this.audio.ctx?.resume?.(); } catch (_) {}

                    this.rolling = true;
                    this.dice.overlay = true;
                    this.dice.center = false;
                    this.dice.face = this.dice.face || 1;
                    this.playDiceSound();
                    setTimeout(() => (this.dice.center = true), 30);

                    let ticks = 0;
                    const finalVal = Math.floor(Math.random() * 6) + 1;
                    const spin = setInterval(() => {
                        this.dice.face = (this.dice.face % 6) + 1;
                        ticks++;
                        if (ticks % 4 === 0) this.playTone(220 + this.dice.face * 20, 60, 'square', 0.04);
                    }, 70);

                    setTimeout(async () => {
                        clearInterval(spin);
                        this.dice.value = finalVal;
                        this.dice.face = finalVal;
                        this.rolling = false;
                        await this.moveCurrentPlayer(finalVal, auto);
                        this.dice.overlay = false;
                        this.dice.center = false;
                    }, 980);
                },

                async moveCurrentPlayer(steps, auto) {
                    const p = this.currentPlayer();
                    if (!p) return;

                    if (p.pos + steps > this.end) {
                        this.history.unshift({
                            t: Date.now(),
                            text: `${p.name} melempar ${steps}, tapi melewati kotak ${this.end}.`,
                        });
                        this.nextTurn();
                        return;
                    }

                    this.animating = true;
                    const slow = (p.pos === this.end - 1 && steps === 1) || (p.pos + steps === this.end);
                    const stepDelay = slow ? 420 : 220;
                    const from = p.pos;
                    for (let i = 0; i < steps; i++) {
                        p.pos += 1;
                        await new Promise(r => setTimeout(r, stepDelay));
                    }
                    const landed = p.pos;
                    this.history.unshift({
                        t: Date.now(),
                        text: `${p.name} melempar ${steps}: ${from} → ${landed}.`,
                    });
                    this.animating = false;

                    if (p.pos === this.end) {
                        this.finishGame(p);
                        return;
                    }

                    this.openTileEvent(p.pos);
                },

                finishGame(p) {
                    this.stage = 'finished';
                    if (this.turn.interval) clearInterval(this.turn.interval);
                    this.turn.interval = null;
                    this.playWinSound();
                    this.launchConfetti();
                    this.openModal({
                        type: 'win',
                        tile: this.end,
                        title: 'Menang!',
                        text: `${p.name} mencapai kotak ${this.end} dan memenangkan permainan!`,
                    });
                    this.saveXp(250);
                },

                launchConfetti() {
                    const colors = ['#f59e0b', '#ef4444', '#22c55e', '#3b82f6', '#a855f7', '#ec4899'];
                    this.confetti.pieces = Array.from({ length: 140 }, (_, i) => {
                        const left = Math.random() * 100;
                        const delay = Math.random() * 0.25;
                        const dur = 1.9 + Math.random() * 0.9;
                        const size = 6 + Math.floor(Math.random() * 8);
                        const color = colors[i % colors.length];
                        const rot = Math.floor(Math.random() * 360);
                        return { id: i + 1, left, delay, dur, size, color, rot };
                    });
                    this.confetti.show = true;
                    setTimeout(() => {
                        this.confetti.show = false;
                        this.confetti.pieces = [];
                    }, 3200);
                },

                openModal(payload) {
                    this.stopChallengeTimer();
                    this.modal.open = true;
                    this.modal.type = payload.type || '';
                    this.modal.tile = payload.tile || 1;
                    this.modal.title = payload.title || '';
                    this.modal.text = payload.text || '';
                    this.modal.options = payload.options || null;
                    this.modal.correct = payload.correct || null;
                    this.modal.explanation = payload.explanation || '';
                    this.modal.selected = null;
                    this.modal.feedback = '';
                    this.modal.challengeSeconds = payload.challengeSeconds || 0;
                    this.modal.challengeRemaining = payload.challengeSeconds || 0;
                    this.modal.lockConfirm = !!payload.lockConfirm;
                    if (this.modal.challengeSeconds > 0) this.startChallengeTimer();
                },

                closeModal() {
                    this.stopChallengeTimer();
                    this.modal.open = false;
                    this.modal.type = '';
                    this.modal.selected = null;
                    this.modal.feedback = '';
                    this.modal.options = null;
                    this.modal.correct = null;
                    this.modal.explanation = '';
                    this.modal.challengeSeconds = 0;
                    this.modal.challengeRemaining = 0;
                    this.modal.lockConfirm = false;
                },

                startChallengeTimer() {
                    this.stopChallengeTimer();
                    this.modal.challengeRemaining = this.modal.challengeSeconds;
                    this.modal.challengeInterval = setInterval(() => {
                        this.modal.challengeRemaining = Math.max(0, this.modal.challengeRemaining - 1);
                        if (this.modal.challengeRemaining === 0) {
                            this.stopChallengeTimer();
                            if (this.modal.type === 'challenge' && this.modal.lockConfirm) this.modal.lockConfirm = false;
                        }
                    }, 1000);
                },

                stopChallengeTimer() {
                    if (this.modal.challengeInterval) clearInterval(this.modal.challengeInterval);
                    this.modal.challengeInterval = null;
                },

                answerOption(key) {
                    if (!this.modal.options || !this.modal.correct) return;
                    if (this.modal.feedback) return;
                    this.modal.selected = key;
                    if (key === this.modal.correct) {
                        this.modal.feedback = '✅ Jawaban benar!';
                    } else {
                        this.modal.feedback = '❌ Jawaban salah.';
                    }
                },

                async confirmModal() {
                    if (this.modal.lockConfirm) return;
                    const tile = this.modal.tile;
                    const p = this.currentPlayer();
                    const isLadder = this.isLadderStart(tile);
                    const isSnake = this.isSnakeStart(tile) && tile !== this.end;

                    const proceedTurn = () => {
                        this.closeModal();
                        if (this.stage === 'playing') this.nextTurn();
                    };

                    if (isLadder && p) {
                        const to = this.ladders[tile];
                        this.closeModal();
                        this.playLadderSound();
                        await this.animateJump(p, to, 'ladder');
                        this.history.unshift({ t: Date.now(), text: `🪜 ${p.name} naik tangga: ${tile} → ${to}.` });
                        if (p.pos === this.end) {
                            this.finishGame(p);
                            return;
                        }
                        this.nextTurn();
                        return;
                    }

                    if (isSnake && p) {
                        const to = this.snakes[tile];
                        this.closeModal();
                        this.playSnakeSound();
                        await this.animateJump(p, to, 'snake');
                        this.history.unshift({ t: Date.now(), text: `🐍 ${p.name} turun karena ular: ${tile} → ${to}.` });
                        this.nextTurn();
                        return;
                    }

                    proceedTurn();
                },

                async animateJump(player, to, kind) {
                    this.animating = true;
                    if (kind === 'snake') {
                        player.effect = 'swallow';
                        await new Promise(r => setTimeout(r, 420));
                        player.pos = to;
                        player.effect = 'pop';
                        await new Promise(r => setTimeout(r, 220));
                        player.effect = '';
                    } else {
                        player.effect = 'climb';
                        await new Promise(r => setTimeout(r, 160));
                        player.pos = to;
                        await new Promise(r => setTimeout(r, 460));
                        player.effect = '';
                    }
                    this.animating = false;
                },

                openTileEvent(tile) {
                    const e = this.eventForTile(tile);
                    this.openModal(e);
                },

                eventForTile(tile) {
                    const makeMcq = (title, question, options, correct, explanation) => ({
                        type: 'mcq',
                        tile,
                        title,
                        text: question,
                        options,
                        correct,
                        explanation,
                    });

                    const makeChallenge = (title, text, seconds = 0, lock = false) => ({
                        type: 'challenge',
                        tile,
                        title,
                        text,
                        challengeSeconds: seconds,
                        lockConfirm: lock && seconds > 0,
                    });

                    if (tile === 1) return { type: 'info', tile, title: 'START', text: 'Selamat datang! Permainan dimulai!' };
                    if (tile === 2) return { type: 'info', tile, title: 'PERKENALAN', text: 'Perkenalkan dirimu kepada pemain lain!' };
                    if (tile === 3) return makeMcq('PILIHAN GANDA', 'Cara menunjukkan cinta kepada diri sendiri adalah…', {
                        A: 'Membandingkan diri dengan orang lain',
                        B: 'Menjaga pergaulan dan masa depan',
                        C: 'Mengikuti semua kemauan teman',
                        D: 'Mengabaikan kesehatan',
                    }, 'B', 'Cinta diri berarti menjaga diri, memilih pergaulan sehat, dan merawat masa depan.');
                    if (tile === 4) return makeMcq('PILIHAN GANDA', 'Dalam sebuah keluarga, ayah memiliki tanggung jawab untuk…', {
                        A: 'Membiarkan anak berkembang tanpa arahan',
                        B: 'Menyerahkan seluruh tanggung jawab kepada ibu',
                        C: 'Menjadi teladan yang baik bagi anak-anaknya',
                        D: 'Menghindari komunikasi dengan keluarga',
                    }, 'C', 'Ayah sebagai teladan dan pendukung akan membentuk rasa aman dan arah yang baik bagi anak.');
                    if (tile === 5) return makeChallenge('MITOS ATAU FAKTA', '“Laki-laki tidak boleh menangis” — Mitos atau Fakta? Jawab cepat dan berikan alasanmu!', 10, true);
                    if (tile === 6) return { type: 'ladder', tile, title: '🪜 TANGGA', text: 'Token naik! Tampilkan animasi naik tangga.' };
                    if (tile === 7) return makeMcq('PILIHAN GANDA', 'Waktu tidur yang cukup bagi remaja adalah…', {
                        A: '3–4 jam per hari',
                        B: '5–6 jam per hari',
                        C: '8–10 jam per hari',
                        D: '12–14 jam per hari',
                    }, 'C', 'Tidur 8–10 jam membantu fokus, mood stabil, dan pemulihan tubuh.');
                    if (tile === 8) return makeChallenge('ROLEPLAY', 'Peragakan situasi: Kamu mendapat nilai jelek dan harus memberi tahu ayah. Durasi 30 detik!', 30, true);
                    if (tile === 9) return makeChallenge('TANTANGAN', 'Berikan satu pantun tentang remaja!', 15, true);
                    if (tile === 10) return makeMcq('PILIHAN GANDA', 'Contoh sikap cinta dan kasih sayang dalam keluarga yang tepat adalah…', {
                        A: 'Mengabaikan anggota keluarga',
                        B: 'Sering bertengkar dengan keluarga',
                        C: 'Tidak peduli dengan keluarga',
                        D: 'Saling membantu sesama keluarga',
                    }, 'D', 'Kasih sayang terlihat dari dukungan dan bantuan di rumah.');
                    if (tile === 11) return { type: 'ladder', tile, title: '🪜 TANGGA', text: 'Token naik! Tampilkan animasi naik tangga.' };
                    if (tile === 12) return makeMcq('PILIHAN GANDA', 'Kekurangan gizi jangka panjang pada remaja dapat mengakibatkan…', {
                        A: 'Stunting dan daya tahan tubuh menurun',
                        B: 'Energi selalu bertambah',
                        C: 'Pertumbuhan optimal',
                        D: 'Tubuh menjadi lebih kuat',
                    }, 'A', 'Kurang gizi berdampak pada pertumbuhan dan imunitas.');
                    if (tile === 13) return makeChallenge('TANTANGAN FISIK', 'Lakukan: 5 push-up + 10 detik peregangan sekarang!', 20, true);
                    if (tile === 14) return makeMcq('PILIHAN GANDA', 'Penyakit IMS yang paling dikenal dan menyerang sistem kekebalan tubuh adalah…', {
                        A: 'HIV/AIDS',
                        B: 'Hepatitis B',
                        C: 'Sifilis',
                        D: 'Gonore',
                    }, 'A', 'HIV menyerang sistem kekebalan tubuh dan perlu pencegahan serta edukasi yang tepat.');
                    if (tile === 15) return makeChallenge('FAST ANSWER', 'Sebutkan 3 cara menjaga kesehatan reproduksi dalam 10 detik!', 10, true);
                    if (tile === 16) return makeMcq('PILIHAN GANDA', 'Usia ideal menikah adalah…', {
                        A: '19 tahun bagi laki-laki dan perempuan',
                        B: '21 tahun bagi laki-laki dan 25 tahun bagi perempuan',
                        C: '25 tahun bagi laki-laki dan 21 tahun bagi perempuan',
                        D: '21 tahun bagi laki-laki dan perempuan',
                    }, 'C', 'Usia menikah ideal mempertimbangkan kesiapan fisik, mental, dan ekonomi.');
                    if (tile === 17) return makeChallenge('TANTANGAN', 'Selama 30 detik, sebutkan kegiatan produktif sebanyak mungkin selain bermain HP!', 30, true);
                    if (tile === 18) return makeChallenge('YEL-YEL', 'Waktunya yel-yel kelompok! Tampilkan semangat kalian!', 15, true);
                    if (tile === 19) return makeMcq('PILIHAN GANDA', 'Kepanjangan dari NAPZA adalah…', {
                        A: 'Narkotika Psikologo dan Zat Adiktif',
                        B: 'Narkotika Psikotropika dan Zat Adiktif',
                        C: 'Narkoba Psikotropika dan Alkohol',
                        D: 'Narkotika Pengobatan dan Zat Adiktif',
                    }, 'B', 'NAPZA adalah Narkotika, Psikotropika, dan Zat Adiktif.');
                    if (tile === 20) return { type: 'ladder', tile, title: '🪜 TANGGA', text: 'Token naik! Tampilkan animasi naik tangga.' };
                    if (tile === 21) return makeChallenge('REFLEKSI', 'Sebutkan berapa jam rata-rata kamu menggunakan HP setiap hari. Jika lebih dari 6 jam, ceritakan aplikasi yang paling sering digunakan!', 20, true);
                    if (tile === 22) return makeMcq('PILIHAN GANDA', 'Seorang korban bullying dijauhi teman, dipukul di sekolah, dan difitnah di media sosial. Jenis bullying yang dialami adalah…', {
                        A: 'Verbal, sosial, dan fisik',
                        B: 'Verbal dan sosial saja',
                        C: 'Fisik saja',
                        D: 'Fisik, sosial, siber',
                    }, 'D', 'Bullying bisa terjadi secara fisik, sosial, dan siber sekaligus.');
                    if (tile === 23) return makeMcq('PILIHAN GANDA', 'Saat menstruasi, remaja putri sebaiknya meminum tablet tambah darah sebanyak…', {
                        A: '1x seminggu',
                        B: '1x setiap hari',
                        C: '1x selama menstruasi',
                        D: 'Tidak meminum TTD',
                    }, 'A', 'TTD umumnya dianjurkan 1x seminggu untuk pencegahan anemia pada remaja putri.');
                    if (tile === 24) return makeMcq('PILIHAN GANDA', 'Kepanjangan dari PIK-R adalah…', {
                        A: 'Pusat Informasi dan Konsultasi Remaja',
                        B: 'Pusat Informasi dan Konsultasi Remaja',
                        C: 'Pusat Informasi dan Konseling Remaja',
                        D: 'Pusat Ilmu dan Kesehatan Remaja',
                    }, 'C', 'PIK-R adalah Pusat Informasi dan Konseling Remaja.');
                    if (tile === 25) return makeChallenge('CERITA', 'Sebutkan pekerjaan atau cita-cita yang ingin kamu capai!', 15, true);
                    if (tile === 26) return makeChallenge('TANTANGAN', 'Dilarang ketawa selama 30 detik! Pemain lain boleh berusaha membuatmu tertawa!', 30, true);
                    if (tile === 27) return { type: 'snake', tile, title: '🐍 ULAR', text: 'Token turun! Tampilkan animasi ular menelan token.' };
                    if (tile === 28) return makeMcq('PILIHAN GANDA', 'Alat kontrasepsi adalah alat atau metode yang digunakan untuk…', {
                        A: 'Mencegah kehamilan',
                        B: 'Menyembuhkan penyakit',
                        C: 'Menambah kesuburan',
                        D: 'Mengobati infeksi',
                    }, 'A', 'Kontrasepsi membantu mencegah kehamilan dan merencanakan keluarga.');
                    if (tile === 29) return { type: 'snake', tile, title: '🐍 ULAR', text: 'Token turun! Tampilkan animasi ular menelan token.' };
                    if (tile === 30) return makeChallenge('LANJUTKAN KALIMAT', '“Remaja yang hebat adalah remaja yang… (lanjutkan kalimatnya!)”', 15, true);
                    if (tile === 31) return makeMcq('PILIHAN GANDA', 'Dalam mengatur keuangan, prioritas yang tepat adalah…', {
                        A: 'Keinginan terlebih dahulu baru kebutuhan',
                        B: 'Menghabiskan semua uang',
                        C: 'Menabung tanpa pengeluaran',
                        D: 'Kebutuhan terlebih dahulu baru keinginan',
                    }, 'D', 'Utamakan kebutuhan, lalu kelola keinginan agar keuangan lebih sehat.');
                    if (tile === 32) return makeMcq('PILIHAN GANDA', 'Dampak positif komunikasi yang baik antara ayah dan anak adalah…', {
                        A: 'Anak menjadi takut berbicara',
                        B: 'Anak merasa tidak dihargai',
                        C: 'Anak lebih percaya diri dan terbuka',
                        D: 'Anak menjadi pendiam selamanya',
                    }, 'C', 'Komunikasi sehat membangun rasa percaya diri dan keterbukaan.');
                    if (tile === 33) return makeChallenge('TANTANGAN', 'Sebutkan 5: Buah / Profesi / Kebiasaan sehat — pilih salah satu dan sebutkan 5!', 20, true);
                    if (tile === 34) return { type: 'snake', tile, title: '🐍 ULAR', text: 'Token turun! Tampilkan animasi ular menelan token.' };
                    if (tile === 35) return { type: 'finish', tile, title: 'FINISH', text: 'Kotak kemenangan!' };
                    return { type: 'info', tile, title: `Kotak ${tile}`, text: 'Lanjutkan permainan.' };
                },

                async saveXp(amount) {
                    try {
                        const res = await fetch('{{ route('games.complete') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                xp: amount,
                                game: 'Ular Tangga'
                            })
                        });
                        if (!res.ok) return;
                        this.sessionXp += amount;
                    } catch (_) {}
                },
            }
        }
    </script>

    <div class="py-10" x-data="snlGame()" x-init="init()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden">
                <div class="p-6 md:p-8 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <div class="text-sm font-black uppercase tracking-wider text-gray-500">Ular Tangga</div>
                            <div class="text-3xl md:text-4xl font-extrabold text-ui-dark">Grid 1–35</div>
                            <div class="mt-2 text-gray-600">Mainkan 2–4 pemain lokal, pilih token, lempar dadu, dan selesaikan event!</div>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex items-center gap-2 bg-gray-50 border border-gray-100 rounded-2xl px-4 py-3 shadow-sm">
                                <div class="text-sm font-bold text-gray-500">Tema</div>
                                <select x-model="theme" class="rounded-xl border-gray-200 text-sm font-bold focus:ring-indigo-500 focus:border-indigo-500">
                                    <template x-for="(t, k) in themes" :key="k">
                                        <option :value="k" x-text="t.label"></option>
                                    </template>
                                </select>
                            </div>
                            <button type="button" @click="setMuted(!muted)"
                                class="snl-btn snl-btn-secondary snl-btn-icon">
                                <span class="text-xl" x-text="muted ? '🔇' : '🔊'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                        <div class="relative lg:col-span-2">
                            <div class="relative w-full rounded-[2rem] border border-gray-100 shadow-lg overflow-hidden"
                                :style="themes[theme].board">
                                <div class="p-4 md:p-6">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-2xl snl-glass border border-gray-100 shadow flex items-center justify-center text-xl">🎲</div>
                                            <div>
                                                <div class="text-sm font-black uppercase tracking-wider text-gray-500">Giliran</div>
                                                <div class="text-xl font-extrabold text-ui-dark" x-text="stage === 'playing' ? currentPlayer()?.name : '—'"></div>
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-3">
                                            <div class="px-4 py-2 rounded-2xl snl-glass border border-gray-100 shadow text-sm font-bold text-gray-700">
                                                Kotak akhir: <span class="font-black" x-text="end"></span>
                                            </div>
                                            <div class="px-4 py-2 rounded-2xl snl-glass border border-gray-100 shadow text-sm font-bold text-gray-700">
                                                Timer: <span class="font-black" x-text="turn.remaining"></span>s
                                            </div>
                                        </div>
                                    </div>

                                    <div class="relative w-full rounded-[1.5rem] border border-gray-100 bg-white/60 shadow-inner overflow-hidden"
                                        style="height: clamp(360px, 62vw, 620px); min-height: 360px;">
                                        <svg class="absolute inset-0 w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                            <defs>
                                                <linearGradient id="ladderGrad" x1="0" y1="0" x2="1" y2="1">
                                                    <stop offset="0%" stop-color="#10b981" stop-opacity="0.85"></stop>
                                                    <stop offset="100%" stop-color="#34d399" stop-opacity="0.85"></stop>
                                                </linearGradient>
                                                <linearGradient id="snakeGrad" x1="0" y1="1" x2="1" y2="0">
                                                    <stop offset="0%" stop-color="#fb7185" stop-opacity="0.85"></stop>
                                                    <stop offset="100%" stop-color="#ef4444" stop-opacity="0.85"></stop>
                                                </linearGradient>
                                            </defs>
                                            <template x-for="[from, to] in Object.entries(ladders)" :key="'lad-'+from">
                                                <path
                                                    :d="(() => { const a=centerPct(parseInt(from)); const b=centerPct(parseInt(to)); const cx=(a.x+b.x)/2 + 2; const cy=(a.y+b.y)/2 - 4; return `M ${a.x} ${a.y} Q ${cx} ${cy} ${b.x} ${b.y}`; })()"
                                                    stroke="url(#ladderGrad)" stroke-width="2.6" fill="none" stroke-linecap="round"
                                                    style="animation: snl-glow 1.9s ease-in-out infinite;">
                                                </path>
                                            </template>
                                            <template x-for="[from, to] in Object.entries(snakes)" :key="'snk-'+from">
                                                <path
                                                    :d="(() => { const a=centerPct(parseInt(from)); const b=centerPct(parseInt(to)); const cx=(a.x+b.x)/2 - 3; const cy=(a.y+b.y)/2 + 4; return `M ${a.x} ${a.y} Q ${cx} ${cy} ${b.x} ${b.y}`; })()"
                                                    stroke="url(#snakeGrad)" stroke-width="2.8" fill="none" stroke-linecap="round"
                                                    stroke-dasharray="2.4 2.2"
                                                    style="animation: snl-glow-rose 2.2s ease-in-out infinite;">
                                                </path>
                                            </template>
                                        </svg>

                                        <div class="absolute inset-0 grid gap-2 p-3 md:p-4"
                                            :style="`grid-template-columns: repeat(${cols}, 1fr); grid-template-rows: repeat(${rows}, 1fr);`">
                                            <template x-for="n in cellsForRender()" :key="n">
                                                <div
                                                    class="relative rounded-2xl border overflow-hidden flex items-center justify-center transition-all duration-200"
                                                    :class="snakeOrLadderHoverClass(n)"
                                                    :style="tileBg(n)">
                                                    <div class="absolute top-2 left-2 text-[11px] md:text-xs font-black text-gray-500/60" x-text="n"></div>
                                                    <div class="absolute bottom-2 right-2 flex items-center gap-1">
                                                        <template x-if="isLadderStart(n)">
                                                            <div class="text-emerald-700 bg-emerald-50/80 border border-emerald-200/70 px-2 py-1 rounded-xl text-[10px] font-black">🪜</div>
                                                        </template>
                                                        <template x-if="isSnakeStart(n)">
                                                            <div class="text-rose-700 bg-rose-50/80 border border-rose-200/70 px-2 py-1 rounded-xl text-[10px] font-black">🐍</div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                        <div class="absolute inset-0 pointer-events-none">
                                            <template x-for="(p, idx) in players" :key="p.id">
                                                <div
                                                    class="absolute"
                                                    :style="playerTokenStyle(p)">
                                                    <div
                                                        class="relative flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-2xl shadow-xl border-4 border-white"
                                                        :style="`background: ${p.color};`"
                                                        :class="p.effect === 'swallow' ? 'opacity-0' : ''"
                                                    >
                                                        <div class="absolute inset-0 rounded-2xl"
                                                            :style="p.effect === 'climb' ? 'animation: snl-climb 0.7s ease-in-out' : ''"></div>
                                                        <div class="text-xl md:text-2xl select-none" x-text="p.token"></div>
                                                    </div>
                                                    <div x-show="p.effect === 'swallow'"
                                                        class="absolute w-10 h-10 md:w-12 md:h-12 rounded-2xl bg-black/10 border-4 border-white shadow-xl"
                                                        style="animation: snl-swallow 0.45s ease-in-out forwards;"></div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    @click="rollDice(false)"
                                    x-show="stage === 'playing'"
                                    class="absolute bottom-5 right-5 z-[60] snl-btn snl-btn-primary snl-btn-icon hover:scale-105"
                                    style="width: 4rem; min-width: 4rem; height: 4rem; border: 1px solid rgba(255,255,255,0.3);"
                                    :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #1f2937);`">
                                    🎲
                                </button>
                            </div>

                            <div x-show="dice.overlay" class="fixed inset-0 z-[9999] pointer-events-none">
                                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
                                <div
                                    class="absolute left-1/2 top-1/2 w-24 h-24 rounded-[1.6rem] shadow-2xl border-4 border-white/70 flex items-center justify-center text-5xl font-black text-white"
                                    :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #111827);`"
                                    style="animation: snl-dice-roll 1.0s ease-out;">
                                    <span x-text="['⚀','⚁','⚂','⚃','⚄','⚅'][dice.face-1]"></span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[2rem] shadow-lg border border-gray-100 overflow-hidden lg:col-span-1">
                            <div class="p-6 border-b border-gray-100">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm font-black uppercase tracking-wider text-gray-500">Riwayat Giliran</div>
                                        <div class="text-2xl font-extrabold text-ui-dark">Langkah Pemain</div>
                                    </div>
                                    <div class="px-3 py-2 rounded-2xl bg-gray-50 border border-gray-100 text-sm font-black text-gray-700">
                                        <span x-text="players.length"></span> pemain
                                    </div>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="space-y-3 max-h-[420px] overflow-auto pr-1">
                                    <template x-if="history.length === 0">
                                        <div class="text-gray-500 text-sm">Belum ada langkah.</div>
                                    </template>
                                    <template x-for="h in history" :key="h.t">
                                        <div class="rounded-2xl border border-gray-100 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-700">
                                            <div x-text="h.text"></div>
                                        </div>
                                    </template>
                                </div>

                                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <button type="button"
                                        x-show="stage !== 'playing'"
                                        @click="stage='setup'"
                                        class="snl-btn snl-btn-dark snl-btn-block">
                                        Atur Ulang
                                    </button>
                                    <button type="button"
                                        x-show="stage === 'playing'"
                                        @click="rollDice(false)"
                                        class="snl-btn snl-btn-primary snl-btn-block"
                                        :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #1f2937);`">
                                        Lempar Dadu
                                    </button>
                                    <a href="{{ route('games.index') }}"
                                        class="snl-btn snl-btn-secondary snl-btn-block">
                                        Menu Game
                                    </a>
                                    <button type="button"
                                        @click="setMuted(!muted)"
                                        class="snl-btn snl-btn-muted snl-btn-block">
                                        <span x-text="muted ? 'Unmute' : 'Mute'"></span>
                                    </button>
                                </div>

                                <div class="mt-6 rounded-2xl border border-gray-100 bg-white p-4">
                                    <div class="text-sm font-black uppercase tracking-wider text-gray-500">Pemain</div>
                                    <div class="mt-3 space-y-2">
                                        <template x-for="(p, i) in players" :key="'p-'+p.id">
                                            <div class="flex items-center justify-between rounded-2xl bg-gray-50 border border-gray-100 px-4 py-3 gap-3">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-10 h-10 rounded-2xl border-4 border-white shadow" :style="`background:${p.color};`"></div>
                                                    <div>
                                                        <div class="font-extrabold text-gray-900">
                                                            <span x-text="p.token"></span>
                                                            <span class="ml-2" x-text="p.name"></span>
                                                        </div>
                                                        <div class="text-xs font-bold text-gray-500">Posisi: <span x-text="p.pos"></span></div>
                                                    </div>
                                                </div>
                                                <div x-show="stage==='playing' && i===currentIndex" class="text-xs font-black bg-indigo-600 text-white px-3 py-1 rounded-full">AKTIF</div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template x-teleport="body">
            <div x-show="stage === 'setup'" class="fixed inset-0 z-[9999]">
                <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm"></div>
                <div class="absolute inset-0 overflow-y-auto">
                    <div class="min-h-full flex items-center justify-center p-4 md:p-6">
                        <div class="w-full max-w-6xl bg-white rounded-[2.5rem] shadow-2xl border border-white/20 overflow-hidden">
                            <div class="p-6 md:p-8 border-b border-gray-100 bg-gradient-to-r from-white to-slate-50">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <div class="text-sm font-black uppercase tracking-wider text-gray-500">Pengaturan</div>
                                        <div class="text-3xl md:text-4xl font-extrabold text-ui-dark">Pilih Pemain & Token</div>
                                        <div class="mt-2 text-gray-600">Pilih 2–4 pemain lokal, lalu mulai permainan.</div>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="(t, k) in themes" :key="'setup-theme-'+k">
                                            <button type="button"
                                                @click="theme = k"
                                                class="snl-btn text-sm"
                                                :class="theme === k ? 'border-indigo-500 bg-indigo-50 text-indigo-700 shadow-sm' : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'">
                                                <span x-text="t.label"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 md:p-8">
                                <div class="grid grid-cols-1 xl:grid-cols-[320px_1fr] gap-6 md:gap-8 items-start">
                                    <div class="rounded-[2rem] snl-setup-card p-6">
                                        <div class="text-sm font-black uppercase tracking-wider text-gray-500">Jumlah Pemain</div>
                                        <select x-model.number="setup.playerCount"
                                            class="mt-3 w-full rounded-2xl border-gray-200 text-base font-black h-12 focus:ring-indigo-500 focus:border-indigo-500">
                                            <option :value="2">2 pemain</option>
                                            <option :value="3">3 pemain</option>
                                            <option :value="4">4 pemain</option>
                                        </select>
                                        <div class="mt-6 rounded-[1.5rem] border border-gray-100 bg-white p-5 shadow-sm">
                                            <div class="text-sm font-black text-gray-800">Aturan cepat</div>
                                            <div class="mt-3 space-y-2 text-sm text-gray-600 leading-6">
                                                <div>Timer habis: dadu dilempar otomatis.</div>
                                                <div>Kotak 🪜 membuat token naik.</div>
                                                <div>Kotak 🐍 membuat token turun.</div>
                                            </div>
                                        </div>
                                        <div class="mt-6 rounded-[1.5rem] border border-gray-100 bg-white p-5 shadow-sm">
                                            <div class="text-sm font-black text-gray-800">Tips tampilan</div>
                                            <div class="mt-3 text-sm text-gray-600 leading-6">
                                                Gunakan nama singkat agar kartu pemain terlihat lebih rapi dan tidak sempit.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        <template x-for="i in setup.playerCount" :key="'setup-'+i">
                                            <div class="rounded-[2rem] snl-setup-card p-6">
                                                <div class="flex items-center justify-between gap-4">
                                                    <div>
                                                        <div class="text-lg font-extrabold text-gray-900">Pemain <span x-text="i"></span></div>
                                                        <div class="text-sm text-gray-500 font-semibold">Pilih nama dan karakter token</div>
                                                    </div>
                                                    <div class="w-12 h-12 rounded-2xl border-4 border-white shadow-md flex items-center justify-center text-xl"
                                                        :style="`background:${setup.players[i-1].color};`">
                                                        <span x-text="setup.players[i-1].token"></span>
                                                    </div>
                                                </div>
                                                <div class="mt-5">
                                                    <div class="text-xs font-black uppercase tracking-wider text-gray-500">Nama</div>
                                                    <input type="text" x-model="setup.players[i-1].name"
                                                        class="mt-2 w-full rounded-2xl border-gray-200 font-bold h-12 px-4 focus:ring-indigo-500 focus:border-indigo-500"
                                                        :placeholder="`Pemain ${i}`" />
                                                </div>
                                                <div class="mt-5">
                                                    <div class="text-xs font-black uppercase tracking-wider text-gray-500">Token</div>
                                                    <div class="mt-3 grid grid-cols-4 gap-3">
                                                        <template x-for="t in tokens" :key="t.token + '-' + i">
                                                            <button type="button"
                                                                @click="setup.players[i-1].token = t.token; setup.players[i-1].color = t.color;"
                                                                class="snl-token-choice rounded-2xl border font-black shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center justify-center"
                                                                :class="setup.players[i-1].token === t.token ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-100' : 'border-gray-200 bg-white'">
                                                                <span class="text-[28px] leading-none" x-text="t.token"></span>
                                                            </button>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 md:p-8 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <button type="button" @click="setMuted(!muted)"
                                    class="snl-btn snl-btn-secondary">
                                    <span x-text="muted ? '🔇 Suara Off' : '🔊 Suara On'"></span>
                                </button>
                                <button type="button" @click="startGame()"
                                    class="snl-btn snl-btn-primary"
                                    style="min-width: 220px;"
                                    :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #1f2937);`">
                                    Mulai Game
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-teleport="body">
            <div x-show="confetti.show" class="fixed inset-0 z-[9998] pointer-events-none">
                <template x-for="p in confetti.pieces" :key="'c-'+p.id">
                    <div class="absolute top-0"
                        :style="`left:${p.left}%; width:${p.size}px; height:${Math.max(6, p.size - 2)}px; background:${p.color}; transform: rotate(${p.rot}deg); animation: snl-confetti ${p.dur}s linear ${p.delay}s forwards; border-radius: 6px; opacity: 0;`"></div>
                </template>
            </div>
        </template>

        <template x-teleport="body">
            <div x-show="modal.open" class="fixed inset-0 z-[10000]" aria-modal="true" role="dialog">
                <div class="absolute inset-0 bg-gray-900/70 backdrop-blur-sm"></div>
                <div class="absolute inset-0 flex items-center justify-center p-4 md:p-6">
                    <div class="w-full max-w-4xl bg-white rounded-[2.5rem] shadow-2xl border border-white/20 overflow-hidden">
                        <div class="px-6 py-6 md:px-8 md:py-7" :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #1f2937);`">
                            <div class="flex items-start justify-between gap-6">
                                <div>
                                    <div class="text-xs md:text-sm font-black uppercase tracking-[0.18em] text-white/80">Kotak <span x-text="modal.tile"></span></div>
                                    <div class="mt-2 text-3xl md:text-4xl font-extrabold text-white leading-tight" x-text="modal.title"></div>
                                </div>
                                <div class="w-14 h-14 md:w-16 md:h-16 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-3xl md:text-4xl font-black text-white/90 shrink-0"
                                    x-text="modal.type === 'mcq' ? '❓' : (modal.type === 'ladder' ? '🪜' : (modal.type === 'snake' ? '🐍' : (modal.type === 'win' ? '🏆' : '📌')))"></div>
                            </div>
                        </div>

                        <div class="px-6 py-6 md:px-8 md:py-8">
                            <div class="max-w-3xl text-xl md:text-[1.7rem] font-bold text-gray-900 leading-relaxed" x-text="modal.text"></div>

                            <div x-show="modal.type === 'mcq'" class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <template x-for="(val, key) in modal.options" :key="'opt-'+key">
                                    <button type="button"
                                        @click="answerOption(key)"
                                        class="text-left rounded-[1.5rem] border px-5 py-5 min-h-[128px] font-bold shadow-sm hover:shadow-md transition-all flex flex-col justify-start"
                                        :class="modal.selected === key ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200 bg-white'">
                                        <div class="text-xs md:text-sm font-black uppercase tracking-wider text-gray-500 mb-3">Pilihan <span x-text="key"></span></div>
                                        <div class="text-lg md:text-[1.65rem] text-gray-900 leading-relaxed" x-text="val"></div>
                                    </button>
                                </template>
                            </div>

                            <div x-show="modal.type === 'mcq' && modal.feedback" class="mt-6 rounded-[1.5rem] border border-gray-100 bg-gray-50 p-5 md:p-6">
                                <div class="text-lg md:text-xl font-extrabold text-gray-900 leading-relaxed" x-text="modal.feedback"></div>
                                <div class="mt-2 text-base md:text-lg text-gray-700 font-semibold leading-relaxed" x-text="modal.explanation"></div>
                            </div>

                            <div x-show="modal.type === 'challenge' && modal.challengeSeconds > 0" class="mt-6 flex items-center justify-between rounded-[1.5rem] border border-gray-100 bg-gray-50 px-5 py-4 md:px-6 md:py-5">
                                <div class="text-sm md:text-base font-black text-gray-600 uppercase tracking-wider">Timer Tantangan</div>
                                <div class="text-2xl md:text-3xl font-black text-gray-900"><span x-text="modal.challengeRemaining"></span>s</div>
                            </div>

                            <div x-show="modal.type === 'ladder'" class="mt-6 rounded-[1.5rem] border border-emerald-100 bg-emerald-50 p-5 md:p-6 text-base md:text-lg font-bold text-emerald-900 leading-relaxed">
                                Naik dari <span class="font-black" x-text="modal.tile"></span> ke <span class="font-black" x-text="ladders[modal.tile]"></span>.
                            </div>
                            <div x-show="modal.type === 'snake' && modal.tile !== end" class="mt-6 rounded-[1.5rem] border border-rose-100 bg-rose-50 p-5 md:p-6 text-base md:text-lg font-bold text-rose-900 leading-relaxed">
                                Turun dari <span class="font-black" x-text="modal.tile"></span> ke <span class="font-black" x-text="snakes[modal.tile]"></span>.
                            </div>

                            <div x-show="modal.type === 'win'" class="mt-6 rounded-[1.5rem] border border-yellow-100 bg-yellow-50 p-5 md:p-6 text-base md:text-lg font-bold text-yellow-900 leading-relaxed">
                                Perayaan kemenangan dimulai!
                            </div>
                        </div>

                        <div class="p-6 md:p-8 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm md:text-base font-bold text-gray-600 leading-6" x-show="modal.type === 'mcq' && !modal.feedback">Pilih jawaban A-D untuk melihat hasil.</div>
                                <div class="text-sm md:text-base font-bold text-gray-600 leading-6" x-show="modal.type === 'challenge' && modal.lockConfirm">Selesaikan sampai timer habis untuk lanjut.</div>
                            </div>
                            <div class="w-full sm:w-auto flex flex-col sm:flex-row sm:items-center justify-end gap-3">
                                <button type="button"
                                    x-show="modal.type === 'win'"
                                    @click="closeModal(); stage='setup';"
                                    class="snl-btn snl-btn-secondary"
                                    style="width: 100%; min-width: 148px;"
                                    Main Lagi
                                </button>
                                <button type="button"
                                    @click="confirmModal()"
                                    class="snl-btn snl-btn-primary disabled:opacity-60 disabled:cursor-not-allowed"
                                    style="width: 100%; min-width: 148px;"
                                    :disabled="modal.type === 'mcq' && !modal.feedback || modal.lockConfirm"
                                    :style="`background: linear-gradient(135deg, ${themes[theme].accent}, #1f2937);`">
                                    Lanjut
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
</x-app-layout>

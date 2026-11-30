# Handoff: Zumbalu — Zumba DVD Workout & Motivation Companion (PWA)

## Overview
Zumbalu is a friendly, clutter-free PWA used next to an external DVD/TV setup. It acts as cue sheet, smart session coach, stop/start timer, progress tracker and personal reward bank. **All UI copy is German** (exact strings are in the screenshots and in `source/`). Target stack: **Laravel PWA** (Blade components + Alpine/Livewire or similar; your choice).

## About the Design Files
Everything in `source/` is a **design reference built in HTML** (Design Components, `*.dc.html`). It shows the intended look and behavior. It is **not production code to copy**. Recreate the screens in the Laravel codebase using its established patterns (Blade components, Tailwind/CSS, etc.). To view the references: open `source/Zumbalu UI Mockups.dc.html` in a browser (it needs `source/support.js` next to it and loads Figtree from Google Fonts for preview only).

## Fidelity
**High-fidelity.** Final colors, typography, spacing, copy and states. Recreate pixel-accurately. Interactions (not clickable in the mockups) are specified below.

`screenshots/` holds one PNG per frame (26). They are DOM re-renders, so text wrapping can differ by a few px from the live HTML. When in doubt, the HTML is the source of truth.

## Theme
**Dark mode is the default** (palette supplied by the client: `#272727`, `#747474`, `#FF652F`, `#FFE400`, `#14A76C`). The earlier light theme is kept in `source/light/` (same structure, light tokens) if a light mode is added later. Implement tokens as CSS variables so both themes can be switched.

## Design Tokens (dark, default)
Colors
- `--bg` #1B1B1B (app background) · page/canvas #111111
- `--surface` #272727 (cards, inputs, nav) · `--surface-2` #363636 (tracks, soft fills)
- `--line` #383838 (card borders) · `--line-soft` #363636 (list dividers) · `--field-border` #4A4A4A · `--field-strong` #747474
- `--text` #F4F4F2 · `--text-2` #CFCFCF · `--muted` #A8A8A8 (muted text on #272727 ≥ 4.5:1)
- Action / energy — `--orange` #FF652F (buttons, ring, selected), tint `#44302A`, text-on-dark `#FF8A5C`, text on orange `#1B1B1B`
- Rewards / points / pause — `--yellow` #FFE400, tint `#413D1E`
- Progress / completed minutes — `--green` #14A76C (fills), tint `#243C32`, text `#5FD6A0`
- Destructive — `--red` #FF7A85 (text/icons), tint `#44272B`; solid delete button uses `#B02A3B` w/ light text
- Scrim `rgba(0,0,0,.6–.65)`
Difficulty (badge + disc): Locker/Einstieg = green (1 dot), Mittel = yellow (2 dots), Power/Choreo = orange (3 dots). Never color alone — always dots + text.

Typography — **Figtree** (self-host WOFF2, no CDN; weights 400–800). Always `font-variant-numeric: tabular-nums` for timer, minutes, points, durations.
- Timer 70px (mobile) / 110px (desktop) / 800, letter-spacing -0.04em
- H1 30px mobile, 32–36px tablet/desktop, 800, -0.025em
- Card title 17–25px 800 · body 15–16px · labels 14px 700 · captions ≥ 12.5px
Spacing: 4/8 base; page padding 20 (mobile) / 24 (tablet) / 36–40 (desktop); card gap 12–16.
Radius: cards 22–28, inputs 14–16, buttons 16–18, pills 99, dialogs 28, sheets 28 (top).
Shadows: primary button `0 10px 20px -10px rgba(255,101,47,.7)`; dialogs `0 30px 60px -20px rgba(0,0,0,.5)`.
Touch targets ≥ 44px (primary buttons 54–56, pause button 88–96).

## Layout system
- Mobile 390×844: top bar 64 (logo left, avatar/menu pill 44 high right), content scrolls, bottom nav ~84 (4 items: Heute, Timer, DVDs, Fortschritt; active = orange tint pill + bold label).
- Tablet 768×1024: left **rail** 96px (icons + 12.5px labels, avatar + "Abmelden" at bottom), content 2 columns where helpful.
- Desktop 1440×900: left **sidebar** 248px (logo, 4 nav items 52px high, user card with "Abmelden"), content padded 36/40, multi-column grids.

## Screens

### A — Anmeldung (A1–A7)
Centered card (max 440px) on a background with soft decorative circles. Logo (large) + tagline "Dein Zumba-Begleiter für gute Laune und kleine Schritte."
- **A1 Anmelden**: h1 "Anmelden", sub "Schön, dass du wieder da bist."; fields *E-Mail-Adresse*, *Passwort* (56px high, show/hide eye toggle 44px), checkbox *Angemeldet bleiben*, primary CTA *Anmelden* (56px), link *Passwort vergessen?*.
- **A2 Fehlerzustand**: alert banner (`role=alert`, red tint) "E-Mail oder Passwort stimmt nicht. Schau noch einmal drüber – das klappt gleich."; both fields red border; hint "Tippfehler passieren. Du kannst dein Passwort auch zurücksetzen."
- **A3 Passwort zurücksetzen**: email field, CTA *Link zum Zurücksetzen senden*, link *Zurück zur Anmeldung*.
- **A4 Bestätigung** (always shown, no account enumeration): green status box "Falls ein Konto existiert, haben wir dir einen Link gesendet.", hint (Spam-Ordner, 60 Min. gültig), disabled resend button with countdown "Erneut senden in 0:45", back link.
- **A5 Neues Passwort** (optional): new password + repeat, 4-segment strength bar, match indicator, CTA *Passwort speichern*.
- **A6/A7**: same card on tablet / desktop.

### B — Heute (B1–B4)
Remove decision fatigue. Greeting "Hallo Lena" (or **welcome-back variant** "Schön, dass du wieder da bist, Lena" + "Kein Stress – wir starten ganz entspannt. Jede Minute zählt." — never show missed days). Date line "Donnerstag, 3. Dezember".
1. **Mood check-in** (2 radio chips, ≥56px): *Heute wenig Energie* / *Heute geht's rund* (energy-bar glyph; selected = tinted + border).
2. **Recommendation hero card**: overline "Dein Vorschlag für heute", difficulty badge, disc glyph in difficulty color, title, "DVD 1 · Track 3 · Länge 18 Min.", personal note, **target box** (big "14 Min." + "letztes Mal: 11 Min." + two comparison bars), "Warum dieser Vorschlag?" with 3 check-bullets (gradual +3 min, matches mood, variety), CTAs: **Timer starten** (primary, play icon), **5-Minuten-Einstieg** (soft), secondary outline **Anderen Vorschlag** / **Eigenes Video wählen**.
   - mood=low variant: Latin Warm-up Flow, 8 Min., reasons "Heute darf es leichter sein – 8 Min. zählen genauso" etc.
3. **Progress & reward strip**: card "Aktive Minuten · 7 Tage" (20 Min., 7 mini-bars, today dashed, empty days neutral grey not red; "Letztes Mal 11 Min. · Bestleistung 12 Min.") + card "Punkte" (460 Pkt., bar to "Neues Workout-Top" 800, chip "Spezial-Kaffee / Snack einlösbar").
- B1 mobile top, B2 mobile scrolled (same screen). B3 tablet: hero left, progress right (1.45fr/1fr). B4 desktop: greeting left + mood chips right, hero left (1.4fr), progress right (1fr).

### C — Timer (C1–C3)
- Video context card: disc, title, "DVD 1 · Track 3", difficulty badge, note "Choreo-Fokus ab Minute 4".
- **Ring** (260px mobile, 400px desktop; stroke ≈ size/14, round caps) = active time / target. Center: "Aktive Zeit", `MM:SS`, "von 14:00", chip "noch 1:26 – gleich geschafft!". Progress beyond 100% draws a second yellow lap (celebratory, never blocks).
- Stat tiles: Pause 01:05, Letztes Mal 11:00. Active vs pause time are tracked separately.
- **C1 running**: orange 88px **Pause** button, outline **Session beenden** (stop icon, 54px).
- **C2 paused**: ring + label turn yellow, "PAUSIERT", chip "Pause läuft: 01:42", pause tile yellow, orange pill **Fortsetzen** (88px high).
- **C3 desktop**: card with 400px ring + 96px pause button + end button; right column: current video, "Dein Ziel heute" bars (Vorschlag 14 / Letztes Mal 11 / Bestleistung 12), tiles Aktive Zeit / Pausen.
- Timer must keep running with screen off/locked where possible: compute from timestamps (`startedAt`, accumulated pause), not by incrementing a counter. Use Wake Lock API when available.

### D — Geschafft! (D1–D2)
Bottom sheet (mobile) / modal 560px (desktop) over the dimmed timer. Contents top→bottom: confetti shapes; ring 132 (full, green) "14 Min. aktiv"; "Geschafft!"; chip "+3 Minuten mehr als beim letzten Mal!"; three compare tiles (Letztes Mal 11 · Bestleistung bisher 12 · **Neue Bestmarke** 14, yellow); optional **Stimmung danach** 1–5 scale (44px circles, "Vorher 3 → jetzt 4", ends "Erschöpft"/"Energiegeladen"); yellow points card "+140 Pkt." with breakdown (14 aktive Minuten +70, Steigerungsbonus +30, Wochenrhythmus 3. Tag +40) and bar "600 / 800 Pkt. bis „Neues Workout-Top“"; primary **Belohnung einlösen** ("Spezial-Kaffee / Snack · 200 Pkt.", shown only if balance ≥ cheapest reward), secondary **Zurück zu Heute**.

### E — DVD-Katalog (E1–E5)
- Header "DVD-Katalog" + add button (48px orange circle on mobile; **Video hinzufügen** on wide), search "Video suchen …", filter chips (*Alle (7)*, *Locker / Einstieg*, *Mittel*, *Power / Choreo*; selected = orange tint/border), sort "Zuletzt genutzt" (also "Am häufigsten getanzt").
- **Row card (mobile)**: disc 48, title, "DVD 1 · Track 3 · Richtdauer 18 Min.", one-line description (ellipsis), badge + "10× getanzt · zuletzt 14 Min.".
- **Card (tablet 2-col, desktop 3-col)**: disc, title, DVD ref, badge, description, note box "Notiz: „…“", stats Richtdauer / Sessions / Zuletzt, *Bearbeiten*.
- **E2 Bearbeiten-Sheet / E5 Drawer (480px)**: fields Titel, DVD-Zuordnung ("DVD 1 – Track 3"), Kurze Beschreibung, Schwierigkeitsgrad (3-segment), Richtdauer (−/+ stepper, 44px), Persönliche Notiz; **Speichern**, **Abbrechen**, **Video löschen** (red text).
- **E3 Löschen-Dialog** (custom, never `confirm()`): "„Salsa Party“ löschen?" "Das Video verschwindet aus deinem Katalog. Deine bisherigen Sessions und Minuten bleiben erhalten." Buttons **Löschen** (red) / **Abbrechen**. Deleting a video must keep session history (soft delete / keep title snapshot).

### F — Fortschritt & Belohnungen (F1–F6)
Mobile uses segmented tabs *Verlauf* | *Belohnungen*; tablet shows both grouped; desktop uses tabs.
- **Verlauf**: stat tiles (Diese Woche 25 Min. / Bestleistung 14 Min.; desktop adds Letzte Woche 29, Sessions seit 4.11. 12), **bar chart** "Aktive Minuten pro Session" (12 bars, y-axis 0/5/10/15 max 16; today orange, best yellow, others green; caption "Von 3 auf 14 Minuten in 4 Wochen"), **Session-Verlauf** rows: weekday+date, DVD title (yellow "Bestleistung" tag), "14 Min.", delta chip (+3 green; −3 / ±0 neutral grey — never red).
- **Belohnungen**: balance card (yellow tint, "600 Pkt.", Verdient 1.000 / Eingelöst 400), **Meine Belohnungen** cards (gift icon, title, cost, *Bearbeiten*; affordable → green chip "Jetzt einlösbar" + **Einlösen**; else progress bar "600 / 800 Pkt." + "noch 200 Pkt."), dashed **Belohnung hinzufügen**, **Punkteverlauf** list (desktop; +140 green, −200 yellow for redemptions).
- **Einlösen-Dialog** (F3/F6): gift icon, "Belohnung einlösen?", reward name, rows Kosten 200 / Dein Guthaben 600 / Danach 400, **Jetzt einlösen** / **Abbrechen**.

## Interactions & Behavior
- Mood chip selection recomputes the recommendation (video level + duration). "Anderen Vorschlag" cycles to the next candidate; "Eigenes Video wählen" opens the catalog picker; "5-Minuten-Einstieg" starts the timer with a 5:00 target.
- Timer: Start → running; Pause/Fortsetzen toggles; Session beenden opens the Geschafft sheet (also when going shorter/longer than target). Ring animates smoothly (CSS transition on `stroke-dashoffset`, ~1s linear tick).
- Sheets/drawers: slide up (mobile, 250ms ease-out) / slide in from right (desktop); scrim click and Esc close; focus trap; `role="dialog" aria-modal="true"`.
- All confirmations are custom modals. No native `alert/confirm`.
- Validation: email format, password required; login error is generic. Reset flow always shows the neutral confirmation. Resend cooldown 60s.
- Hover/focus: buttons darken 6%; visible 2px orange focus ring on all interactive elements. Respect `prefers-reduced-motion` (disable confetti and ring animation).
- Empty states (to be written in German in the same tone): no DVDs yet ("Leg dein erstes Video an – eine DVD, ein Track, fertig."), no sessions yet, no rewards yet.

## Points & progression rules (as shown in the designs — confirm with product)
- Suggested minutes = last session + 1…3 min (smaller step on low-energy days; may stay equal or drop slightly, never framed as failure).
- Points: 5 per active minute + progression bonus (e.g., 10/min gained) + weekly rhythm bonus. Rewards and costs are user-defined.

## State Management
- `user`, `mood` (low|high, per day), `suggestion {videoId, targetMinutes, reasons[]}`
- `session {id, videoId, startedAt, activeSeconds, pausedSeconds, status: running|paused|finished, moodBefore, moodAfter, points, deltaVsLast, isBest}`
- `videos [{id, title, dvdLabel, description, level: locker|mittel|power, durationMin, note, sessionCount, lastMinutes, lastUsedAt}]`
- `rewards [{id, title, costPoints}]`, `pointEvents [{id, at, delta, reason, sessionId?, rewardId?}]` → balance = sum(delta)
- UI state: catalog filter/sort/search, sheet/drawer/dialog open state, active tab.
- Suggested Laravel models: User, Video, Session (WorkoutSession), Reward, PointEvent. Persist timer state locally (localStorage) so a reload doesn't lose a running session; sync to server on finish.

## Components (Blade/Livewire)
Logo, Icon (simple 24px stroke set: heute, timer, dvd, chart, plus, minus, close, check, chevrons, search, pause, play, stop, eye/eye-off, mail, lock, gift, spark), Badge (difficulty), Ring, BottomNav, SideNav (full/rail), TopBar, AuthCard (views: login, login-error, forgot, sent, reset), MoodChips, HeroSuggestion, ProgressStrip, DvdCard (row/card), VideoForm, SessionComplete, MinutesChart, SessionList, RewardCard, ConfirmDialog (redeem/delete). Each maps to a `source/Z*.dc.html` file.

## PWA notes
Manifest (name "Zumbalu", dark `theme_color` #1B1B1B, orange `#FF652F` icons from the logo mark: coral rounded square with three white/yellow equalizer bars), service worker for offline shell, installable, `display: standalone`, safe-area insets (bottom nav has 26px bottom padding + home indicator).

## Assets
No bitmap assets. Logo mark and icons are simple CSS/SVG shapes (see `ZLogo`, `ZIcon`). Disc glyph = circle in difficulty color with inset ring and center hole. Confetti = small circles/rects/diamonds. Font: Figtree (SIL OFL) — self-host.

## Files
- `README.md` — this file
- `screenshots/` — 26 PNGs: A1–A7 Anmeldung, B1–B4 Heute, C1–C3 Timer, D1–D2 Geschafft, E1–E5 Katalog, F1–F6 Fortschritt/Belohnungen
- `source/Zumbalu UI Mockups.dc.html` — full canvas with all frames (+ tweaks: `mood`, `welcomeBack`)
- `source/Z*.dc.html` — one reference file per component; `source/support.js` runtime for viewing
- `source/light/` — previous light-theme version of the same files

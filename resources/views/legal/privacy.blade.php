<x-layouts.legal title="Datenschutzerklärung">
    <h1 class="h1">Datenschutzerklärung</h1>

    <h2>1. Verantwortliche Stelle</h2>
    <p>
        {{ config('legal.company') }}, {{ config('legal.owner') }}<br>
        {{ config('legal.street') }}, {{ config('legal.zip_city') }}, {{ config('legal.country') }}<br>
        E-Mail: <a href="mailto:{{ config('legal.email') }}" class="link">{{ config('legal.email') }}</a>
    </p>

    <h2>2. Welche Daten wir verarbeiten</h2>
    <ul>
        <li><strong>Konto:</strong> Name, E-Mail-Adresse und Passwort (verschlüsselt gespeichert) – zur Anmeldung (Art. 6 Abs. 1 lit. b DSGVO).</li>
        <li><strong>Trainingsdaten:</strong> deine DVD-Videos, Sessions (Start/Ende, aktive Minuten, Pausen), Stimmungsangaben, Punkte und Belohnungen – ausschließlich, um dir die App-Funktionen bereitzustellen (Art. 6 Abs. 1 lit. b DSGVO).</li>
        <li><strong>Stimmungsangaben</strong> sind freiwillig und dienen nur deiner eigenen Auswertung.</li>
    </ul>

    <h2>3. Server-Logfiles &amp; Hosting</h2>
    <p>
        Die App wird gehostet bei {{ config('legal.hoster') }}. Beim Aufruf werden technisch notwendige Daten (IP-Adresse,
        Datum/Uhrzeit, aufgerufene Seite, Browser) in Server-Logfiles verarbeitet, um den sicheren Betrieb zu gewährleisten
        (Art. 6 Abs. 1 lit. f DSGVO). Mit dem Hoster besteht ein Vertrag zur Auftragsverarbeitung.
    </p>

    <h2>4. Cookies &amp; lokale Speicherung</h2>
    <p>
        Wir verwenden nur technisch notwendige Cookies: ein Sitzungs-Cookie, ein CSRF-Schutz-Cookie und – falls du
        „Angemeldet bleiben“ wählst – ein Erinnerungs-Cookie. Der Service Worker speichert die App-Oberfläche lokal in deinem
        Browser, damit sie schneller lädt. Es gibt kein Tracking, keine Analyse-Tools und keine Werbung.
    </p>

    <h2>5. Schriftarten</h2>
    <p>Die Schriftart „Figtree“ wird lokal von unserem Server ausgeliefert. Es findet keine Verbindung zu Google-Servern statt.</p>

    <h2>6. E-Mails</h2>
    <p>Wir senden dir nur E-Mails, die für dein Konto notwendig sind (z. B. zum Zurücksetzen des Passworts).</p>

    <h2>7. Speicherdauer</h2>
    <p>Deine Daten bleiben gespeichert, solange dein Konto besteht. Auf Wunsch löschen wir dein Konto mit allen Daten.</p>

    <h2>8. Deine Rechte</h2>
    <p>
        Du hast das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit und
        Widerspruch (Art. 15–21 DSGVO) sowie das Recht auf Beschwerde bei einer Datenschutz-Aufsichtsbehörde.
        Schreib uns dazu einfach an die oben genannte E-Mail-Adresse.
    </p>

    <p class="text-[13px] text-muted">Stand: {{ now()->locale('de')->isoFormat('MMMM YYYY') }} · Bitte vor dem Go-Live rechtlich prüfen lassen.</p>
</x-layouts.legal>

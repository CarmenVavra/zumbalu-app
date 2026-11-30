@php $legal = config('legal'); @endphp
<x-layouts.legal title="Datenschutzerklärung">
    <h1 class="h1">Datenschutzerklärung</h1>

    <h2>1. Verantwortliche Person</h2>
    <p>
        {{ $legal['name'] }}<br>
        @if (filled($legal['address']))
            {{ $legal['address'] }}<br>
        @endif
        {{ $legal['zip_city'] }}, {{ $legal['country'] }}<br>
        E-Mail: <a href="mailto:{{ $legal['email'] }}" class="link">{{ $legal['email'] }}</a>
    </p>
    <p>Zumbalu wird als privates, nicht kommerzielles Projekt betrieben.</p>

    <h2>2. Welche Daten verarbeitet werden</h2>
    <ul>
        <li><strong>Kontodaten:</strong> Name, E-Mail-Adresse und ein verschlüsselt (gehasht) gespeichertes Passwort.</li>
        <li><strong>Trainingsdaten:</strong> deine DVD-Videos samt Notizen, Sessions (Start, Ende, aktive Minuten, Pausen), Zielminuten, Punkte und selbst angelegte Belohnungen.</li>
        <li><strong>Stimmungsangaben:</strong> deine freiwillige Einschätzung vor („wenig Energie“ bis „geht's rund“) und nach einer Session (Skala 1–5).</li>
        <li><strong>Technische Daten:</strong> IP-Adresse und Browserkennung in der Sitzung sowie in Server-Logdateien des Hosters.</li>
    </ul>
    <p>
        Die Stimmungsangaben können Rückschlüsse auf dein Befinden zulassen. Sie sind freiwillig, werden ausschließlich
        für deine eigenen Vorschläge und Auswertungen genutzt und nicht an Dritte weitergegeben
        (Art. 9 Abs. 2 lit. a DSGVO – Einwilligung durch freiwillige Angabe).
    </p>

    <h2>3. Zweck und Rechtsgrundlage</h2>
    <p>
        Ich verarbeite deine Daten, um dir das Konto und die App-Funktionen bereitzustellen (Art. 6 Abs. 1 lit. b DSGVO)
        sowie zur Sicherheit des Betriebs, z. B. zum Schutz vor Missbrauch beim Login (Art. 6 Abs. 1 lit. f DSGVO).
    </p>

    <h2>4. Cookies &amp; lokaler Speicher</h2>
    <p>
        Zumbalu setzt nur technisch notwendige Cookies (Sitzung, CSRF-Schutz, optional „Angemeldet bleiben“).
        Der Service Worker speichert die App-Oberfläche lokal in deinem Browser, damit sie schneller lädt und offline
        eine Hinweisseite zeigt. Es gibt kein Tracking und keine Werbung.
    </p>

    <h2>5. Schriftarten &amp; externe Dienste</h2>
    <p>Die Schriftart „Figtree“ wird lokal vom eigenen Server geladen. Es werden keine Daten an Google Fonts, Analyse- oder Werbedienste übertragen.</p>

    <h2>6. E-Mails</h2>
    <p>Du bekommst nur E-Mails, die für dein Konto notwendig sind, z. B. den Link zum Zurücksetzen des Passworts.</p>

    <h2>7. Hosting</h2>
    <p>Die App wird gehostet bei: {{ $legal['hoster'] }}. Mit dem Hoster besteht ein Vertrag zur Auftragsverarbeitung (Art. 28 DSGVO).</p>

    <h2>8. Speicherdauer</h2>
    <p>Deine Daten werden gespeichert, solange dein Konto besteht. Auf Wunsch per E-Mail lösche ich dein Konto mit allen Trainingsdaten.</p>

    <h2>9. Deine Rechte</h2>
    <p>
        Du hast das Recht auf Auskunft, Berichtigung, Löschung, Einschränkung der Verarbeitung, Datenübertragbarkeit
        und Widerspruch (Art. 15–21 DSGVO) sowie das Recht, eine Einwilligung jederzeit zu widerrufen. Außerdem kannst
        du dich bei einer Datenschutz-Aufsichtsbehörde beschweren, in Österreich bei der Datenschutzbehörde (dsb.gv.at).
    </p>

    <p class="text-[13px] text-muted">Stand: {{ now()->locale('de')->isoFormat('MMMM YYYY') }}</p>
</x-layouts.legal>

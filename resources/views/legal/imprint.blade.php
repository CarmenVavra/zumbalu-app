@php $legal = config('legal'); @endphp
<x-layouts.legal title="Impressum">
    <h1 class="h1">Impressum</h1>

    <h2>Angaben zur Betreiberin / zum Betreiber</h2>
    <p>
        {{ $legal['name'] }}<br>
        @if (filled($legal['address']))
            {{ $legal['address'] }}<br>
        @endif
        {{ $legal['zip_city'] }}<br>
        {{ $legal['country'] }}
    </p>
    <p>Zumbalu ist ein privates, nicht kommerzielles Projekt.</p>

    <h2>Kontakt</h2>
    <p>E-Mail: <a href="mailto:{{ $legal['email'] }}" class="link">{{ $legal['email'] }}</a></p>

    <h2>Verantwortlich für den Inhalt</h2>
    <p>{{ $legal['name'] }}, Anschrift wie oben</p>

    <h2>Haftung für Inhalte</h2>
    <p>
        Zumbalu hilft beim Planen und Messen deiner eigenen Zumba-Einheiten mit DVDs. Die App ersetzt keine ärztliche
        oder sportmedizinische Beratung. Bitte kläre bei Vorerkrankungen oder Unsicherheiten vor dem Training ab, ob
        die Belastung für dich passt, und hör beim Tanzen auf deinen Körper.
    </p>
</x-layouts.legal>

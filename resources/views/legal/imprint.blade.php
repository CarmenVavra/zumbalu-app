<x-layouts.legal title="Impressum">
    <h1 class="h1">Impressum</h1>

    <h2>Angaben gemäß § 5 DDG</h2>
    <p>
        {{ config('legal.company') }}<br>
        {{ config('legal.owner') }}<br>
        {{ config('legal.street') }}<br>
        {{ config('legal.zip_city') }}<br>
        {{ config('legal.country') }}
    </p>

    <h2>Kontakt</h2>
    <p>
        E-Mail: <a href="mailto:{{ config('legal.email') }}" class="link">{{ config('legal.email') }}</a>
        @if (config('legal.phone'))
            <br>Telefon: {{ config('legal.phone') }}
        @endif
    </p>

    @if (config('legal.vat_id'))
        <h2>Umsatzsteuer-ID</h2>
        <p>Umsatzsteuer-Identifikationsnummer gemäß § 27 a Umsatzsteuergesetz: {{ config('legal.vat_id') }}</p>
    @endif

    <h2>Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV</h2>
    <p>{{ config('legal.responsible_content') }}</p>

    <h2>Haftung für Inhalte</h2>
    <p>
        Die Inhalte dieser Anwendung wurden mit größter Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität
        der Inhalte können wir jedoch keine Gewähr übernehmen. Zumbalu ersetzt keine ärztliche oder sportmedizinische Beratung –
        bitte achte beim Training auf deinen Körper.
    </p>
</x-layouts.legal>

<x-site.legal title="Impressum" :description="__('legal.impressum_description')">
    <div class="legal__intro">
        <x-back-link>Zur Startseite</x-back-link>
        <h1 class="legal__title">Impressum</h1>
        <p class="legal__lead">Informationen gemäß § 5 E-Commerce-Gesetz (ECG) und § 63 Gewerbeordnung (GewO) sowie Offenlegung gemäß § 25 Mediengesetz (MedienG).</p>
    </div>

    <dl class="legal__facts">
        <div>
            <dt>Name</dt>
            <dd>Ing. Jan Svoboda</dd>
        </div>
        <div>
            <dt>Unternehmensgegenstand</dt>
            <dd>Dienstleistungen in der automatischen Datenverarbeitung und Informationstechnik</dd>
        </div>
        <div>
            <dt>Standort der Gewerbeberechtigung / Anschrift</dt>
            <dd>{{ $contact->street ?: '[Straße Hausnummer/Top]' }}<br>{{ $contact->postal_code ?: '[PLZ]' }} {{ $contact->city }}<br>Österreich</dd>
        </div>
        <div>
            <dt>Kontakt</dt>
            <dd>E-Mail: <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a><br>Kontaktformular: <a href="{{ route('contact') }}">Kontaktseite</a></dd>
        </div>
        <div>
            <dt>Mitgliedschaft</dt>
            <dd>Wirtschaftskammer Kärnten, Fachgruppe Unternehmensberatung, Buchhaltung und Informationstechnologie (UBIT)</dd>
        </div>
        <div>
            <dt>Gewerbebehörde</dt>
            <dd>Magistrat der Landeshauptstadt Klagenfurt am Wörthersee</dd>
        </div>
        <div>
            <dt>Anwendbare Rechtsvorschriften</dt>
            <dd>Gewerbeordnung (GewO), abrufbar unter <a href="https://www.ris.bka.gv.at" rel="noopener">www.ris.bka.gv.at</a></dd>
        </div>
    </dl>

    <section class="legal__section">
        <h2>Offenlegung gemäß § 25 MedienG</h2>
        <p>Medieninhaber: Ing. Jan Svoboda, Klagenfurt am Wörthersee.<br>Unternehmensgegenstand: Entwicklung von Software und Webanwendungen.</p>
    </section>

    <section class="legal__section">
        <h2>Haftung für Links</h2>
        <p>Diese Website enthält Links zu externen Websites. Für deren Inhalte sind ausschließlich die jeweiligen Betreiber verantwortlich.</p>
    </section>

    <section class="legal__section">
        <h2>Urheberrecht</h2>
        <p>Texte, Bilder und Code-Beispiele auf dieser Website sind urheberrechtlich geschützt. Eine Verwendung ist nur mit Zustimmung gestattet.</p>
    </section>

    <section class="card legal__teaser">
        <div>
            <h2>Datenschutz</h2>
            <p>Wie ich mit Ihren Daten umgehe, lesen Sie in der Datenschutzerklärung.</p>
        </div>
        <x-button :href="route('datenschutz')" variant="ghost">Zur Datenschutzerklärung</x-button>
    </section>
</x-site.legal>

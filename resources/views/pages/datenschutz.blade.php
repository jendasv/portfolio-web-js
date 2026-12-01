<x-site.legal title="Datenschutzerklärung" :description="__('legal.datenschutz_description')">
    <div class="legal__intro">
        <x-back-link>Zur Startseite</x-back-link>
        <h1 class="legal__title">Datenschutzerklärung</h1>
        <p class="legal__lead">Informationen gemäß Art. 13 DSGVO, dem österreichischen Datenschutzgesetz (DSG) und § 165 Abs. 3 Telekommunikationsgesetz 2021 (TKG 2021). Stand: November 2026.</p>
    </div>

    <section class="legal__section">
        <h2>1. Verantwortlicher</h2>
        <p>Ing. Jan Svoboda<br>{{ $contact->street ?: '[Straße Hausnummer/Top]' }}, {{ $contact->postal_code ?: '[PLZ]' }} {{ $contact->city }}, Österreich<br>E-Mail: <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></p>
        <p>Ein Datenschutzbeauftragter ist nicht bestellt, da keine gesetzliche Pflicht dazu besteht.</p>
    </section>

    <section class="legal__section">
        <h2>2. Grundsätze</h2>
        <p>Ich verarbeite personenbezogene Daten nur, soweit dies für den Betrieb dieser Website und die Beantwortung Ihrer Anfragen erforderlich ist. Es werden keine Analyse- oder Tracking-Werkzeuge, keine Werbenetzwerke und keine eingebetteten Social-Media-Plugins verwendet. Links zu GitHub oder LinkedIn sind einfache Links; Daten werden erst übertragen, wenn Sie diese anklicken.</p>
    </section>

    <section class="legal__section">
        <h2>3. Hosting und Server-Logfiles</h2>
        <p>Die Website wird bei [HOSTING-ANBIETER, Sitz] betrieben. Mit dem Anbieter besteht ein Auftragsverarbeitungsvertrag gemäß Art. 28 DSGVO.</p>
        <p>Beim Aufruf der Website werden automatisch folgende Daten in Server-Logfiles gespeichert: IP-Adresse, Datum und Uhrzeit des Zugriffs, aufgerufene Seite, Browser und Betriebssystem sowie die zuvor besuchte Seite (Referrer).</p>
        <ul>
            <li><strong>Zweck:</strong> technischer Betrieb, Sicherheit und Fehleranalyse</li>
            <li><strong>Rechtsgrundlage:</strong> berechtigtes Interesse, Art. 6 Abs. 1 lit. f DSGVO</li>
            <li><strong>Speicherdauer:</strong> [14] Tage, danach automatische Löschung</li>
        </ul>
    </section>

    <section class="legal__section">
        <h2>4. Kontaktformular und Anfragen</h2>
        <p>Wenn Sie mir über das Kontaktformular schreiben, verarbeite ich Ihren Namen, Ihre E-Mail-Adresse, optional Ihr Unternehmen, das gewählte Thema und Ihre Nachricht. Die Daten werden per E-Mail an mich übermittelt und nicht an Dritte weitergegeben, ausgenommen an den E-Mail-Anbieter [E-MAIL-ANBIETER] als Auftragsverarbeiter.</p>
        <ul>
            <li><strong>Zweck:</strong> Bearbeitung und Beantwortung Ihrer Anfrage</li>
            <li><strong>Rechtsgrundlage:</strong> Durchführung vorvertraglicher Maßnahmen, Art. 6 Abs. 1 lit. b DSGVO; sonst berechtigtes Interesse an der Beantwortung von Anfragen, Art. 6 Abs. 1 lit. f DSGVO</li>
            <li><strong>Speicherdauer:</strong> bis zur abschließenden Bearbeitung, höchstens [12] Monate. Kommt ein Auftrag zustande, gelten die gesetzlichen Aufbewahrungsfristen (insbesondere sieben Jahre nach § 132 BAO).</li>
        </ul>
        <p>Die Angabe der mit * markierten Felder ist erforderlich, damit ich Ihre Anfrage beantworten kann.</p>
    </section>

    <section class="legal__section">
        <h2>5. Cookies und lokale Speicherung</h2>
        <p>Diese Website setzt ausschließlich technisch notwendige Speicherungen ein. Ihre gewählte Sprache wird im lokalen Speicher Ihres Browsers abgelegt, damit die Website in dieser Sprache angezeigt wird. Diese Speicherung dient allein dem von Ihnen gewünschten Dienst und erfordert gemäß § 165 Abs. 3 TKG 2021 keine Einwilligung. Sie können sie jederzeit in Ihren Browsereinstellungen löschen.</p>
    </section>

    <section class="legal__section">
        <h2>6. Schriftarten</h2>
        <p>Die verwendeten Schriftarten werden lokal von diesem Server geladen. Es wird keine Verbindung zu Servern von Google oder anderen Drittanbietern hergestellt.</p>
    </section>

    <section class="legal__section">
        <h2>7. Ihre Rechte</h2>
        <p>Ihnen stehen grundsätzlich folgende Rechte zu:</p>
        <ul>
            <li>Auskunft (Art. 15 DSGVO)</li>
            <li>Berichtigung (Art. 16 DSGVO)</li>
            <li>Löschung (Art. 17 DSGVO)</li>
            <li>Einschränkung der Verarbeitung (Art. 18 DSGVO)</li>
            <li>Datenübertragbarkeit (Art. 20 DSGVO)</li>
            <li>Widerspruch gegen Verarbeitungen auf Grundlage berechtigter Interessen (Art. 21 DSGVO)</li>
        </ul>
        <p>Für die Ausübung Ihrer Rechte genügt eine E-Mail an <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>.</p>
    </section>

    <section class="legal__section">
        <h2>8. Beschwerderecht</h2>
        <p>Wenn Sie der Ansicht sind, dass die Verarbeitung Ihrer Daten gegen das Datenschutzrecht verstößt, können Sie sich bei der Aufsichtsbehörde beschweren:</p>
        <p>Österreichische Datenschutzbehörde<br>Barichgasse 40–42, 1030 Wien<br>E-Mail: <a href="mailto:dsb@dsb.gv.at">dsb@dsb.gv.at</a> · <a href="https://www.dsb.gv.at" rel="noopener">www.dsb.gv.at</a></p>
    </section>
</x-site.legal>

<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <!-- Viewport für korrekte Skalierung auf Mobilgeräten -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Schwarzfuchs</title>
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="Files/Schwarzfuchs-Icon.ico">
  <!-- Stylesheet -->
  <link rel="stylesheet" href="style.css">
</head>
<body id="top">

  <!-- Top-Bar: Systemstatus + Kontakt -->
  <div class="topbar">
    <div class="wrap">
      <span>SYS.STATUS: ONLINE // <?php echo htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN', ENT_QUOTES, 'UTF-8'); ?></span>
      <a href="mailto:info@schwarzfuchsbau.de">info@schwarzfuchsbau.de</a>
    </div>
  </div>

  <!-- Header mit Logo, Titel und Claim -->
  <header class="site">
    <div class="wrap">
      <!-- Logo -->
      <span class="logo-glyph"><img class="logo-img" src="Files/Schwarzfuchs.svg" alt="Schwarzfuchs Logo"></span>
      <!-- Titel mit Glitch-Effekt -->
      <h1 class="glitch" data-text="Schwarzfuchs">Schwarzfuchs</h1>
      <p class="claim">Lokaler Multiplayer und seltene Spiele in neuer Größe</p>
    </div>
  </header>

  <!-- Navigation (sticky) -->
  <nav class="mainnav">
    <div class="wrap">
      <ul class="nav-list">
        <li><a href="#ueber-uns">Über uns</a></li>
        <li><a href="#vorstand">Vorstand</a></li>
        <li><a href="#mitglieder">Mitglieder</a></li>
        <li><a href="#termine">Termine</a></li>
        <!-- Projekte mit Dropdown -->
        <li class="has-submenu"><a href="#projekte">Projekte</a>
          <ul class="submenu">
            <li><a href="#rockband">Rockband</a></li>
            <li><a href="#mariokart">Mario Kart Arcade</a></li>
            <li><a href="#flight-controller">Flight Controller</a></li>
          </ul>
        </li>
        <li><a href="#sozial">Social Media</a></li>
      </ul>
    </div>
  </nav>

  <main class="wrap">

    <!-- Über uns: Kurzinfo + Fakten -->
    <section id="ueber-uns" class="panel">
      <h2><span class="accent">//</span> Über uns</h2>
      <p>Wir möchten Gaming-Erfahrungen bieten, welche man zu Hause nicht einfach so hat.</p>
      <p>Dafür bauen wir größere, spezialisierte Gaming-Anlagen und stellen diese auf Events aus. Selber sind wir kein Verein und haben auch keine eigenen Events.</p>
      <p>Also sind wir eine Gruppierung mit einem Hobby - Gaming, aber besonders.</p>
      <p>Man erkennt uns an unserem Logo, das wir euch bei jeder Gelegenheit stolz vor die Nase halten.</p>
      <ul class="facts">
        <li><strong>Mitglieder:</strong> 10</li>
        <li><strong>Gründungsjahr:</strong> Original 2013, seit 2019 als Schwarzfuchs</li>
        <li><strong>Treffpunkt:</strong> <a href="http://discord.gamecentral.coffee/" target="_blank" rel="noopener">GameCentral Discord</a></li>
      </ul>
    </section>

    <!-- Discord-Widget -->
    <section id="discord" class="panel">
      <h2><span class="accent">//</span> GameCentral</h2>
      <div class="discord-inner">
        <p class="discord-text">Schau vorbei und werde Teil unserer Konspiration! Wir sind fast immer online.</p>
        <div class="discord-container">
          <!-- Eingebettetes Discord-Widget -->
          <iframe class="discord-frame" src="https://discord.com/widget?id=1061370141486628955&amp;theme=dark" title="Discord frame" sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts">
          </iframe>
        </div>
      </div>
    </section>

    <!-- Vorstand: Karten -->
    <section id="vorstand" class="panel">
      <h2><span class="accent">//</span> Vorstand</h2>
      <a href="#top" class="back-link">[ Start ]</a>
      <div class="cards">
        <article class="card">
          <h3>Justin / Maevisss</h3>
          <p class="role">Leitung</p>
          <p>Hält den Laden zusammen und die Computer am Laufen.</p>
        </article>
        <article class="card">
          <h3>Luca / Panzerband</h3>
          <p class="role">2. Leitung</p>
          <p>Zudem technische Leitung der Rockband-Anlage.</p>
        </article>
        <article class="card">
          <h3>Fabian / GeneralWhiskas</h3>
          <p class="role">Finanzen</p>
          <p>Hat ein Auge auf das Geld und steckt heimlich alles in Umamusume.</p>
        </article>
      </div>
    </section>

    <!-- Mitglieder: Karten-Grid -->
    <section id="mitglieder" class="panel">
      <h2><span class="accent">//</span> Mitglieder</h2>
      <a href="#top" class="back-link">[ Start ]</a>
      <div class="cards">
        <article class="card">
          <h3>Kyo</h3>
          <p class="role">Social Media</p>
          <p><a href="https://www.instagram.com/twonoms">2 Noms &amp; a Sidequest</a></p>
        </article>
        <article class="card">
          <h3>LeTak</h3>
          <p class="role">Technischer Support</p>
        </article>
        <article class="card">
          <h3>Maxim13124</h3>
          <p class="role">Bühnentechnik</p>
        </article>
        <article class="card">
          <h3>gamer17cst</h3>
          <p class="role">Helfende Hände</p>
        </article>
        <article class="card">
          <h3>Julotter</h3>
          <p class="role">Helfende Hände</p>
        </article>
        <article class="card">
          <h3>JoyromiTV</h3>
          <p class="role">Artist und Crafting</p>
          <p><a href="https://www.instagram.com/twonoms">2 Noms &amp; a Sidequest</a></p>
        </article>
        <article class="card">
          <h3>Kimiko0402</h3>
          <p class="role">Artist und Crafting</p>
          <p><a href="https://www.instagram.com/kimikomichelle">Kimi no Kimiko</a></p>
        </article>
      </div>
      <p>Wir nehmen nur Personen, die wir kennen, als Mitglieder auf.</p>
    </section>

    <!-- Termine: Tabelle -->
    <section id="termine" class="panel">
      <h2><span class="accent">//</span> Termine</h2>
      <a href="#top" class="back-link">[ Start ]</a>
      <table class="events">
        <thead>
          <tr><th>Datum</th><th>Veranstaltung</th><th>Ort</th><th>Anlagen</th></tr>
        </thead>
        <tbody>
          <tr><td>TBA</td><td>Frühlings-ZockerNight</td><td>BlueBoxx Siegen</td><td>RB + MK</td></tr>
          <tr><td>24 + 25 Juli 2027</td><td>Krönchen Con</td><td>Siegerlandhalle</td><td>TBA</td></tr>
          <tr><td>18. September 2027</td><td>JuMei Con</td><td>Jugendzentrum Meinerzhagen</td><td>RB + MK</td></tr>
        </tbody>
      </table>
    </section>

    <!-- Projekte: Rockband, Mario Kart, Flight Controller -->
    <section id="projekte" class="panel">
      <h2><span class="accent">//</span> Projekte</h2>
      <a href="#top" class="back-link">[ Start ]</a>

      <div class="projects-grid">

        <!-- Projekt: Rockband -->
        <div class="project-sub-section">
          <h3 id="rockband">Rockband</h3>
          <div class="image-group">
            <img src="Files/Rockband1-Winter-ZockerNight-2026.JPG" alt="Rockband 1">
            <img src="Files/Rockband2-Winter-ZockerNight-2026.JPG" alt="Rockband 2">
          </div>
          <p>Jeder hat bestimmt mal Guitar Hero gespielt. Legendäre Nächte auf der PS2.</p>
          <p>Wir haben zwei moderne und eine originale Gitarre. Und ein MIDI-Schlagzeug. Und Karaoke.</p>
          <p>Und alles gleichzeitig auf einer Bühne mit gesteuertem Licht passend zu den 2700+ Songs.</p>
          <p>Die Rockband-Anlage ist unser Vorzeigeobjekt. Am besten auf der ZockerNight!</p>
          <p>Keyboard gibt es eventuell auch bald...</p>
        </div>

        <!-- Projekt: Mario Kart Arcade -->
        <div class="project-sub-section">
          <h3 id="mariokart">Mario Kart Arcade Grand Prix Deluxe</h3>
          <div class="image-group">
            <img src="Files/MKGPDX-Winter-ZockerNight-2026.JPG" alt="Mario Kart">
          </div>
          <p>Ein Mario Kart, das sehr viele nicht kennen...</p>
          <p>Wir haben es geschafft, das Arcade-Maschinen-Game auf weniger sperrige Hardware ans Laufen zu bekommen.</p>
          <p>Exklusives Mario Kart mit richtigen Gaming-Lenkrädern. Zu 75 % genau wie das Original.</p>
          <p>Der Rest kommt auch noch!</p>
        </div>

        <!-- Projekt: Flight Controller -->
        <div class="project-sub-section">
          <h3 id="flight-controller">Flight Controller</h3>
          <p>Wir haben einen Flightstick geklaut und eine VR-Brille übrig... Mal schauen, was wir daraus machen.</p>
        </div>

      </div>
    </section>

    <!-- Social Media: Icon-Links -->
    <section id="sozial" class="panel">
      <h2><span class="accent">//</span> Social Media</h2>
      <a href="#top" class="back-link">[ Start ]</a>
      <div class="social-links">
        <!-- Ko-fi: Unterstützung -->
        <a href="https://ko-fi.com/schwarzfuchs" title="Ko-fi" target="_blank" rel="noopener">
          <img src="Files/Icons/Coffee.svg" class="social-icon" alt="Ko-fi">
        </a>
        <!-- Cyberbunker-Projekt -->
        <a href="https://cyberbunker.on-schwarzfuchs.de/" title="Cyberbunker" target="_blank" rel="noopener">
          <img src="Files/Icons/Fox.svg" class="social-icon" alt="Cyberbunker">
        </a>
        <!-- Instagram-Auftritt -->
        <a href="https://www.instagram.com/schwarzfuchs.gc" title="Instagram" target="_blank" rel="noopener">
          <img src="Files/Icons/Instagram.svg" class="social-icon" alt="Instagram">
        </a>
      </div>
    </section>

  </main>

  <!-- Footer, Rechtstexte öffnen Popups -->
  <footer class="site">
    <div class="wrap">
      <p>2013–2077 Schwarzfuchs ·
        <a href="#impressum" data-modal="impressum">Impressum</a> ·
        <a href="#datenschutz" data-modal="datenschutz">Datenschutz</a> ·
        <a href="#ai-disclaimer" data-modal="ai-disclaimer">AI Disclaimer</a>
      </p>
      <p class="sig">SYS.SHUTDOWN IN 3..2..1_</p>
    </div>
  </footer>

  <!-- Popup: Impressum -->
  <dialog class="modal" id="impressum" aria-labelledby="impressum-title">
    <div class="modal-head">
      <h3 id="impressum-title"><span class="accent">//</span> Impressum</h3>
      <button class="modal-close" type="button" data-close aria-label="Schließen">&times;</button>
    </div>
    <div class="modal-body">
      <p>Angaben gemäß § 5 DDG:</p>
      <p>Schwarzfuchs<br>Trulichstraße 49<br>57258 Freudenberg</p>
      <p>Vertreten durch:</p>
      <p>
        Justin Foerster –
        <a href="mailto:j.foerster@schwarzfuchsbau.de">j.foerster@schwarzfuchsbau.de</a><br>
        Luca Giebeler –
        <a href="mailto:l.giebeler@schwarzfuchsbau.de">l.giebeler@schwarzfuchsbau.de</a><br>
        Fabian Dunker –
        <a href="mailto:f.dunker@schwarzfuchsbau.de">f.dunker@schwarzfuchsbau.de</a>
      </p>
      <p>Kontakt: <a href="mailto:info@schwarzfuchsbau.de">info@schwarzfuchsbau.de</a></p>
      <p>Verantwortlich für den Inhalt: Justin Foerster</p>
    </div>
  </dialog>

  <!-- Popup: Datenschutz -->
  <dialog class="modal" id="datenschutz" aria-labelledby="datenschutz-title">
    <div class="modal-head">
      <h3 id="datenschutz-title"><span class="accent">//</span> Datenschutz</h3>
      <button class="modal-close" type="button" data-close aria-label="Schließen">&times;</button>
    </div>
    <div class="modal-body">

      <!-- Hosting-Anbieter -->
      <p><strong>Hosting:</strong> Diese Website wird gehostet bei der netcup GmbH, Emmy-Noether-Straße 10, 76131 Karlsruhe, Deutschland (Telefon +49 721 7540755-0, <a href="https://www.netcup.com" target="_blank" rel="noopener">netcup.com</a>). netcup ist seit 2016 Teil der österreichischen Anexia-Gruppe; die Vertrags- und Datenschutzverantwortung gegenüber uns liegt bei der netcup GmbH.</p>

      <!-- Auftragsverarbeitung -->
      <p><strong>Auftragsverarbeitung:</strong> Mit netcup besteht ein Vertrag zur Auftragsverarbeitung nach Art. 28 DSGVO, elektronisch unterzeichnet im Customer Control Panel (CCP). netcup verarbeitet Daten nur auf unsere Weisung, setzt technische und organisatorische Maßnahmen nach Art. 32 DSGVO ein und darf Unterauftragsverarbeiter nur nach den im AVV geregelten Bedingungen einsetzen. Der Vertrag kann im CCP unter Stammdaten → Auftragsverarbeitung eingesehen werden.</p>

      <!-- Serverstandort -->
      <p><strong>Serverstandort:</strong> Die Seiten werden im eigenen Rechenzentrum von netcup in Nürnberg (Bayern) betrieben. Der Standort ist nach ISO 27001 zertifiziert und wird mit Ökostrom aus Wasserkraft versorgt. Eine Übermittlung personenbezogener Daten in Drittländer findet beim Hosting nicht statt, sofern kein Produkt mit anderem Standort gebucht wurde. netcup betreibt daneben Standorte in Wien, Amsterdam, Manassas (USA) und Singapur; welcher Standort für dieses Angebot gilt, ist im CCP beim gebuchten Produkt ersichtlich.</p>

      <!-- Server-Logfiles -->
      <p><strong>Server-Logfiles:</strong> Beim Aufruf der Seite verarbeitet der Webserver automatisch Daten, die dein Browser sendet: IP-Adresse, Datum und Uhrzeit, aufgerufene Datei/URL, übertragene Datenmenge, HTTP-Statuscode, Referrer-URL, Browsertyp und -version sowie Betriebssystem. Das ist technisch notwendig, um die Seite auszuliefern und Angriffe abzuwehren (Art. 6 Abs. 1 lit. f DSGVO, berechtigtes Interesse an einem sicheren und störungsfreien Betrieb). netcup löscht Angriffs-Logs spätestens nach 14 Tagen; Logs von Mail-, FTP- und SSH-Zugängen werden ebenfalls 14 Tage aufbewahrt. Für Webhosting-Logs lässt sich die Speicherdauer im CCP einstellen – aktuell gilt die dort hinterlegte Frist. Eine Zusammenführung der Logdaten mit anderen Datenbeständen findet nicht statt.</p>

      <!-- IP-Adresse in der Kopfzeile -->
      <p><strong>IP-Adresse in der Kopfzeile:</strong> Die oben angezeigte IP-Adresse wird per PHP serverseitig ausgelesen und nur im Moment des Seitenaufrufs im HTML ausgegeben. Sie wird von uns nicht gespeichert oder ausgewertet; sie steht nur dir selbst im Browser zur Anzeige. Unabhängig davon landet sie wie jeder Seitenaufruf in den Server-Logfiles bei netcup (siehe oben).</p>

      <!-- Cookies und Tracking -->
      <p><strong>Cookies und Tracking:</strong> Wir setzen keine Cookies, kein Webtracking und keine Analysewerkzeuge ein. Es gibt daher auch kein Einwilligungsbanner.</p>

      <!-- Discord-Widget -->
      <p><strong>Discord-Widget:</strong> Auf der Seite ist ein Widget von Discord Inc., 444 De Haro Street, San Francisco, CA 94107, USA, eingebettet. Beim Laden des Widgets wird eine Verbindung zu Discord aufgebaut und dabei unter anderem deine IP-Adresse übermittelt. Das geschieht auf Grundlage unseres berechtigten Interesses an der Darstellung der Community (Art. 6 Abs. 1 lit. f DSGVO). Discord kann Daten in die USA übertragen und verweist auf Standardvertragsklauseln als Grundlage. Weitere Informationen: <a href="https://discord.com/privacy" target="_blank" rel="noopener">discord.com/privacy</a>.</p>

      <!-- Lokale Inhalte -->
      <p><strong>Externe Inhalte:</strong> Schriften, Icons, Bilder und Skripte werden direkt von unserem Server bei netcup geladen. Es werden keine Fonts, CDNs oder sonstigen Dienste von Drittanbietern eingebunden; einzige Ausnahme ist das Discord-Widget.</p>

      <!-- Kontakt -->
      <p><strong>Kontakt:</strong> Anfragen zu Datenschutz bitte an <a href="mailto:info@schwarzfuchsbau.de">info@schwarzfuchsbau.de</a>.</p>

    </div>
  </dialog>

  <!-- Popup: AI Disclaimer -->
  <dialog class="modal" id="ai-disclaimer" aria-labelledby="ai-disclaimer-title">
    <div class="modal-head">
      <h3 id="ai-disclaimer-title"><span class="accent">//</span> AI Disclaimer</h3>
      <button class="modal-close" type="button" data-close aria-label="Schließen">&times;</button>
    </div>
    <div class="modal-body">
      <p>Teile dieser Website wurden mit Unterstützung von KI-Werkzeugen erstellt.</p>
      <p>Es wurden keine Künstler geschädigt. Wir sind gegen KI-„Kunst“ und sehen KI als Werkzeug ohne Seele.</p>
      <p>Alle Inhalte werden vor Veröffentlichung von Mitgliedern geprüft. Für Fehler oder Unstimmigkeiten bitte eine Mail an <a href="mailto:info@schwarzfuchsbau.de">info@schwarzfuchsbau.de</a>.</p>
    </div>
  </dialog>

  <!-- Popup-Steuerung -->
  <script>
    /* Öffnet das passende Popup beim Klick auf einen Footer-Link */
    document.querySelectorAll('[data-modal]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        var dlg = document.getElementById(link.dataset.modal);
        if (dlg) dlg.showModal();
      });
    });
    /* Schließt per X-Button */
    document.querySelectorAll('.modal [data-close]').forEach(function (btn) {
      btn.addEventListener('click', function () { btn.closest('dialog').close(); });
    });
    /* Schließt bei Klick auf den Hintergrund */
    document.querySelectorAll('.modal').forEach(function (dlg) {
      dlg.addEventListener('click', function (e) {
        if (e.target === dlg) dlg.close();
      });
    });
  </script>

</body>
</html>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Schwarzfuchs</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Top-Bar -->
  <div class="topbar">
    <div class="wrap">
      <span>SYS.STATUS: ONLINE // <?php echo htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN', ENT_QUOTES, 'UTF-8'); ?></span>
      <span>kontakt@schwarzfuchs.de</span>
    </div>
  </div>

  <!-- Header -->
  <header class="site">
    <div class="wrap">
      <span class="logo-glyph">&lt;/&gt;</span>
      <h1 class="glitch" data-text="Schwarzfuchs">Schwarzfuchs</h1>
      <p class="claim">Gegründet 2077 · für Technik, Kaffee &amp; konspirative Game-Nights</p>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="mainnav">
    <div class="wrap">
      <ul>
        <li><a href="#start" class="active">Start</a></li>
        <li><a href="#ueber-uns">Über uns</a></li>
        <li><a href="#vorstand">Vorstand</a></li>
        <li><a href="#termine">Termine</a></li>
        <li><a href="#mitglied">Mitglied werden</a></li>
        <li><a href="#kontakt">Kontakt</a></li>
      </ul>
    </div>
  </nav>

  <main class="wrap">

    <!-- Über uns -->
    <section id="ueber-uns" class="panel">
      <h2><span class="accent">//</span> Über uns</h2>
      <p>Wir sind ein Haufen Nerds, die sich seit 2077 jeden ersten Freitag im Monat treffen, um alte Arcades zu reparieren, Homebrew-Software zu schreiben und über die gute alte Zeit zu philosophieren – als Net noch Netz hieß.</p>
      <p>Neue Mitglieder sind jederzeit willkommen. Vorkenntnisse? Egal. Koffein-Toleranz? Erwünscht.</p>
      <ul class="facts">
        <li><strong>Mitglieder:</strong> 42</li>
        <li><strong>Gründungsjahr:</strong> 2077</li>
        <li><strong>Treffpunkt:</strong> Clubhaus, Kabuki-Str. 7</li>
      </ul>
    </section>

    <!-- Vorstand -->
    <section id="vorstand" class="panel">
      <h2><span class="accent">//</span> Vorstand</h2>
      <div class="cards">
        <article class="card">
          <h3>V. Reyes</h3>
          <p class="role">1. Vorsitzende</p>
          <p>Hält den Laden zusammen und die Server am Laufen.</p>
        </article>
        <article class="card">
          <h3>K. Tanaka</h3>
          <p class="role">2. Vorsitzender</p>
          <p>Zuständig für Kasse, Kaffee und Chaos-Prävention.</p>
        </article>
        <article class="card">
          <h3>J. Martínez</h3>
          <p class="role">Schriftführer</p>
          <p>Dokumentiert alles – außer dem, was im Logbuch bleiben muss.</p>
        </article>
      </div>
    </section>

    <!-- Termine -->
    <section id="termine" class="panel">
      <h2><span class="accent">//</span> Termine</h2>
      <table class="events">
        <thead>
          <tr><th>Datum</th><th>Veranstaltung</th><th>Ort</th></tr>
        </thead>
        <tbody>
          <tr><td>12.12.2026</td><td>Monatstreffen &amp; Retro-Gaming-Abend</td><td>Clubhaus</td></tr>
          <tr><td>03.01.2027</td><td>Workshop: Homebrew 101</td><td>Makerspace Watson</td></tr>
          <tr><td>17.01.2027</td><td>Lan-Party (48h)</td><td>Clubhaus</td></tr>
        </tbody>
      </table>
    </section>

    <!-- Mitglied werden -->
    <section id="mitglied" class="panel highlight">
      <h2><span class="accent">//</span> Mitglied werden</h2>
      <p>Jahresbeitrag: <strong class="price">60 ¤</strong> · Schüler:innen &amp; Azubis: <strong class="price">30 ¤</strong></p>
      <p>Einfach zum nächsten Termin vorbeikommen oder eine Nachricht schicken. Erstes Schnupperjahr halber Beitrag.</p>
      <a href="#kontakt" class="btn">Kontaktanfrage senden</a>
    </section>

    <!-- Kontakt -->
    <section id="kontakt" class="panel">
      <h2><span class="accent">//</span> Kontakt</h2>
      <address>
        Schwarzfuchs<br>
        Kabuki-Str. 7<br>
        101 NC Night City<br><br>
        E-Mail: <a href="mailto:kontakt@schwarzfuchs.de">kontakt@schwarzfuchs.de</a><br>
        Fon: 555-NC-7742
      </address>
    </section>

  </main>

  <!-- Footer -->
  <footer class="site">
    <div class="wrap">
      <p>&copy; 2077–2026 Schwarzfuchs · <a href="#">Impressum</a> · <a href="#">Datenschutz</a> · <a href="#">Regeln</a></p>
      <p class="sig">SYS.SHUTDOWN IN 3..2..1_</p>
    </div>
  </footer>

</body>
</html>
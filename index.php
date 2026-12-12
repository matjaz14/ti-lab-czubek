<?php
require __DIR__ . '/baza.php';

$firma = 'Szprycha';
$rok = date('Y');
$cennik = $pdo->query('SELECT nazwa, cena FROM uslugi ORDER BY cena')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Pracownia Rowerowa Szprycha w Bydgoszczy: przeglądy, naprawy i serwis rowerów. Sprawdź ofertę i cennik.">
  <title>Szprycha – pracownia rowerowa, Bydgoszcz</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <script src="theme.js"></script>
  <link rel="stylesheet" href="style.css">
  <script src="reveal.js" defer></script>
  <script src="app.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#tresc">Przejdź do treści</a>

  <header class="site-header">
    <a class="logo" href="#">
      <svg class="logo__svg" viewBox="0 0 88 48" width="56" height="31" role="img" aria-labelledby="logo-tytul">
        <title id="logo-tytul">Szprycha</title>
        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="20" cy="32" r="12" stroke-width="3.2"/>
          <circle cx="68" cy="32" r="12" stroke-width="3.2"/>
          <g stroke-width="1.5" opacity="0.85">
            <line x1="20" y1="20" x2="20" y2="44"/>
            <line x1="8" y1="32" x2="32" y2="32"/>
            <line x1="11.5" y1="23.5" x2="28.5" y2="40.5"/>
            <line x1="28.5" y1="23.5" x2="11.5" y2="40.5"/>
            <line x1="68" y1="20" x2="68" y2="44"/>
            <line x1="56" y1="32" x2="80" y2="32"/>
            <line x1="59.5" y1="23.5" x2="76.5" y2="40.5"/>
            <line x1="76.5" y1="23.5" x2="59.5" y2="40.5"/>
          </g>
          <polyline points="20,32 35,16 57,14 41,32 20,32" stroke-width="3.2"/>
          <line x1="35" y1="16" x2="41" y2="32" stroke-width="3"/>
          <polyline points="57,14 68,32" stroke-width="3.2"/>
          <line x1="30" y1="13" x2="40" y2="13" stroke-width="3.2"/>
          <polyline points="57,14 59,9 65,9" stroke-width="3"/>
          <circle class="logo__accent" cx="41" cy="32" r="4.2" stroke-width="2.8"/>
        </g>
      </svg>
      <span>Szprycha</span>
    </a>

    <nav class="menu" id="menu-glowne" aria-label="Menu główne">
      <a href="#uslugi">Usługi</a>
      <a href="#cennik">Cennik</a>
      <a class="menu__cta" href="#kontakt">Kontakt</a>
    </nav>

    <div class="header-actions">
      <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="Tryb ciemny">
        <svg class="theme-toggle__icon theme-toggle__icon--moon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
        </svg>
        <svg class="theme-toggle__icon theme-toggle__icon--sun" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="12" r="4"/>
          <line x1="12" y1="2" x2="12" y2="4"/>
          <line x1="12" y1="20" x2="12" y2="22"/>
          <line x1="4.93" y1="4.93" x2="6.34" y2="6.34"/>
          <line x1="17.66" y1="17.66" x2="19.07" y2="19.07"/>
          <line x1="2" y1="12" x2="4" y2="12"/>
          <line x1="20" y1="12" x2="22" y2="12"/>
          <line x1="4.93" y1="19.07" x2="6.34" y2="17.66"/>
          <line x1="17.66" y1="6.34" x2="19.07" y2="4.93"/>
        </svg>
      </button>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="menu-glowne">Menu</button>
    </div>
  </header>

  <main id="tresc">
    <div class="hero">
      <div class="hero__text">
        <p class="eyebrow">Twój lokalny warsztat w Bydgoszczy</p>
        <h1>Serwis rowerowy w Bydgoszczy</h1>
        <p class="hero__lead">Przeglądy, naprawy i regulacje. Szybko, uczciwie i w rozsądnej cenie.</p>
        <div class="hero__actions">
          <a class="btn btn--primary" href="#cennik">Zobacz cennik</a>
          <a class="btn btn--outline" href="#kontakt">Umów wizytę</a>
        </div>
      </div>

      <figure class="media media--hero">
        <img class="media__img" src="img/hero.webp" width="1200" height="800"
             fetchpriority="high" alt="Mechanik pochylony nad stołem warsztatowym przy pomarańczowej ramie roweru, w tle ściana z narzędziami">
      </figure>
    </div>

    <section id="uslugi" class="section">
      <div class="section__header reveal">
        <p class="eyebrow">Oferta serwisu</p>
        <h2>Usługi</h2>
        <p class="section__subtitle">Od szybkiego sprawdzenia przed trasą po kompleksowy przegląd całego roweru.</p>
      </div>

      <div class="cards">
        <article class="card reveal">
          <h3>Przegląd podstawowy</h3>
          <p>Kontrola hamulców, przerzutek, łańcucha i ciśnienia w oponach.</p>
          <div class="card__footer">
            <p class="card__price">od 120 zł</p>
            <a class="card__cta" href="#kontakt">Zapytaj o wycenę</a>
          </div>
        </article>

        <article class="card card--highlight reveal">
          <p class="card__badge">Najczęściej wybierane</p>
          <h3>Naprawy i regulacje</h3>
          <p>Wymiana dętki, regulacja hamulców i przerzutek, centrowanie kół.</p>
          <div class="card__footer">
            <p class="card__price">od 40 zł</p>
            <a class="card__cta" href="#kontakt">Zapytaj o wycenę</a>
          </div>
        </article>

        <article class="card reveal">
          <h3>Serwis generalny</h3>
          <p>Pełne czyszczenie, smarowanie, wymiana zużytych części i test jazdy.</p>
          <div class="card__footer">
            <p class="card__price">od 250 zł</p>
            <a class="card__cta" href="#kontakt">Zapytaj o wycenę</a>
          </div>
        </article>
      </div>
    </section>

    <section id="cennik" class="section">
      <div class="section__header reveal">
        <p class="eyebrow">Przejrzyste stawki</p>
        <h2>Cennik</h2>
        <p class="section__subtitle">Sprawdź orientacyjne ceny najpopularniejszych prac warsztatowych i przefiltruj listę.</p>
      </div>

      <p id="status" class="status-info" role="status"></p>

      <div class="filtr reveal">
        <label for="max">Pokaż usługi do (zł):</label>
        <input id="max" type="number" min="0" inputmode="numeric" placeholder="np. 100">
      </div>

      <div class="table-wrap reveal">
        <table class="price-table">
          <thead>
            <tr>
              <th scope="col">Usługa</th>
              <th scope="col" class="num">Cena</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cennik as $usluga): ?>
              <tr>
                <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                <td class="num"><?= $usluga['cena'] ?> zł</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="chart-card reveal">
        <h3>Popularność usług</h3>
        <svg id="wykres" class="wykres" viewBox="0 0 520 40" role="img"
             aria-label="Wykres popularności usług"></svg>
      </div>
    </section>
  </main>

  <footer id="kontakt" class="site-footer">
    <div class="site-footer__inner">
      <p class="eyebrow eyebrow--dark">Odwiedź nas</p>
      <h2>Kontakt</h2>
      <p class="site-footer__subtitle">Wpadnij z rowerem do warsztatu w Bydgoszczy albo zadzwoń, aby umówić dogodny termin.</p>

      <div class="footer-grid">
        <address class="contact-tiles reveal">
          <div class="contact-tile">
            <span class="contact-tile__label">Adres</span>
            <p>
              Pracownia Rowerowa Szprycha<br>
              ul. Przykładowa 12, 85-000 Bydgoszcz
            </p>
          </div>
          <div class="contact-tile contact-tile--accent">
            <span class="contact-tile__label">Kontakt bezpośredni</span>
            <p class="contact-tile__line">Tel.: <a href="tel:+48500100200">500 100 200</a></p>
            <p class="contact-tile__line">E-mail: <a href="mailto:kontakt@szprycha.example">kontakt@szprycha.example</a></p>
          </div>
          <div class="contact-tile">
            <span class="contact-tile__label">Godziny otwarcia</span>
            <p>Pn–Pt 9:00–17:00, sob. 9:00–13:00</p>
          </div>
        </address>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= $rok ?> <?= $firma ?></p>
      </div>
    </div>
  </footer>
</body>
</html>
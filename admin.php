<?php
require __DIR__ . '/auth.php';   // 1. strażnik
require __DIR__ . '/baza.php';

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   // 2. obsługa formularzy
    $akcja = $_POST['akcja'] ?? '';

    if ($akcja === 'dodaj') {
        $nazwa = trim($_POST['nazwa'] ?? '');
        $cena = (int) ($_POST['cena'] ?? 0);

        if ($nazwa !== '' && mb_strlen($nazwa) <= 100 && $cena > 0) {
            $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
            $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);
            header('Location: admin.php?ok=dodano');
            exit;
        }
        $blad = 'Podaj nazwę (do 100 znaków) i cenę większą od zera.';
    }

    if ($akcja === 'usun') {
        $z = $pdo->prepare('DELETE FROM uslugi WHERE id = :id');
        $z->execute(['id' => (int) ($_POST['id'] ?? 0)]);
        header('Location: admin.php?ok=usunieto');
        exit;
    }
}

$komunikaty = [
    'dodano' => 'Usługa dodana.',
    'usunieto' => 'Usługa usunięta.',
    'zapisano' => 'Zmiany zapisane.',
];
$ok = $komunikaty[$_GET['ok'] ?? ''] ?? '';

// 3. lista usług do tabeli
$uslugi = $pdo->query('SELECT id, nazwa, cena FROM uslugi ORDER BY nazwa')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panel – Szprycha</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <script src="theme.js"></script>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
  <link rel="stylesheet" href="admin.css">
  <script src="admin.js" defer></script>
</head>
<body>
  <a class="skip-link" href="#tresc">Przejdź do treści</a>

  <nav class="navbar navbar-expand navbar-dark navbar-szprycha mb-4" aria-label="Nawigacja panelu">
    <div class="container">
      <span class="navbar-brand">
        <svg class="logo__svg" viewBox="0 0 88 48" width="44" height="24" role="img" aria-labelledby="logo-tytul-panel">
          <title id="logo-tytul-panel">Szprycha</title>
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
        <span class="navbar-brand__label">Panel</span>
      </span>

      <div class="navbar-nav ms-auto align-items-center gap-2">
        <a class="nav-link" href="index.php">Zobacz stronę</a>
        <a class="nav-link" href="wyloguj.php">Wyloguj</a>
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
      </div>
    </div>
  </nav>

  <main id="tresc" class="container pb-5">
    <div class="mb-4">
      <h1 class="h3 mb-1">Cennik usług</h1>
      <p class="text-body-secondary mb-0">Zalogowano jako <strong class="text-body"><?= htmlspecialchars($_SESSION['uzytkownik']) ?></strong>.</p>
    </div>

    <?php if ($ok !== ''): ?>
      <div class="alert alert-success"><?= htmlspecialchars($ok) ?></div>
    <?php endif; ?>

    <?php if ($blad !== ''): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($blad) ?></div>
    <?php endif; ?>

    <div id="komunikat" role="status"></div>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card card-szprycha overflow-hidden">
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-dark">
                <tr>
                  <th scope="col">Usługa</th>
                  <th scope="col" class="text-end">Cena</th>
                  <th scope="col"><span class="visually-hidden">Akcje</span></th>
                </tr>
              </thead>
              <tbody id="tabela-uslug">
                <?php foreach ($uslugi as $usluga): ?>
                  <tr>
                    <td><?= htmlspecialchars($usluga['nazwa']) ?></td>
                    <td class="text-end"><?= (int) $usluga['cena'] ?> zł</td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-2">
                        <a class="btn btn-sm btn-outline-secondary" href="edytuj.php?id=<?= (int) $usluga['id'] ?>">Edytuj<span class="visually-hidden"> usługę <?= htmlspecialchars($usluga['nazwa']) ?></span></a>
                        <form method="post" class="d-inline">
                          <input type="hidden" name="akcja" value="usun">
                          <input type="hidden" name="id" value="<?= (int) $usluga['id'] ?>">
                          <button class="btn btn-sm btn-outline-danger">Usuń<span class="visually-hidden"> usługę <?= htmlspecialchars($usluga['nazwa']) ?></span></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-szprycha">
          <div class="card-body p-4">
            <h2 class="h5 mb-1">Dodaj usługę</h2>
            <p class="text-body-secondary small mb-3">Nowa pozycja od razu pojawi się w cenniku na stronie.</p>
            <form method="post" id="formularz-dodaj">
              <input type="hidden" name="akcja" value="dodaj">
              <div class="mb-3">
                <label for="nazwa" class="form-label">Nazwa</label>
                <input id="nazwa" name="nazwa" class="form-control" required maxlength="100">
              </div>
              <div class="mb-3">
                <label for="cena" class="form-label">Cena (zł)</label>
                <input id="cena" name="cena" type="number" min="1" class="form-control" required>
              </div>
              <button class="btn btn-primary w-100">Dodaj</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
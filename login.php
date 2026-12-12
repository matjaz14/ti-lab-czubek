<?php
session_start();
require __DIR__ . '/baza.php';

if (!empty($_SESSION['uzytkownik'])) {
    header('Location: admin.php');
    exit;
}

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $z = $pdo->prepare(
        'SELECT login, haslo_hash FROM uzytkownicy WHERE login = :login');
    $z->execute(['login' => trim($_POST['login'] ?? '')]);
    $u = $z->fetch();

    if ($u && password_verify($_POST['haslo'] ?? '', $u['haslo_hash'])) {
        session_regenerate_id(true);
        $_SESSION['uzytkownik'] = $u['login'];
        header('Location: admin.php');
        exit;
    }
    $blad = 'Błędny login lub hasło.';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logowanie – Szprycha</title>
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <script src="theme.js"></script>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="login-shell">
  <a class="skip-link" href="#tresc">Przejdź do treści</a>

  <div class="login-topbar">
    <button class="theme-toggle theme-toggle--surface" type="button" data-theme-toggle aria-pressed="false" aria-label="Tryb ciemny">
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

  <main id="tresc" class="container py-5 my-auto">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-4">
        <div class="card card-szprycha">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <div class="login-brand mb-3">
                <svg class="logo__svg" viewBox="0 0 88 48" width="52" height="28" role="img" aria-labelledby="logo-tytul-login">
                  <title id="logo-tytul-login">Szprycha</title>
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
              </div>
              <h1 class="h3 mb-1">Logowanie</h1>
              <p class="text-body-secondary mb-0">Zaloguj się, aby zarządzać cennikiem.</p>
            </div>

            <?php if ($blad !== ''): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($blad) ?></div>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label for="login" class="form-label">Login</label>
                <input id="login" name="login" class="form-control" autocomplete="username" required>
              </div>
              <div class="mb-3">
                <label for="haslo" class="form-label">Hasło</label>
                <input id="haslo" name="haslo" type="password" class="form-control" autocomplete="current-password" required>
              </div>
              <button class="btn btn-primary w-100">Zaloguj</button>
            </form>
          </div>
        </div>

        <p class="text-center mt-3 mb-0"><a href="index.php">← Wróć na stronę</a></p>
      </div>
    </div>
  </main>
</body>
</html>
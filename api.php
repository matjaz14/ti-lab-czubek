<?php
require __DIR__ . '/baza.php';

header('Content-Type: application/json; charset=utf-8');   

function odpowiedz(int $kod, array $dane): void
{
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);        
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $max = trim($_GET['max'] ?? '');
    $sql = 'SELECT id, nazwa, cena, popularnosc FROM uslugi';

    if ($max === '') {
        $z = $pdo->query($sql . ' ORDER BY cena');
    } else {
        if (!ctype_digit($max) || strlen($max) > 9) {
            odpowiedz(400, ['blad' => 'Parametr max musi być liczbą całkowitą.']);
        }
        $z = $pdo->prepare($sql . ' WHERE cena <= :max ORDER BY cena');
        $z->execute(['max' => (int) $max]);
    }

    odpowiedz(200, $z->fetchAll());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_start();
    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, ['blad' => 'Musisz być zalogowany.']);
    }

    if (!str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
        odpowiedz(415, ['blad' => 'Wymagany Content-Type: application/json.']);
    }

    $dane = json_decode(file_get_contents('php://input'), true);   
    if (!is_array($dane)) {
        odpowiedz(400, ['blad' => 'Niepoprawny JSON.']);
    }

    $nazwa = is_string($dane['nazwa'] ?? null) ? trim($dane['nazwa']) : '';
    $cena = $dane['cena'] ?? null;

    if ($nazwa === '' || mb_strlen($nazwa) > 100 || !is_int($cena) || $cena <= 0 || $cena > 1000000) {
        odpowiedz(400, ['blad' => 'Podaj nazwę (do 100 znaków) i cenę całkowitą większą od zera.']);
    }

    $z = $pdo->prepare('INSERT INTO uslugi (nazwa, cena) VALUES (:nazwa, :cena)');
    $z->execute(['nazwa' => $nazwa, 'cena' => $cena]);

    odpowiedz(201, [
        'id' => (int) $pdo->lastInsertId(),
        'nazwa' => $nazwa,
        'cena' => $cena,
        'popularnosc' => 0,
    ]);
}

header('Allow: GET, POST');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
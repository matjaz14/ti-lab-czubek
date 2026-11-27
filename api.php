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

header('Allow: GET');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);
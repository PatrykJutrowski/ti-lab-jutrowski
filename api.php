
<?php

require __DIR__ . '/baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

// Pobieranie usług z bazy danych
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $uslugi = $pdo->query(
        'SELECT id, nazwa, cena FROM uslugi ORDER BY cena'
    )->fetchAll();

    odpowiedz(200, $uslugi);
}

header('Allow: GET');

odpowiedz(405, [
    'blad' => 'Metoda niedozwolona.'
]);

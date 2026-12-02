
<?php

require __DIR__ . '/baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $max = $_GET['max'] ?? '';

    if ($max !== '') {

        $max = filter_var($max, FILTER_VALIDATE_INT);

        if ($max === false || $max < 0) {
            odpowiedz(400, ['blad' => 'Nieprawidlowa cena.']);
        }

        $stmt = $pdo->prepare(
            'SELECT id, nazwa, cena, popularnosc
             FROM uslugi
             WHERE cena <= :max
             ORDER BY cena'
        );

        $stmt->bindValue(':max', $max, PDO::PARAM_INT);
        $stmt->execute();

        $uslugi = $stmt->fetchAll();

    } else {

        $uslugi = $pdo->query(
            'SELECT id, nazwa, cena, popularnosc
             FROM uslugi ORDER BY cena'
        )->fetchAll();

    }

    odpowiedz(200, $uslugi);
}

header('Allow: GET');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);


<?php

require __DIR__ . '/baza.php';

header('Content-Type: application/json; charset=utf-8');

function odpowiedz(int $kod, array $dane): void {
    http_response_code($kod);
    echo json_encode($dane, JSON_UNESCAPED_UNICODE);
    exit;
}

// GET - pobieranie usług

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $max = $_GET['max'] ?? '';

    if ($max !== '') {

        $max = filter_var($max, FILTER_VALIDATE_INT);

        if ($max === false || $max < 0) {
            odpowiedz(400, ['blad' => 'Nieprawidłowa cena.']);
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

// POST - dodawanie usług

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    session_start();

    if (empty($_SESSION['uzytkownik'])) {
        odpowiedz(401, [
            'blad' => 'Musisz się zalogować.'
        ]);
    }

    $typ = strtolower(trim(explode(
        ';', $_SERVER['CONTENT_TYPE'] ?? ''
    )[0]));

    if ($typ !== 'application/json') {
        odpowiedz(415, [
            'blad' => 'Wymagany format JSON.'
        ]);
    }

    $dane = json_decode(
        file_get_contents('php://input'), true
    );

    if (!is_array($dane)) {
        odpowiedz(400, [
            'blad' => 'Nieprawidłowy JSON.'
        ]);
    }

    $nazwa = is_string($dane['nazwa'] ?? null)
        ? trim($dane['nazwa'])
        : '';

    $cena = $dane['cena'] ?? null;

    if (
        $nazwa === '' ||
        mb_strlen($nazwa) > 100 ||
        !is_int($cena) ||
        $cena < 1
    ) {
        odpowiedz(400, [
            'blad' => 'Podaj poprawną nazwę i cenę.'
        ]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO uslugi (nazwa, cena, popularnosc)
         VALUES (:nazwa, :cena, 0)'
    );

    $stmt->execute([
        'nazwa' => $nazwa,
        'cena' => $cena
    ]);

    odpowiedz(201, [
        'id' => (int) $pdo->lastInsertId(),
        'nazwa' => $nazwa,
        'cena' => $cena,
        'popularnosc' => 0
    ]);
}

header('Allow: GET, POST');
odpowiedz(405, ['blad' => 'Metoda niedozwolona.']);

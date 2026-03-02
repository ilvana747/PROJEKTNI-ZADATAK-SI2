<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validacija podataka
    $ime     = trim($_POST['ime'] ?? '');
    $prezime = trim($_POST['prezime'] ?? '');
    $email   = trim($_POST['email'] ?? '');

    $errors = [];

    if (empty($ime)) {
        $errors[] = 'Ime je obavezno.';
    } elseif (strlen($ime) > 100) {
        $errors[] = 'Ime ne smije biti duže od 100 karaktera.';
    }

    if (empty($prezime)) {
        $errors[] = 'Prezime je obavezno.';
    } elseif (strlen($prezime) > 100) {
        $errors[] = 'Prezime ne smije biti duže od 100 karaktera.';
    }

    if (empty($email)) {
        $errors[] = 'Email je obavezan.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email format nije ispravan.';
    } elseif (strlen($email) > 150) {
        $errors[] = 'Email ne smije biti duži od 150 karaktera.';
    }

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    // Provjera da li email već postoji
    $checkStmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $checkStmt->execute([$email]);
    if ($checkStmt->fetch()) {
        echo json_encode(['success' => false, 'errors' => ['Korisnik s ovim emailom već postoji.']]);
        exit;
    }

    // INSERT - zaštita od SQL Injection putem prepared statements
    $stmt = $pdo->prepare('INSERT INTO users (ime, prezime, email) VALUES (?, ?, ?)');
    $stmt->execute([$ime, $prezime, $email]);

    echo json_encode(['success' => true, 'message' => 'Korisnik uspješno dodan!', 'id' => $pdo->lastInsertId()]);
} else {
    echo json_encode(['success' => false, 'errors' => ['Neispravna metoda zahtjeva.']]);
}
?>

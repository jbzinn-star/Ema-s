<?php
// === MySQL credentials ===
// Ajuste para o seu ambiente (XAMPP/WAMP/hospedagem).
$DB_HOST = 'localhost';
$DB_NAME = 'mural_emaus';
$DB_USER = 'root';
$DB_PASS = '';

// === PDO connection ===
try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "Erro ao conectar ao banco: " . htmlspecialchars($e->getMessage());
    exit;
}
?>
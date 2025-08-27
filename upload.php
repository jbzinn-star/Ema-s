<?php
require_once __DIR__.'/config.php';

// Configurações
$maxSize = 5 * 1024 * 1024; // 5MB
$allowedMime = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    exit('Falha no upload. Tente novamente.');
}

if (!is_uploaded_file($_FILES['image']['tmp_name'])) {
    http_response_code(400);
    exit('Upload inválido.');
}

// Verifica tamanho
if ($_FILES['image']['size'] > $maxSize) {
    http_response_code(400);
    exit('Arquivo muito grande. Máximo 5MB.');
}

// Verifica MIME real
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES['image']['tmp_name']);
if (!isset($allowedMime[$mime])) {
    http_response_code(400);
    exit('Formato de imagem não suportado.');
}

$ext = $allowedMime[$mime];
$basename = bin2hex(random_bytes(8)) . '-' . time();
$filename = $basename . '.' . $ext;
$destination = __DIR__ . '/uploads/' . $filename;

// Reduz metadados e move arquivo
if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
    http_response_code(500);
    exit('Não foi possível salvar o arquivo.');
}

// Legenda
$caption = isset($_POST['caption']) ? trim($_POST['caption']) : null;
if ($caption !== null && $caption !== '') {
    $caption = mb_substr($caption, 0, 140, 'UTF-8');
} else {
    $caption = null;
}

// Salva no banco
$stmt = $pdo->prepare("INSERT INTO photos (filename, caption, uploader_ip) VALUES (?, ?, ?)");
$stmt->execute([$filename, $caption, $_SERVER['REMOTE_ADDR'] ?? null]);

header('Location: index.php');
exit;
?>
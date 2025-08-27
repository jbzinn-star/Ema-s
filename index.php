<?php
require_once __DIR__.'/config.php';

// Buscar fotos mais recentes primeiro
$stmt = $pdo->query("SELECT id, filename, caption, created_at FROM photos ORDER BY created_at DESC");
$photos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bem-vindos ao Mural Emaús</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="hero">
    <div class="overlay"></div>
    <div class="hero-content">
      <h1>Bem-vindos ao Mural Emaús</h1>
      <p>Compartilhe seus momentos especiais com a comunidade.</p>
    </div>
  </header>

  <main class="container">
    <section class="card upload-card">
      <h2>Enviar foto</h2>
      <form id="uploadForm" class="upload-form" action="upload.php" method="post" enctype="multipart/form-data">
        <div class="field">
          <label for="image">Selecione uma imagem (JPG, PNG, WEBP até 5MB):</label>
          <input type="file" id="image" name="image" accept="image/*" required />
        </div>
        <div class="field">
          <label for="caption">Legenda (opcional, até 140 caracteres):</label>
          <input type="text" id="caption" name="caption" maxlength="140" placeholder="Escreva uma legenda..." />
        </div>
        <div id="preview" class="preview hidden">
          <img id="previewImg" alt="Pré-visualização" />
        </div>
        <button type="submit" class="btn">Publicar no mural</button>
      </form>
    </section>

    <section class="gallery">
      <?php if (empty($photos)): ?>
        <p class="muted">Nenhuma foto publicada ainda. Seja o primeiro!</p>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($photos as $p): ?>
            <figure class="tile">
              <a href="<?='uploads/' . rawurlencode($p['filename'])?>" target="_blank" rel="noopener">
                <img loading="lazy" src="<?='uploads/' . htmlspecialchars($p['filename'])?>" alt="<?=htmlspecialchars($p['caption'] ?: 'Foto do mural')?>" />
              </a>
              <?php if (!empty($p['caption'])): ?>
                <figcaption>
                  <span class="caption"><?=htmlspecialchars($p['caption'])?></span>
                  <span class="hashtag">#Emaús</span>
                </figcaption>
              <?php else: ?>
                <figcaption>
                  <span class="hashtag">#Emaús</span>
                </figcaption>
              <?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer class="footer">
    <small>&copy; <?=date('Y');?> Mural Emaús. Feito com carinho.</small>
  </footer>

  <script src="script.js"></script>
</body>
</html>
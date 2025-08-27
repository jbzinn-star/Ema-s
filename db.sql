-- Banco de Dados: mural_emaus
CREATE DATABASE IF NOT EXISTS mural_emaus CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mural_emaus;

-- Tabela de fotos
CREATE TABLE IF NOT EXISTS photos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(255) NOT NULL,
  caption VARCHAR(255) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  uploader_ip VARCHAR(45) DEFAULT NULL
);

-- Index para ordenação por data
CREATE INDEX idx_photos_created_at ON photos(created_at DESC);
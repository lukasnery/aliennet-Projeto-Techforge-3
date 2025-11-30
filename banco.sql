CREATE DATABASE IF NOT EXISTS aliennet;
USE aliennet;

CREATE TABLE IF NOT EXISTS planos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(100) NOT NULL,
  descricao TEXT NOT NULL
);

INSERT INTO planos (titulo, descricao) VALUES
('Internet Base', 'Ideal para residências. Conexão estável com suporte humanizado.'),
('Plano Intergaláctico', '900 Mega para streaming, jogos online e múltiplos dispositivos.'),
('Internet Empresarial', 'Soluções dedicadas com performance e garantia de uptime para negócios.'),
('Internet Rural', 'Cobertura ampla para áreas rurais, conectividade até nos confins da galáxia.');

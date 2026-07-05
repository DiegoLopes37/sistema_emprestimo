CREATE DATABASE IF NOT EXISTS sistema_emprestimos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sistema_emprestimos;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(120) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO usuarios (nome, email, senha_hash) VALUES
('Administrador', 'admin@email.com',
 '$2y$10$ulIVJHg8mWT6S2E7iyQNyOij/k/tCKTje87MXrKr3BsKhBjnbsfle');

CREATE TABLE IF NOT EXISTS categorias (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categorias (categoria) VALUES
('Notebook'),
('Data show / Projetor'),
('Câmera fotográfica'),
('Roteador');

CREATE TABLE IF NOT EXISTS emprestimos (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_produto  VARCHAR(120) NOT NULL,
    descricao     TEXT NOT NULL,
    categoria_id  INT UNSIGNED NOT NULL,
    numero_serie  VARCHAR(60) NOT NULL,
    situacao      ENUM('disponivel','emprestado','manutencao') NOT NULL DEFAULT 'disponivel',
    criado_em     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias(id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO emprestimos (nome_produto, descricao, categoria_id, numero_serie, situacao) VALUES
('Notebook Dell Inspiron 15',
 'Notebook i5 10ª geração, 8GB RAM, SSD 256GB. Carregador e mouse incluídos.',
 1, 'PAT-2024-001', 'disponivel'),
('Notebook Lenovo ThinkPad E14',
 'ThinkPad E14 i7 11ª geração, 16GB RAM, SSD 512GB. Teclado retroiluminado.',
 1, 'PAT-2024-002', 'manutencao'),
('Projetor Epson S41+',
 'Projetor 3300 lumens, resolução SVGA, com controle remoto e cabo VGA.',
 2, 'PAT-2024-003', 'emprestado'),
('Projetor BenQ MH560',
 'Projetor Full HD 1080p, 3800 lumens, HDMI e USB. Ideal para salas grandes.',
 2, 'PAT-2024-004', 'disponivel'),
('Câmera Canon EOS T7',
 'Câmera DSLR 24.1MP com lente 18-55mm, bateria reserva e cartão SD 32GB.',
 3, 'PAT-2024-005', 'disponivel'),
('Câmera Sony ZV-E10',
 'Câmera mirrorless 24.2MP, ideal para vídeo e foto. Lente 16-50mm inclusa.',
 3, 'PAT-2024-006', 'emprestado'),
('Roteador TP-Link Archer AC1200',
 'Roteador dual-band 2.4/5GHz, 4 portas LAN, com adaptador e cabo de rede.',
 4, 'PAT-2024-007', 'disponivel'),
('Roteador Asus RT-AX55',
 'Roteador Wi-Fi 6 AX1800, dual-band, 4 portas Gigabit LAN. Alto desempenho.',
 4, 'PAT-2024-008', 'disponivel');

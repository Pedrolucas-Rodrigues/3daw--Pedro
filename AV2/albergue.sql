CREATE DATABASE IF NOT EXISTS albergue_almeida CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE albergue_almeida;
CREATE TABLE IF NOT EXISTS usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 telefone VARCHAR(20), senha VARCHAR(255) NOT NULL,
 tipo_usuario ENUM('cliente','admin') NOT NULL DEFAULT 'cliente', data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS quartos (
 id INT AUTO_INCREMENT PRIMARY KEY, numero VARCHAR(20) NOT NULL UNIQUE, descricao TEXT,
 capacidade INT NOT NULL, caracteristicas TEXT, status ENUM('ativo','inativo') NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS camas (
 id INT AUTO_INCREMENT PRIMARY KEY, quarto_id INT NOT NULL, identificacao VARCHAR(50) NOT NULL,
 tipo VARCHAR(50), caracteristicas TEXT, valor_diaria DECIMAL(10,2) NOT NULL,
 status ENUM('disponivel','manutencao','inativa') NOT NULL DEFAULT 'disponivel',
 CONSTRAINT fk_camas_quarto FOREIGN KEY(quarto_id) REFERENCES quartos(id) ON DELETE RESTRICT,
 UNIQUE KEY uq_cama_quarto(quarto_id,identificacao)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reservas (
 id INT AUTO_INCREMENT PRIMARY KEY, usuario_id INT NOT NULL, data_entrada DATE NOT NULL, data_saida DATE NOT NULL,
 valor_total DECIMAL(10,2) NOT NULL, status ENUM('pendente','confirmada','cancelada') NOT NULL DEFAULT 'pendente',
 data_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_reservas_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
 INDEX idx_reservas_periodo(data_entrada,data_saida,status)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reserva_camas (
 id INT AUTO_INCREMENT PRIMARY KEY, reserva_id INT NOT NULL, cama_id INT NOT NULL, valor_diaria DECIMAL(10,2) NOT NULL,
 CONSTRAINT fk_rc_reserva FOREIGN KEY(reserva_id) REFERENCES reservas(id) ON DELETE RESTRICT,
 CONSTRAINT fk_rc_cama FOREIGN KEY(cama_id) REFERENCES camas(id) ON DELETE RESTRICT,
 UNIQUE KEY uq_reserva_cama(reserva_id,cama_id), INDEX idx_rc_cama(cama_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pagamentos (
 id INT AUTO_INCREMENT PRIMARY KEY, reserva_id INT NOT NULL, valor DECIMAL(10,2) NOT NULL,
 forma_pagamento VARCHAR(50), status ENUM('pendente','pago','cancelado') NOT NULL DEFAULT 'pendente', data_pagamento DATETIME,
 CONSTRAINT fk_pagamento_reserva FOREIGN KEY(reserva_id) REFERENCES reservas(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

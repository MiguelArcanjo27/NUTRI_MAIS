-- Vínculo entre cliente (usuarios) e profissional (profissionais).
-- Rode UMA vez:  mysql -u root -p nutriplus < backend/database/migracao_vinculos.sql

CREATE TABLE IF NOT EXISTS vinculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    profissional_id INT NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_vinculo (cliente_id, profissional_id),
    FOREIGN KEY (cliente_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE
) ENGINE=InnoDB;

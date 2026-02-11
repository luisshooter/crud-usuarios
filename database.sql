-- =====================================================
-- Script de Criação do Banco de Dados
-- Sistema CRUD de Usuários - Laravel MVC
-- =====================================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS crud_usuarios 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Selecionar banco de dados
USE crud_usuarios;

-- Criar tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefone VARCHAR(20) NULL,
    data_nascimento DATE NULL,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Índices para melhorar performance
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dados de exemplo (opcional)
INSERT INTO usuarios (nome, email, telefone, data_nascimento, status) VALUES
('João da Silva', 'joao.silva@email.com', '(11) 98765-4321', '1990-05-15', 'ativo'),
('Maria Santos', 'maria.santos@email.com', '(11) 97654-3210', '1985-08-22', 'ativo'),
('Pedro Oliveira', 'pedro.oliveira@email.com', '(21) 96543-2109', '1992-03-10', 'ativo'),
('Ana Costa', 'ana.costa@email.com', '(31) 95432-1098', '1988-11-30', 'inativo'),
('Carlos Souza', 'carlos.souza@email.com', '(41) 94321-0987', '1995-07-18', 'ativo'),
('Juliana Lima', 'juliana.lima@email.com', '(51) 93210-8765', '1993-12-05', 'ativo'),
('Roberto Alves', 'roberto.alves@email.com', '(61) 92109-7654', '1987-09-20', 'ativo'),
('Fernanda Rocha', 'fernanda.rocha@email.com', '(71) 91098-6543', '1991-06-14', 'inativo'),
('Ricardo Mendes', 'ricardo.mendes@email.com', '(81) 90987-5432', '1994-02-28', 'ativo'),
('Patricia Ferreira', 'patricia.ferreira@email.com', '(85) 89876-4321', '1989-11-11', 'ativo');

-- Verificar dados inseridos
SELECT * FROM usuarios ORDER BY created_at DESC;

-- =====================================================
-- Consultas Úteis
-- =====================================================

-- Listar todos os usuários ativos
-- SELECT * FROM usuarios WHERE status = 'ativo' ORDER BY nome;

-- Listar todos os usuários inativos
-- SELECT * FROM usuarios WHERE status = 'inativo' ORDER BY nome;

-- Contar total de usuários por status
-- SELECT status, COUNT(*) as total FROM usuarios GROUP BY status;

-- Buscar usuário por email
-- SELECT * FROM usuarios WHERE email = 'joao.silva@email.com';

-- Buscar usuários por parte do nome
-- SELECT * FROM usuarios WHERE nome LIKE '%Silva%';

-- Buscar usuários cadastrados nos últimos 30 dias
-- SELECT * FROM usuarios WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Atualizar status de um usuário
-- UPDATE usuarios SET status = 'inativo' WHERE id = 1;

-- Excluir um usuário
-- DELETE FROM usuarios WHERE id = 1;

-- Resetar a tabela (CUIDADO: Remove todos os dados!)
-- TRUNCATE TABLE usuarios;

-- =====================================================
-- Backup e Restore
-- =====================================================

-- Para fazer backup:
-- mysqldump -u root -p crud_usuarios > backup_crud_usuarios.sql

-- Para restaurar backup:
-- mysql -u root -p crud_usuarios < backup_crud_usuarios.sql

-- =====================================================
-- Fim do Script
-- =====================================================

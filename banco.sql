-- Script SQL para Criação e População Inicial do Banco de Dados
-- Banco de dados: `adocao_animais`

CREATE DATABASE IF NOT EXISTS `adocao_animais` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `adocao_animais`;

-- --------------------------------------------------------

-- Remover tabelas existentes para garantir importação limpa
DROP TABLE IF EXISTS `adocoes`;
DROP TABLE IF EXISTS `adotantes`;
DROP TABLE IF EXISTS `animais`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `animais`
--
CREATE TABLE `animais` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `especie` ENUM('cão', 'gato', 'outro') NOT NULL,
  `raca` VARCHAR(100),
  `idade` INT,
  `porte` ENUM('pequeno', 'médio', 'grande'),
  `sexo` ENUM('macho', 'fêmea') NOT NULL,
  `descricao` TEXT,
  `status` ENUM('disponível', 'em processo', 'adotado') DEFAULT 'disponível',
  `foto` VARCHAR(255),
  `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- População inicial da tabela `animais`
--
INSERT INTO `animais` (`nome`, `especie`, `raca`, `idade`, `porte`, `sexo`, `descricao`, `status`, `foto`) VALUES
('Bolinha', 'cão', 'SRD', 10, 'pequeno', 'macho', 'Cãozinho muito brincalhão, alegre e carinhoso. Castrado.', 'disponível', 'Assets/Bolinha.jpeg'),
('Valentina', 'gato', 'SRD', 5, 'pequeno', 'fêmea', 'Gatinha amorosa e dorminhoca. Castrada.', 'disponível', 'Assets/Valentina.jpeg'),
('Jorge', 'cão', 'SRD', 7, 'médio', 'macho', 'Cão de guarda dócil e muito companheiro. Castrado.', 'disponível', 'Assets/Jorge.jpeg'),
('Pérola', 'gato', 'Persa', 11, 'pequeno', 'fêmea', 'Gatinha calma e independente. Castrada.', 'disponível', 'Assets/perola.jpeg'),
('Boris', 'cão', 'SRD', 3, 'grande', 'macho', 'Cão jovem, ativo e brincalhão. Castrado.', 'disponível', 'Assets/Boris.jpeg'),
('Creme', 'gato', 'SRD', 2, 'pequeno', 'macho', 'Gatinho dócil, carinhoso e muito brincalhão. Castrado.', 'disponível', 'Assets/creme.jpeg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `adotantes`
--
CREATE TABLE `adotantes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) UNIQUE NOT NULL,
  `telefone` VARCHAR(20),
  `endereco` TEXT,
  `data_cadastro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- População inicial da tabela `adotantes`
--
INSERT INTO `adotantes` (`nome`, `email`, `telefone`, `endereco`) VALUES
('Carlos Silva', 'carlos@email.com', '(21) 99999-8888', 'Rua das Flores, 123 - Centro, Rio de Janeiro - RJ'),
('Mariana Souza', 'mariana@email.com', '(21) 98888-7777', 'Av. Atlântica, 456 - Copacabana, Rio de Janeiro - RJ');

-- --------------------------------------------------------

--
-- Estrutura para tabela `adocoes`
--
CREATE TABLE `adocoes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `animal_id` INT NOT NULL,
  `adotante_id` INT NOT NULL,
  `data_solicitacao` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('pendente', 'aprovada', 'recusada') DEFAULT 'pendente',
  `observacoes` TEXT,
  FOREIGN KEY (`animal_id`) REFERENCES `animais` (`id`),
  FOREIGN KEY (`adotante_id`) REFERENCES `adotantes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- População inicial da tabela `adocoes`
--
INSERT INTO `adocoes` (`animal_id`, `adotante_id`, `status`, `observacoes`) VALUES
(1, 1, 'pendente', 'Solicitante tem casa com quintal espaçoso e outros cães.');

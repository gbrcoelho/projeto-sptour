-- Criação do Banco de Dados para o projeto SPTour
-- Copie todo este código e cole na aba "SQL" do seu phpMyAdmin (na raiz, sem selecionar nenhum banco antes)

-- 1. Cria o banco de dados se ele não existir
CREATE DATABASE IF NOT EXISTS `sptour_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sptour_db`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuario`
--

CREATE TABLE `tb_usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_usuario`
--

INSERT INTO `tb_usuario` (`id`, `nome`, `email`, `senha`, `data_cadastro`) VALUES
(1, 'Guilherme Campos', 'guicamposreis08@gmail.com', '$2y$10$OL7iP6VrJp3ozlPfQFe82OU4c.JGD82o35gaNSZH.HnvNHz4.8LSG', '2025-09-23 19:11:39');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_restaurantes`
--

CREATE TABLE `tb_restaurantes` (
  `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Um número de identificação único para cada restaurante.',
  `nome` varchar(255) NOT NULL COMMENT 'O nome do restaurante.',
  `descricao` text NOT NULL COMMENT 'A descrição longa que vai na página de detalhes.',
  `endereco` varchar(255) NOT NULL COMMENT 'O endereço completo.',
  `telefone` varchar(20) NOT NULL COMMENT 'O número de telefone.',
  `tipo_cozinha` varchar(100) NOT NULL COMMENT 'Ex: "Pizzaria", "Japonesa".',
  `faixa_preco` varchar(10) NOT NULL COMMENT 'Ex: "$$", "$$$".',
  `horario` varchar(255) NOT NULL COMMENT 'O horário de funcionamento.',
  `foto_principal` varchar(255) NOT NULL COMMENT 'O nome do arquivo da imagem (ex: "primos.jpg").',
  `nota_avaliacao` decimal(3,1) NOT NULL COMMENT 'A nota, como 4.5 (3 dígitos no total, 1 decimal).',
  `bairro` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Estrutura para tabela `tb_avaliacoes`
--

CREATE TABLE `tb_avaliacoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `restaurante_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nota` int(1) NOT NULL,
  `comentario` text NOT NULL,
  `data_avaliacao` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_avaliacoes_restaurante` (`restaurante_id`),
  KEY `fk_avaliacoes_usuario` (`usuario_id`),
  CONSTRAINT `fk_avaliacoes_restaurante` FOREIGN KEY (`restaurante_id`) REFERENCES `tb_restaurantes` (`id`),
  CONSTRAINT `fk_avaliacoes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `tb_usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_avaliacoes`
--

INSERT INTO `tb_avaliacoes` (`id`, `restaurante_id`, `usuario_id`, `nota`, `comentario`, `data_avaliacao`) VALUES
(7, 2, 1, 5, 'Perfeito!!', '2025-09-25 19:39:13');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_usuario_preferencias`
--

CREATE TABLE `tb_usuario_preferencias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `preferencia` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_usuario_preferencias` (`usuario_id`),
  CONSTRAINT `fk_usuario_preferencias` FOREIGN KEY (`usuario_id`) REFERENCES `tb_usuario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_solicitacoes_cadastro`
-- (ADICIONADA: Necessária para o funcionamento do cadastro-local.php)
--

CREATE TABLE `tb_solicitacoes_cadastro` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_proprietario` varchar(255) NOT NULL,
  `nome_estabelecimento` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cnpj` varchar(20) DEFAULT NULL,
  `endereco` varchar(255) NOT NULL,
  `caminho_imagem` varchar(255) NOT NULL,
  `data_solicitacao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 25/06/2026 às 07:45
-- Versão do servidor: 11.8.6-MariaDB-log
-- Versão do PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `u833984732_siscont`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `caixa`
--

CREATE TABLE `caixa` (
  `id` int(10) UNSIGNED NOT NULL,
  `saldo_inicial` decimal(12,2) NOT NULL DEFAULT 0.00,
  `aberto_em` datetime NOT NULL DEFAULT current_timestamp(),
  `aberto_por` int(10) UNSIGNED NOT NULL,
  `fechado_em` datetime DEFAULT NULL,
  `fechado_por` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('aberto','fechado') NOT NULL DEFAULT 'aberto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `caixa`
--

INSERT INTO `caixa` (`id`, `saldo_inicial`, `aberto_em`, `aberto_por`, `fechado_em`, `fechado_por`, `status`) VALUES
(1, -205022.14, '2026-06-24 18:02:22', 2, NULL, NULL, 'aberto');

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `tipo` enum('credito','debito') NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `tipo`, `descricao`, `ativo`, `criado_em`) VALUES
(1, 'Saldo Inicial', 'credito', NULL, 1, '2026-06-24 18:02:22'),
(2, 'Aplicação Automática', 'credito', NULL, 1, '2026-06-24 18:11:20'),
(3, 'C6 Pay - Débito', 'credito', NULL, 1, '2026-06-24 18:11:45'),
(4, 'C6 Pay - Crédito', 'credito', NULL, 1, '2026-06-24 18:12:02'),
(5, 'C6 Pay - Crédito Parcelado', 'credito', NULL, 1, '2026-06-24 18:12:12'),
(6, 'Rede - Débito', 'credito', NULL, 1, '2026-06-24 18:12:30'),
(7, 'Rede - Crédito', 'credito', NULL, 1, '2026-06-24 18:12:36'),
(8, 'Rede - Crédito Parcelado', 'credito', NULL, 1, '2026-06-24 18:12:44'),
(9, 'Correio - Entrega Cliente', 'credito', NULL, 1, '2026-06-24 18:13:02'),
(10, 'Depósito - BB Fixa', 'credito', NULL, 1, '2026-06-24 18:13:13'),
(11, 'Depósito - CEF Fixa', 'credito', NULL, 1, '2026-06-24 18:13:23'),
(12, 'Depósito - Itaú Fixa', 'credito', NULL, 1, '2026-06-24 18:13:39'),
(13, 'Depósito - Santander Fixa', 'credito', NULL, 1, '2026-06-24 18:14:01'),
(14, 'Recebido Loja - Dep. BB Fixa', 'credito', NULL, 1, '2026-06-24 18:14:24'),
(15, 'Recebido Loja - Dep. C6 Bank Fixa', 'credito', NULL, 1, '2026-06-24 18:14:44'),
(16, 'Recebido Loja - Dep. Itaú Fixa', 'credito', NULL, 1, '2026-06-24 18:15:01'),
(17, 'Recebido Loja - Dep. Santander Fixa', 'credito', NULL, 1, '2026-06-24 18:15:14'),
(18, 'Recebido Loja - Dep. CEF Fixa', 'credito', NULL, 1, '2026-06-24 18:15:32'),
(19, 'Recebido Loja - Dep. Mercado Pago Fixa', 'credito', NULL, 1, '2026-06-24 18:15:45'),
(20, 'Recebido OS - Dep. BB Fixa', 'credito', NULL, 1, '2026-06-24 18:16:03'),
(21, 'Recebido OS - Dep. C6 Bank Fixa', 'credito', NULL, 1, '2026-06-24 18:16:17'),
(22, 'Recebido OS - Dep. Itaú Fixa', 'credito', NULL, 1, '2026-06-24 18:16:31'),
(23, 'Recebido OS - Dep. Santander Fixa', 'credito', NULL, 1, '2026-06-24 18:16:43'),
(24, 'Recebido OS - Dep. CEF Fixa', 'credito', NULL, 1, '2026-06-24 18:17:01'),
(25, 'Recebido OS - Dep. Mercado Pago Fixa', 'credito', NULL, 1, '2026-06-24 18:17:51'),
(26, 'Taxa Entrega', 'credito', NULL, 1, '2026-06-24 18:18:40'),
(27, 'Adiantamento / Banco', 'credito', NULL, 1, '2026-06-24 18:19:11'),
(28, 'Aluguel', 'credito', NULL, 1, '2026-06-24 18:19:18'),
(29, 'Café da manhã', 'credito', NULL, 1, '2026-06-24 18:19:26'),
(30, 'Comissão - Arte Final', 'credito', NULL, 1, '2026-06-24 18:19:34'),
(31, 'Comissão - Curso', 'credito', NULL, 1, '2026-06-24 18:19:41'),
(32, 'Compras - Equipamentos', 'credito', NULL, 1, '2026-06-24 18:19:59'),
(33, 'Compras - Tecidos', 'credito', NULL, 1, '2026-06-24 18:20:08'),
(34, 'Condução', 'credito', NULL, 1, '2026-06-24 18:20:20'),
(35, 'Contas - ENEL', 'credito', NULL, 1, '2026-06-24 18:20:27'),
(36, 'Contas - SABESP', 'credito', NULL, 1, '2026-06-24 18:20:36'),
(37, 'Contas - VIVO', 'credito', NULL, 1, '2026-06-24 18:20:44'),
(38, 'Empréstimos - PJ', 'credito', NULL, 1, '2026-06-24 18:21:01'),
(39, 'Empréstimos - PF', 'credito', NULL, 1, '2026-06-24 18:21:14'),
(40, 'Encargos - Saldo Devedor', 'credito', NULL, 1, '2026-06-24 18:21:21'),
(41, 'Férias - Bancos', 'credito', NULL, 1, '2026-06-24 18:22:00'),
(42, 'Salário - Bancos', 'credito', NULL, 1, '2026-06-24 18:22:12'),
(43, 'Rescisão - Bancos', 'credito', NULL, 1, '2026-06-24 18:22:57'),
(44, 'Fornecedores', 'credito', NULL, 1, '2026-06-24 18:23:07'),
(45, 'Impostos', 'credito', NULL, 1, '2026-06-24 18:23:15'),
(46, 'Juros', 'credito', NULL, 1, '2026-06-24 18:23:22'),
(47, 'Juros - Empréstimos PF', 'credito', NULL, 1, '2026-06-24 18:23:53'),
(48, 'Juros - Empréstimos Bancários', 'credito', NULL, 1, '2026-06-24 18:24:05'),
(49, 'Manutenção de Equipamentos', 'credito', NULL, 1, '2026-06-24 18:24:20'),
(50, 'Manutenção de Veículos', 'credito', NULL, 1, '2026-06-24 18:24:27'),
(51, 'Perdas', 'credito', NULL, 1, '2026-06-24 18:24:33'),
(52, 'Reembolso', 'credito', NULL, 1, '2026-06-24 18:24:48'),
(53, 'Refeição', 'credito', NULL, 1, '2026-06-24 18:24:54'),
(54, 'Retirada - Rita / Marcos', 'credito', NULL, 1, '2026-06-24 18:25:05'),
(55, 'Seguros - Veículos', 'credito', NULL, 1, '2026-06-24 18:25:33'),
(56, 'Seguros - Imóvel', 'credito', NULL, 1, '2026-06-24 18:25:41'),
(57, 'seguros - Outros', 'credito', NULL, 1, '2026-06-24 18:25:48'),
(58, 'Serviços - Softmatic', 'credito', NULL, 1, '2026-06-24 18:26:02'),
(59, 'Serviços - DIMEP', 'credito', NULL, 1, '2026-06-24 18:26:17'),
(60, 'Serviços - Limpeza', 'credito', NULL, 1, '2026-06-24 18:26:26'),
(61, 'Serviços - Silvestre & Olimpio', 'credito', NULL, 1, '2026-06-24 18:26:50'),
(62, 'Serviços - Verissure', 'credito', NULL, 1, '2026-06-24 18:26:59'),
(63, 'Tarifa Bancária', 'credito', NULL, 1, '2026-06-24 18:27:14'),
(64, 'UBER / 99', 'credito', NULL, 1, '2026-06-24 18:27:34');

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresa`
--

CREATE TABLE `empresa` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(150) NOT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `cnpj` varchar(20) DEFAULT NULL,
  `logo_url` varchar(255) DEFAULT NULL,
  `atualizado` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `empresa`
--

INSERT INTO `empresa` (`id`, `nome`, `whatsapp`, `telefone`, `email`, `endereco`, `cidade`, `cnpj`, `logo_url`, `atualizado`) VALUES
(1, 'FixaLogo', '', '', '', '', '', '', 'https://metallfelix.com.br/siscont/assets/img/fixalogo.png', '2026-06-23 19:50:15');

-- --------------------------------------------------------

--
-- Estrutura para tabela `fechamentos`
--

CREATE TABLE `fechamentos` (
  `id` int(10) UNSIGNED NOT NULL,
  `caixa_id` int(10) UNSIGNED NOT NULL,
  `periodo` varchar(7) NOT NULL COMMENT 'YYYY-MM',
  `saldo_inicial` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_credito` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_debito` decimal(12,2) NOT NULL DEFAULT 0.00,
  `saldo_final` decimal(12,2) NOT NULL DEFAULT 0.00,
  `resumo_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`resumo_json`)),
  `fechado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `fechado_por` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `movimentacoes`
--

CREATE TABLE `movimentacoes` (
  `id` int(10) UNSIGNED NOT NULL,
  `tipo` enum('credito','debito') NOT NULL,
  `descricao` varchar(255) NOT NULL,
  `valor` decimal(12,2) NOT NULL,
  `categoria_id` int(10) UNSIGNED NOT NULL,
  `data_mov` date NOT NULL,
  `observacao` text DEFAULT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `movimentacoes`
--

INSERT INTO `movimentacoes` (`id`, `tipo`, `descricao`, `valor`, `categoria_id`, `data_mov`, `observacao`, `usuario_id`, `criado_em`) VALUES
(1, 'debito', 'Saldo Inicial de Abertura', 205022.14, 1, '2026-02-28', NULL, 2, '2026-06-24 18:02:22'),
(2, 'credito', 'Diversos', 1381.90, 19, '2026-03-02', NULL, 2, '2026-06-24 19:02:51'),
(3, 'credito', 'Diversos', 1792.65, 19, '2026-03-03', NULL, 2, '2026-06-24 19:05:44'),
(4, 'credito', 'Diversos', 2356.40, 19, '2026-03-04', NULL, 2, '2026-06-24 19:14:15'),
(5, 'credito', 'Diversos', 2566.90, 19, '2026-03-05', NULL, 2, '2026-06-24 19:18:58');

-- --------------------------------------------------------

--
-- Estrutura para tabela `relatorios_historico`
--

CREATE TABLE `relatorios_historico` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(10) UNSIGNED NOT NULL,
  `tipo` varchar(60) NOT NULL COMMENT 'extrato|saldo|categoria|comparativo',
  `filtros` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'parâmetros usados na consulta' CHECK (json_valid(`filtros`)),
  `total_linhas` int(10) UNSIGNED DEFAULT 0,
  `gerado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `relatorios_historico`
--

INSERT INTO `relatorios_historico` (`id`, `usuario_id`, `tipo`, `filtros`, `total_linhas`, `gerado_em`) VALUES
(1, 2, 'extrato', '{\"tipo\":\"extrato\",\"data_ini\":\"2026-03-01\",\"data_fim\":\"2026-03-31\",\"cat_id\":0}', 4, '2026-06-24 19:21:41'),
(2, 2, 'extrato_pdf', '{\"tipo\":\"extrato\",\"data_ini\":\"2026-03-01\",\"data_fim\":\"2026-03-31\",\"cat_id\":0}', 4, '2026-06-24 19:22:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `ativo`, `criado_em`) VALUES
(1, 'Administrador', 'tono_black@live.com', '$2b$12$DxnODcCpxe6IhcrwHFW36.86S6ad4lDwwRtsS8iJgHRlCmG73968S', 'admin', 1, '2026-06-23 12:38:39'),
(2, 'Rita', 'rita@fixalogo.com', '$2y$10$iA73iaW/md/p9uRyYEtv1eGsC93OdHYAEeVWCzYX2t7G7zoKPfdQ2', 'admin', 1, '2026-06-23 17:41:16');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `caixa`
--
ALTER TABLE `caixa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_caixa_aberto` (`aberto_por`);

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `fechamentos`
--
ALTER TABLE `fechamentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fech_caixa` (`caixa_id`),
  ADD KEY `fk_fech_user` (`fechado_por`);

--
-- Índices de tabela `movimentacoes`
--
ALTER TABLE `movimentacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tipo` (`tipo`),
  ADD KEY `idx_data_mov` (`data_mov`),
  ADD KEY `idx_categoria_id` (`categoria_id`),
  ADD KEY `idx_usuario_id` (`usuario_id`),
  ADD KEY `idx_criado_em` (`criado_em`);

--
-- Índices de tabela `relatorios_historico`
--
ALTER TABLE `relatorios_historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario_id` (`usuario_id`),
  ADD KEY `idx_gerado_em` (`gerado_em`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `caixa`
--
ALTER TABLE `caixa`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT de tabela `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `fechamentos`
--
ALTER TABLE `fechamentos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `movimentacoes`
--
ALTER TABLE `movimentacoes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `relatorios_historico`
--
ALTER TABLE `relatorios_historico`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `caixa`
--
ALTER TABLE `caixa`
  ADD CONSTRAINT `fk_caixa_aberto` FOREIGN KEY (`aberto_por`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `fechamentos`
--
ALTER TABLE `fechamentos`
  ADD CONSTRAINT `fk_fech_caixa` FOREIGN KEY (`caixa_id`) REFERENCES `caixa` (`id`),
  ADD CONSTRAINT `fk_fech_user` FOREIGN KEY (`fechado_por`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `movimentacoes`
--
ALTER TABLE `movimentacoes`
  ADD CONSTRAINT `fk_mov_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_mov_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);

--
-- Restrições para tabelas `relatorios_historico`
--
ALTER TABLE `relatorios_historico`
  ADD CONSTRAINT `fk_rel_usr` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

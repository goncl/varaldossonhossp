-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Tempo de geração: 01/11/2025 às 10:58
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `varaldossonhos`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `carrinhos`
--

CREATE TABLE `carrinhos` (
  `Id` int(11) NOT NULL,
  `DataCriacao` datetime DEFAULT current_timestamp(),
  `Estatus` enum('Aberto','Finalizado','Cancelado') DEFAULT 'Aberto',
  `DoadorId` int(11) DEFAULT NULL,
  `CartinhaId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `carrinhos`
--

INSERT INTO `carrinhos` (`Id`, `DataCriacao`, `Estatus`, `DoadorId`, `CartinhaId`) VALUES
(13, '2025-10-30 16:15:48', 'Finalizado', 1, 9);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cartinhas`
--

CREATE TABLE `cartinhas` (
  `Id` int(11) NOT NULL,
  `NomeCrianca` varchar(100) NOT NULL,
  `Idade` int(11) DEFAULT NULL,
  `Sonho` varchar(255) NOT NULL,
  `Estatus` enum('Disponível','Adotada','Entregue') DEFAULT 'Disponível',
  `Imagem` varchar(255) DEFAULT NULL,
  `PontoColetaId` int(11) DEFAULT NULL,
  `DataCriacao` date NOT NULL DEFAULT current_timestamp(),
  `ValorEstimado` decimal(10,2) DEFAULT NULL,
  `DoadorId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cartinhas`
--

INSERT INTO `cartinhas` (`Id`, `NomeCrianca`, `Idade`, `Sonho`, `Estatus`, `Imagem`, `PontoColetaId`, `DataCriacao`, `ValorEstimado`, `DoadorId`) VALUES
(1, 'Giovane Gomes', 9, 'Uma boneca', 'Disponível', 'img/cri2.jpg', 1, '2025-10-28', NULL, NULL),
(3, 'Carlo Antunes', 4, 'UM CARRINHO', 'Disponível', 'img/cri3.jpg', 1, '2025-10-28', 40.50, NULL),
(9, 'Carlos Antonio', 8, 'Uma Bola de basquete.', 'Entregue', 'img/cri4.jpg', 1, '2025-10-29', 65.40, 1),
(51, 'Ana teste', 5, 'Um carrinho de bombeiro', 'Disponível', 'img/cri4.jpg', 1, '2025-10-30', 35.00, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `doadores`
--

CREATE TABLE `doadores` (
  `Id` int(11) NOT NULL,
  `Endereco` varchar(255) DEFAULT NULL,
  `Telefone` varchar(20) DEFAULT NULL,
  `UsuarioId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `doadores`
--

INSERT INTO `doadores` (`Id`, `Endereco`, `Telefone`, `UsuarioId`) VALUES
(1, 'rua teste, 50, bairro teste, teste-teste', '11 98765-4321', 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `newsletter`
--

CREATE TABLE `newsletter` (
  `Id` int(11) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `UsuarioId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pontoscoleta`
--

CREATE TABLE `pontoscoleta` (
  `Id` int(11) NOT NULL,
  `Nome` varchar(200) NOT NULL,
  `Endereco` varchar(255) NOT NULL,
  `Telefone` varchar(200) DEFAULT NULL,
  `Horario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pontoscoleta`
--

INSERT INTO `pontoscoleta` (`Id`, `Nome`, `Endereco`, `Telefone`, `Horario`) VALUES
(1, 'Céu Parque Bristol', 'R. Clara Petrela, 113 - Jardim Sao Roberto, São Paulo - SP 03978-500', '11 95351-2114', 'Seg a Sex, 9h-18h'),
(3, 'Novo Teste', 'Rua teste n456 JD. Teste São Paulo/SP ', '11 98765-4321  ', 'Seg a Sex, 9h-18h');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `Id` int(11) NOT NULL,
  `Nome` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Senha` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `Tipo` enum('Admin','Doador','Usuario','Voluntario') DEFAULT 'Usuario',
  `DataCadastro` date DEFAULT current_timestamp(),
  `Notificacao` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`Id`, `Nome`, `Email`, `Senha`, `Tipo`, `DataCadastro`, `Notificacao`) VALUES
(3, 'Celso', 'celsog076@gmail.com', '$2y$10$pgCkgfOEMaXNXTZEUrV3KevF5zSVrvWose.Kv04/.OjtEDI5PbHgK', 'Doador', '2025-10-26', 0),
(6, 'teste', 'teste@gmail.com', '$2y$10$zzlWpxYNTrjzyYH7ldT/Yu0kqv1FeK2lKVYKuCzHLMk.NReO6g7fq', 'Usuario', '2025-10-27', 1),
(7, 'teste edição', 'teste2@gmail.com', '$2y$10$lM3wewdPNF3FVPy2eB81E.rNjae/TqkiTUfPQcf4jkahWZwgEahJW', 'Voluntario', '2025-10-28', 0),
(8, 'teste3', 'teste3@gmail.com', '$2y$10$4QkpQDRFRWzLMHlUEWWFW.Wt3nq9Bs1LiOQQkSt3v1xXcvaGkhEay', 'Admin', '2025-10-28', 1),
(9, 'celso', 'goncl7@gmail.com', '$2y$10$/oD8SAZts9LzHesZ.EfOH.51W8.LUqk8ERyPG.POqJxEksaFsT.Wq', 'Admin', '2025-10-30', 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `carrinhos`
--
ALTER TABLE `carrinhos`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `DoadorId` (`DoadorId`),
  ADD KEY `CartinhaId` (`CartinhaId`) USING BTREE;

--
-- Índices de tabela `cartinhas`
--
ALTER TABLE `cartinhas`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `PontoColetaId` (`PontoColetaId`),
  ADD KEY `fk_cartinha_doador` (`DoadorId`);

--
-- Índices de tabela `doadores`
--
ALTER TABLE `doadores`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `UsuarioId` (`UsuarioId`);

--
-- Índices de tabela `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `UsuarioId` (`UsuarioId`);

--
-- Índices de tabela `pontoscoleta`
--
ALTER TABLE `pontoscoleta`
  ADD PRIMARY KEY (`Id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `carrinhos`
--
ALTER TABLE `carrinhos`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `cartinhas`
--
ALTER TABLE `cartinhas`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT de tabela `doadores`
--
ALTER TABLE `doadores`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pontoscoleta`
--
ALTER TABLE `pontoscoleta`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `carrinhos`
--
ALTER TABLE `carrinhos`
  ADD CONSTRAINT `carrinhos_ibfk_1` FOREIGN KEY (`DoadorId`) REFERENCES `doadores` (`Id`),
  ADD CONSTRAINT `fk_carrinhos_cartinha` FOREIGN KEY (`CartinhaId`) REFERENCES `cartinhas` (`Id`);

--
-- Restrições para tabelas `cartinhas`
--
ALTER TABLE `cartinhas`
  ADD CONSTRAINT `cartinhas_ibfk_2` FOREIGN KEY (`PontoColetaId`) REFERENCES `pontoscoleta` (`Id`),
  ADD CONSTRAINT `fk_cartinha_doador` FOREIGN KEY (`DoadorId`) REFERENCES `doadores` (`Id`);

--
-- Restrições para tabelas `doadores`
--
ALTER TABLE `doadores`
  ADD CONSTRAINT `doadores_ibfk_1` FOREIGN KEY (`UsuarioId`) REFERENCES `usuarios` (`Id`);

--
-- Restrições para tabelas `newsletter`
--
ALTER TABLE `newsletter`
  ADD CONSTRAINT `newsletter_ibfk_1` FOREIGN KEY (`UsuarioId`) REFERENCES `usuarios` (`Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

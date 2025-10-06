-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Värd: 127.0.0.1
-- Tid vid skapande: 06 okt 2025 kl 20:10
-- Serverversion: 10.4.32-MariaDB
-- PHP-version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Databas: `bankidofcannesmignoniis`
--

-- --------------------------------------------------------

--
-- Tabellstruktur `conquistas`
--

CREATE TABLE `conquistas` (
  `id_conq` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `info` text NOT NULL,
  `link` varchar(200) NOT NULL,
  `vale` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `conquistas`
--

INSERT INTO `conquistas` (`id_conq`, `nome`, `info`, `link`, `vale`) VALUES
(1, 'Usuário beta', 'Por ser um usuário beta do sistema do BCM', 'rati_beta', 100),
(2, 'Visita assídua', 'Por participar de eventos 5 vezes', 'assiduo_1', 100),
(3, 'Visita assídua - Nível 2', 'Por participar de eventos 10 vezes', 'assiduo_2', 150),
(4, 'Visita assídua - Nível 3', 'Por participar de eventos 15 vezes', 'assiduo_3', 200);

-- --------------------------------------------------------

--
-- Tabellstruktur `mensagens`
--

CREATE TABLE `mensagens` (
  `id_mensagem` int(11) NOT NULL,
  `remetente` varchar(200) NOT NULL,
  `destinatario` varchar(200) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `data` varchar(200) NOT NULL,
  `mensagem` text NOT NULL,
  `lido` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `mensagens`
--

INSERT INTO `mensagens` (`id_mensagem`, `remetente`, `destinatario`, `titulo`, `data`, `mensagem`, `lido`) VALUES
(4, 'administracao@bcm.ck', 'test_user@bcm.ck', 'Test Mail', '06/10/2025', 'This is a test mail<br>\r\n<br>\r\nAdministração Banki dof Cannes Mignoniis\r\n', 0);

-- --------------------------------------------------------

--
-- Tabellstruktur `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `preco` int(20) NOT NULL,
  `produto` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `produtos`
--

INSERT INTO `produtos` (`id`, `codigo`, `preco`, `produto`) VALUES
(1, 'pip001', 50, 'Pipoca pequena'),
(2, 'cho002', 150, 'Chocolate');

-- --------------------------------------------------------

--
-- Tabellstruktur `registros`
--

CREATE TABLE `registros` (
  `id` int(11) NOT NULL,
  `ncartao` varchar(200) NOT NULL,
  `mensagem` text NOT NULL,
  `produto` varchar(200) NOT NULL,
  `custo` int(20) NOT NULL,
  `saldo` int(20) NOT NULL,
  `saldoantes` int(20) NOT NULL,
  `data` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `registros`
--

INSERT INTO `registros` (`id`, `ncartao`, `mensagem`, `produto`, `custo`, `saldo`, `saldoantes`, `data`) VALUES
(1, '8684743776348197', 'A administra&ccedil;&atilde;o lhe creditou F$  500 - &quot;Quis adicionar&quot;', '', 500, 100, 600, '06/10/2025 14:57:10'),
(2, '8684743776348197', 'A administra&ccedil;&atilde;o lhe creditou F$  500 - &quot;Quis adicionar&quot;', '', 500, 600, 1100, '06/10/2025 14:57:33'),
(3, '8684743776348197', 'A administra&ccedil;&atilde;o lhe creditou F$  500 - &quot;Quis adicionar&quot;', '', 500, 1100, 1600, '06/10/2025 14:58:14'),
(4, '8684743776348197', 'A administra&ccedil;&atilde;o lhe descontou F$100 - &quot;Foi demais&quot;', '', 100, 1600, 1500, '06/10/2025 15:12:26'),
(5, '8684743776348197', 'A administra&ccedil;&atilde;o lhe descontou F$100 - &quot;Foi demais&quot;', '', 100, 1500, 1400, '06/10/2025 15:12:36'),
(6, '8684743776348197', 'Nova conquista - Usuário beta', '', 100, 1600, 1500, '06/10/2025 15:36:24'),
(7, '8684743776348197', 'Nova conquista - Visita assídua', '', 100, 1600, 1500, '06/10/2025 15:45:27'),
(8, '8684743776348197', 'Nova conquista - Visita assídua - Nív', '', 150, 1750, 1600, '06/10/2025 15:46:29'),
(9, '8684743776348197', 'A administra&ccedil;&atilde;o lhe creditou F$  10 - &quot;Adicionei&quot;', '', 10, 1750, 1760, '06/10/2025 15:47:00'),
(10, '8684743776348197', 'Transfer&ecirc;ncia de F$ 760 para cart&atilde;o n&deg; 9264214464334812', '', 760, 1000, 1760, '06/10/2025 16:31:09'),
(11, '9264214464334812', 'Transefer&ecirc;ncia de F$ 760 recebida de cart&atilde; n&deg; 8684743776348197', '', 760, 860, 100, '06/10/2025 16:31:09'),
(12, '8684743776348197', '2 Pipoca pequena - Na Bomboni&egrave;re Kinohaus', 'Pipoca pequena', 50, 200, 300, '06/10/2025 20:06:31');

-- --------------------------------------------------------

--
-- Tabellstruktur `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `ncartao` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL,
  `enter` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `intermail` varchar(200) NOT NULL,
  `n1` int(11) NOT NULL,
  `n2` int(11) NOT NULL,
  `n3` int(11) NOT NULL,
  `n4` int(11) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `credito` int(20) NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `estado` varchar(20) NOT NULL,
  `pais` varchar(20) NOT NULL,
  `idade` varchar(20) NOT NULL,
  `adm` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `usuarios`
--

INSERT INTO `usuarios` (`id`, `ncartao`, `senha`, `enter`, `nome`, `intermail`, `n1`, `n2`, `n3`, `n4`, `tipo`, `credito`, `endereco`, `estado`, `pais`, `idade`, `adm`) VALUES
(3, '8684743776348197', '1498', 1, 'Test User', 'test_user@bcm.ck', 8684, 7437, 7634, 8197, 'Plus', 200, 'Nowehere Street, 25', ' ', 'Inglaterra', '06/10/2025', 1),
(4, '8231644787948478', '1841', 0, '', '', 8231, 6447, 8794, 8478, '0', 100, '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Tabellstruktur `vouchers`
--

CREATE TABLE `vouchers` (
  `id_voucher` int(11) NOT NULL,
  `nome` varchar(20) NOT NULL,
  `link` varchar(200) NOT NULL,
  `info` text NOT NULL,
  `valor` int(20) NOT NULL,
  `codigo` varchar(20) NOT NULL,
  `ncartao` varchar(200) NOT NULL,
  `data` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumpning av Data i tabell `vouchers`
--

INSERT INTO `vouchers` (`id_voucher`, `nome`, `link`, `info`, `valor`, `codigo`, `ncartao`, `data`) VALUES
(1, 'Usuário beta', 'rati_beta', 'Por ser um usuário beta do sistema do BCM', 100, 'cDZzA', '8684743776348197', '06/10/2025'),
(2, 'Visita assídua', 'assiduo_1', 'Por participar de eventos 5 vezes', 100, 'w51By', '8684743776348197', '06/10/2025'),
(3, 'Visita assídua - Nív', 'assiduo_2', 'Por participar de eventos 10 vezes', 150, '3W0ca', '8684743776348197', '06/10/2025');

--
-- Index för dumpade tabeller
--

--
-- Index för tabell `conquistas`
--
ALTER TABLE `conquistas`
  ADD PRIMARY KEY (`id_conq`);

--
-- Index för tabell `mensagens`
--
ALTER TABLE `mensagens`
  ADD PRIMARY KEY (`id_mensagem`);

--
-- Index för tabell `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Index för tabell `registros`
--
ALTER TABLE `registros`
  ADD PRIMARY KEY (`id`);

--
-- Index för tabell `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Index för tabell `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id_voucher`);

--
-- AUTO_INCREMENT för dumpade tabeller
--

--
-- AUTO_INCREMENT för tabell `conquistas`
--
ALTER TABLE `conquistas`
  MODIFY `id_conq` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT för tabell `mensagens`
--
ALTER TABLE `mensagens`
  MODIFY `id_mensagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT för tabell `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT för tabell `registros`
--
ALTER TABLE `registros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT för tabell `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT för tabell `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id_voucher` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

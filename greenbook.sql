-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 16-Maio-2021 às 20:42
-- Versão do servidor: 10.4.18-MariaDB
-- versão do PHP: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `greenbook`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `estado`
--

CREATE TABLE `estado` (
  `Id_Estado` int(11) NOT NULL,
  `Nome_Estado` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `estado`
--

INSERT INTO `estado` (`Id_Estado`, `Nome_Estado`) VALUES
(1, 'Ativado'),
(2, 'Desativado');

-- --------------------------------------------------------

--
-- Estrutura da tabela `mensagem`
--

CREATE TABLE `mensagem` (
  `id_msg` int(11) NOT NULL,
  `sender_userid` int(11) NOT NULL,
  `reciever_userid` int(11) NOT NULL,
  `msg` varchar(1500) NOT NULL,
  `momento` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura da tabela `plantas`
--

CREATE TABLE `plantas` (
  `Id_planta` int(11) NOT NULL,
  `Nome_pt` varchar(180) NOT NULL,
  `Nome_lt` varchar(180) NOT NULL,
  `Descricao` varchar(1000) NOT NULL,
  `Cor_predominante` varchar(110) NOT NULL,
  `Imagem` varchar(800) NOT NULL,
  `Tipo` int(11) NOT NULL,
  `Estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `plantas`
--

INSERT INTO `plantas` (`Id_planta`, `Nome_pt`, `Nome_lt`, `Descricao`, `Cor_predominante`, `Imagem`, `Tipo`, `Estado`) VALUES
(5, 'Pinheiro-Bravo', 'Pinus pinaster', 'Ainda por concluir', 'Castanho', 'Pinheiro-bravo (Pinus pinaster).JPG', 1, 1),
(7, 'Pinheiro-Silvestre', 'Pinus sylvestris', 'Árvore encontrada em zonas altas e frias', 'castanho alaranjado', 'pinus-sylvestris-pinheiro-silvestre.jpg', 1, 1),
(8, 'Carvalho-Alvarinho', 'Quercus robur', 'Mitologicamente, o carvalho-alvarinho teve uma grande importância nas culturas europeias. É uma espécie sagrada para muitos deuses, incluindo Zeus (Grécia), Júpiter (Roma) e Dagda (Celta). Os druidas conduziam as suas práticas nos bosques de carvalhos, os nórdicos dedicavam aquela árvore a Thor e muitas são as casas reais que têm, ainda hoje, algum tipo de associação às suas folhas e/ou frutos (escudos de armas, por exemplo).', 'Verde e Castanho', 'Oak.jpg', 1, 1),
(11, 'dasdas', 'dasdasd', 'asdasd', 'dasdsa', 'dasd', 2, 2);

-- --------------------------------------------------------

--
-- Estrutura da tabela `post`
--

CREATE TABLE `post` (
  `Id_Post` int(11) NOT NULL,
  `Id_Utilizador` int(11) NOT NULL,
  `Titulo` varchar(80) NOT NULL,
  `Descricao` varchar(1000) NOT NULL,
  `Imagem` varchar(500) NOT NULL,
  `Dia` datetime NOT NULL,
  `Estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `post`
--

INSERT INTO `post` (`Id_Post`, `Id_Utilizador`, `Titulo`, `Descricao`, `Imagem`, `Dia`, `Estado`) VALUES
(3, 1, 'Cenas muito más', 'asdasdasd', 'dadasd', '2021-03-22 00:00:00', 2),
(4, 1, 'sadfasdas', 'asdasdas', 'IMG_1570.JPG', '2021-03-22 00:00:00', 2),
(6, 6, 'toma lá morangos', 'dasdasdasd', '93713.png', '2021-03-22 00:00:00', 2),
(7, 6, 'Teste 2', 'dasdasdasd', '26098.png', '2021-03-22 00:00:00', 2),
(8, 7, 'Olá meninas', 'Gosto muito de vocês', 'asd.png', '2021-03-22 00:00:00', 2),
(9, 8, 'Sei lá', 'Cuidado meninas que eu estou a chegar', 'Alarme de emergência.png', '2021-03-22 00:00:00', 2),
(10, 9, 'Gosto muito de Vocês', 'Eu sou o melhor amigo do Homem', 'unknown.png', '2021-03-23 00:00:00', 2),
(11, 9, 'Suculentas', 'Nesta pandemia decidi dedicar o meu tempo às plantas, que sempre estiveram ao meu redor desde que nasci. Decidi comprar suculentas porque não precisam de muita atenção permitindo assim uma fácil habituação do tratamento de plantas.', 'suculentas.jpg', '2021-03-23 00:00:00', 2),
(12, 1, 'Mais um Teste', 'E mais um teste de um teste', 'suculentas.jpg', '2021-03-23 09:58:48', 1),
(13, 1, 'Hoje é o dia da apresentação', 'Hoje dia 23/03/2021 será o primeiro dia da Rede Social', 'planta123.jpg', '2021-03-23 15:28:45', 1),
(14, 9, 'Sou Lindo', 'Eu Tolopão sou mega lindo e vou participar na beta desta rede social', 'planta.jpg', '2021-03-23 15:40:18', 1),
(15, 7, 'Eu também participei no Beta!!', 'Eu sou o Cantante e apoio esta rede social por ser uma mais valia para o dia a dia de cada pessoa', 'Pinheiro-bravo (Pinus pinaster).JPG', '2021-03-23 15:52:41', 1),
(17, 1, 'Teste123', 'Por favor dá ', 'oak-tree.jpg', '2021-03-23 16:24:24', 1),
(18, 11, 'Paisagem', 'Um dia no paraíso...', 'paisagem-natural.jpg', '2021-03-24 21:20:30', 1),
(19, 12, 'Teste no estágio', 'isto é o teste do tiago', 'fog-3622519_1920.jpg', '2021-04-13 14:22:49', 1),
(20, 13, 'Sou rico', 'Ufaaaaa', 'Pingo-de-ouro-3.jpg', '2021-04-16 10:42:20', 1),
(21, 15, 'Jovens Mirtilos', 'Frutos cheios de propriedades boas para a nossa saúde e ainda tem uma beleza que distingue a planta de outros arbustos.', '20210423_085801.jpg', '2021-04-23 17:23:17', 1),
(22, 16, 'Cena do Bem', 'Eu sou o Luis e gosto de folhas.', 'fd403af5b1de0af686aa00ef6f4cb9cf.jpg', '2021-05-04 18:18:28', 1);

-- --------------------------------------------------------

--
-- Estrutura da tabela `seguidores`
--

CREATE TABLE `seguidores` (
  `Id` int(11) NOT NULL,
  `Id_Utilizador` int(11) NOT NULL,
  `Id_Utilizador2` int(11) NOT NULL,
  `Dia` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `seguidores`
--

INSERT INTO `seguidores` (`Id`, `Id_Utilizador`, `Id_Utilizador2`, `Dia`) VALUES
(3, 13, 1, '2021-04-30'),
(7, 13, 10, '2021-04-30'),
(18, 1, 11, '2021-05-03'),
(22, 1, 12, '2021-05-04'),
(23, 1, 13, '2021-05-04'),
(24, 1, 15, '2021-05-04'),
(26, 1, 9, '2021-05-04'),
(27, 1, 8, '2021-05-04'),
(30, 16, 15, '2021-05-04'),
(31, 16, 13, '2021-05-04');

-- --------------------------------------------------------

--
-- Estrutura da tabela `tipo_planta`
--

CREATE TABLE `tipo_planta` (
  `Id_tipo_planta` int(11) NOT NULL,
  `tipo_planta` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `tipo_planta`
--

INSERT INTO `tipo_planta` (`Id_tipo_planta`, `tipo_planta`) VALUES
(1, 'Árvore'),
(2, 'Arbusto'),
(3, 'Não Definido');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizador`
--

CREATE TABLE `utilizador` (
  `Id_Utilizador` int(11) NOT NULL,
  `Nome` varchar(200) NOT NULL,
  `User` varchar(80) NOT NULL,
  `Senha` varchar(80) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Idade` int(11) NOT NULL,
  `Imagem` varchar(300) NOT NULL,
  `Pais` varchar(80) NOT NULL,
  `Criacao` date NOT NULL,
  `Estado` int(11) NOT NULL,
  `Status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela `utilizador`
--

INSERT INTO `utilizador` (`Id_Utilizador`, `Nome`, `User`, `Senha`, `Email`, `Idade`, `Imagem`, `Pais`, `Criacao`, `Estado`, `Status`) VALUES
(1, 'Gonçalo', 'hipico', '72b302bf297a228a75730123efef7c41', 'hipico2003@gmail.com', 22, 'icon1v1.png', 'Portugal', '2021-01-12', 1, 0),
(6, 'Carla', 'Carla', '202cb962ac59075b964b07152d234b70', 'carla.f@sapo.pt', 21, 'user.png', 'Portugal', '2021-03-22', 1, 0),
(7, 'Tomás', 'Cantante', '202cb962ac59075b964b07152d234b70', 'Catan123.2@gmail.com', 21, 'user.png', 'Portugal', '2021-03-22', 1, 0),
(8, 'Bernardo', 'Berna', '202cb962ac59075b964b07152d234b70', 'Berna123@gmail.com', 21, 'user.png', 'Portugal', '2021-03-22', 1, 0),
(9, 'Tomás', 'tolopi', '202cb962ac59075b964b07152d234b70', 'tomas2003@gmail.com', 21, 'laptop-user-1-1179329.png', 'Portugal', '2021-03-23', 1, 0),
(10, 'Margarida', 'margaridaro', '202cb962ac59075b964b07152d234b70', 'margaridacruz@dasd.pt', 31, 'couple-2308244_640.jpg', 'Portugal', '2021-03-23', 1, 0),
(11, 'Carla Freitas', 'hibisco', '7a62cc76ce052c8b51957c0d8b0d4f57', 'carlapfreitas@sapo.pt', 46, 'planta.jpg', 'Portugal', '2021-03-24', 1, 0),
(12, 'Tiago', 'tiagobike', '202cb962ac59075b964b07152d234b70', 'tiago@gmail.com', 21, 'laptop-user-1-1179329.png', 'Portugal', '2021-04-13', 1, 0),
(13, 'Leandro Silva', 'leopitosi', 'c3cf7c0f4e15a5e7c6d3fc78769c5d6b', 'leandroosilvaa333@gmail.com', 17, 'gettyimages-1151189114-1.jpg', 'Portugal', '2021-04-16', 1, 0),
(14, 'Tiago Torreira', 'tiagoteste', '698dc19d489c4e4db73e28a713eab07b', 'tiago2003@gmail.com', 21, 'user.png', 'Portugal', '2021-04-23', 1, 0),
(15, 'GreenBook', 'GreenBook', '1fa4a2211b4e290f2a066de6b84187ec', 'GreenBook@gmail.com', 18, 'icon1v1.png', 'Portugal', '2021-04-23', 1, 0),
(16, 'Luis Marques', 'luis', '502ff82f7f1f8218dd41201fe4353687', 'Luis@gmail.com', 18, '5d62d7386b5d66f7990a9547cfa82637.png', 'Portugal', '2021-05-04', 1, 0);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`Id_Estado`);

--
-- Índices para tabela `mensagem`
--
ALTER TABLE `mensagem`
  ADD PRIMARY KEY (`id_msg`);

--
-- Índices para tabela `plantas`
--
ALTER TABLE `plantas`
  ADD PRIMARY KEY (`Id_planta`),
  ADD KEY `Tipo` (`Tipo`),
  ADD KEY `Estado` (`Estado`);

--
-- Índices para tabela `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`Id_Post`),
  ADD KEY `Estado` (`Estado`);

--
-- Índices para tabela `seguidores`
--
ALTER TABLE `seguidores`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `Id_Utilizador` (`Id_Utilizador`),
  ADD KEY `Id_Utilizador2` (`Id_Utilizador2`);

--
-- Índices para tabela `tipo_planta`
--
ALTER TABLE `tipo_planta`
  ADD PRIMARY KEY (`Id_tipo_planta`);

--
-- Índices para tabela `utilizador`
--
ALTER TABLE `utilizador`
  ADD PRIMARY KEY (`Id_Utilizador`),
  ADD KEY `Estado` (`Estado`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `estado`
--
ALTER TABLE `estado`
  MODIFY `Id_Estado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `mensagem`
--
ALTER TABLE `mensagem`
  MODIFY `id_msg` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `plantas`
--
ALTER TABLE `plantas`
  MODIFY `Id_planta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `post`
--
ALTER TABLE `post`
  MODIFY `Id_Post` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de tabela `seguidores`
--
ALTER TABLE `seguidores`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de tabela `tipo_planta`
--
ALTER TABLE `tipo_planta`
  MODIFY `Id_tipo_planta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `utilizador`
--
ALTER TABLE `utilizador`
  MODIFY `Id_Utilizador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `plantas`
--
ALTER TABLE `plantas`
  ADD CONSTRAINT `plantas_ibfk_1` FOREIGN KEY (`Tipo`) REFERENCES `tipo_planta` (`Id_tipo_planta`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `plantas_ibfk_2` FOREIGN KEY (`Estado`) REFERENCES `estado` (`Id_Estado`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `post`
--
ALTER TABLE `post`
  ADD CONSTRAINT `post_ibfk_1` FOREIGN KEY (`Estado`) REFERENCES `estado` (`Id_Estado`) ON DELETE CASCADE ON UPDATE NO ACTION;

--
-- Limitadores para a tabela `seguidores`
--
ALTER TABLE `seguidores`
  ADD CONSTRAINT `seguidores_ibfk_1` FOREIGN KEY (`Id_Utilizador`) REFERENCES `utilizador` (`Id_Utilizador`) ON DELETE NO ACTION ON UPDATE CASCADE,
  ADD CONSTRAINT `seguidores_ibfk_2` FOREIGN KEY (`Id_Utilizador2`) REFERENCES `utilizador` (`Id_Utilizador`) ON DELETE NO ACTION ON UPDATE CASCADE;

--
-- Limitadores para a tabela `utilizador`
--
ALTER TABLE `utilizador`
  ADD CONSTRAINT `utilizador_ibfk_1` FOREIGN KEY (`Estado`) REFERENCES `estado` (`Id_Estado`) ON DELETE CASCADE ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

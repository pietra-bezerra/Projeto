CREATE DATABASE IF NOT EXISTS saep_db;
 USE saep_db;

-- Criando a tabela produto
 CREATE TABLE IF NOT EXISTS produto(
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    tipo_produto VARCHAR(50) NOT NULL,
    tensão VARCHAR(100) NOT NULL,
    dimensões VARCHAR(100) NOT NULL,
    resolução VARCHAR(100) NOT NULL,
    conectividade VARCHAR(100) NOT NULL,
    quantidade_minima INT
 );

-- Criando a tabela movimentacao
 CREATE TABLE IF NOT EXISTS movimentacao(
    id_movimentacao INT AUTO_INCREMENT PRIMARY KEY,
    Funcionario_idFuncionario INT PRIMARY KEY NOT NULL,
    Produto_id_produto INT PRIMARY KEY NOT NULL, 
    data_movi DATE NOT NULL,
    tipo_movi VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (Funcionario_idFuncionario) REFERENCES Funcionario(idFuncionario),
    FOREIGN KEY (Produto_id_produto) REFERENCES Produto(id_produto)
 );

-- Criando a tabela funcionario
 CREATE TABLE IF NOT EXISTS funcionario(
    id_Funcionario INT AUTO_INCREMENT PRIMARY KEY,
    nome_funci VARCHAR(100) NOT NULL,
    cargo VARCHAR(100) NOT NULL,
    data_nasci DATE NOT NULL,
    cpf VARCHAR (100) NOT NULL,
    nome_usuario VARCHAR(100) NOT NULL,
    senha_usuario VARCHAR(100) NOT NULL 
 );


-- Inserindo dados na tabela funcionario
 INSERT INTO funcionario(
   nome_funci,
   cargo,
   data_nasci,
   cpf,
   nome_usuario,
   senha_usuario
 )VALUES(
   "Pietra Bezerra",
   "Estagiária",
   "2008-10-28",
   "123.456.789-10",
   "Pietra12",
   "1234"
 );
 INSERT INTO funcionario(
   nome_funci,
   cargo,
   data_nasci,
   cpf,
   nome_usuario,
   senha_usuario
 )VALUES(
   "Beatriz rios",
   "Vendedora",
   "2004-12-31",
   "234.567.890-11",
   "Bia10",
   "12345"
 );

 INSERT INTO funcionario(
   nome_funci,
   cargo,
   data_nasci,
   cpf,
   nome_usuario,
   senha_usuario
 )VALUES(
   "Vitor Hugo",
   "Adiministrador",
   "2008-08-24",
   "345.678.901-12",
   "Vitor12",
   "123456"
 );


-- Inserindo dados na tabela produto
  INSERT INTO Produto(
   tipo_produto,
   produto,
   tensão,
   dimensões,
   resolução_tela,
   conectividade,
   quantidade_minima
 )VALUES(
   "Smartphone",
   "Iphoone 15",
   "120V",
   "15cm",
   "1920x1080",
   "5G",
   "15"
 );

  INSERT INTO Produto(
   tipo_produto,
   produto,
   tensão,
   dimensões,
   resolução_tela,
   conectividade,
   quantidade_minima
 )VALUES(
   "notebooks",
   "Dell",
   "220V",
   "30cm",
   "1920x1080",
   "4G",
   "10"
 );

  INSERT INTO Produto(
   tipo_produto,
   produto,
   tensão,
   dimensões,
   resolução_tela,
   conectividade,
   quantidade_minima
 )VALUES(
   "smart TVs",
   "Samsung",
   "220V",
   "50cm",
   "3840x2160",
   "Wi-Fi",
   "17"
 );

-- Inserindo dados na tabela movimentacao
 INSERT INTO Movimentacao(
   Funcionario_idFuncionario,
   Produto_id_produto,
   data_movi,
   tipo_movi
 )VALUES(
   "1",
   "1",
   "2022-01-01",
   "Cadastro"
 );

 INSERT INTO Movimentacao(
   Funcionario_idFuncionario,
   Produto_id_produto,
   data_movi,
   tipo_movi
 )VALUES(
   "2",
   "2",
   "2026-04-27",
   "Excluisão"
 );

 INSERT INTO Movimentacao(
   Funcionario_idFuncionario,
   Produto_id_produto,
   data_movi,
   tipo_movi
 )VALUES(
   "3",
   "3",
   "2026-04-26",
   "Excluisão"
 );



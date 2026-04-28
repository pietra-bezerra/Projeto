<?php
// conectando com o banco  de dados 
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "saep_db";

$conn = new mysqli($host, $usuario, $senha, $banco);

if($conn->connect_error){
    die("Erro de conexão: " . $conn->connect_error);
}

?>
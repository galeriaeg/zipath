<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$banco = "galeriae_zipathpay";

$conexao = new mysqli($host, $user, $pass, $banco);
if (!$conexao->set_charset("utf8mb4")) {
	printf("Erro ao definir charset utf8mb4: %s\n", $conexao->error);
}

if ($conexao->connect_errno) {
	echo "nao conectado";
	echo "Erro ao conectar:(" . $conexao->connect_errno . ")" . $conexao->connect_error;
} else {
	//echo "conectado!";
}

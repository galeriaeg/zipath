<?php

echo "Carregando...";

$mydir = $_POST['meudir'];
$urlBigGet = $_POST['urlbig'];

include_once "conecta.php";

//CONSULTA
$sql = "SELECT qtde_acessos FROM tz_url_criada WHERE diretorio_nome ='$mydir'";
$cons = $conexao->query($sql) or die($conexao->error);
while ($row = $cons->fetch_array()) {
	$qtde_acessos	=	$row['qtde_acessos'];
}


//INCREMENTA CONTAGEM
$qtde_acessos = $qtde_acessos + 1;


//ATUALIZA REGISTRO
$sql = "UPDATE tz_url_criada SET qtde_acessos=$qtde_acessos WHERE diretorio_nome ='$mydir'";
$update = mysqli_query($conexao, $sql);



if ($update > 0) {
	echo "
		<script type='text/javascript'>
		window.location.href = '$urlBigGet';
		</script>";
}


mysqli_close($conexao);

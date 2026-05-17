<?php
	include_once "session.php";
	
	$idUsuarioSessao =  $_SESSION["idu"];
	
	$idplano =  $_POST["idplano"];
	$titulo =  $_POST["titulo"];
	$preco =  $_POST["preco"];
	$descricao =  $_POST["descricao"];
	$cotaUrl =  $_POST["cotaUrl"];
	
	
	if(
	(empty($idplano))||
	(empty($titulo))||
	(empty($preco))||
	(empty($descricao))||
	(empty($cotaUrl))
	){
		echo "<script>window.location.href='logout.php';</script>";
		exit();
	}
	else{
		include_once "../conecta.php";
		$sql = "UPDATE tz_plano SET titulo='$titulo', preco='$preco', descricao='$descricao', cotaUrl='$cotaUrl' WHERE id = '$idplano' ";
		$update = mysqli_query($conexao,$sql);
		echo "<script>this.location.href = 'plano.php?p=$idplano&edit=true';</script>";
		exit();
	}
	mysqli_close($conexao);
?>


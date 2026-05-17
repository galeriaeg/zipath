<?php
	include_once "session.php";
	
	$idnotificacao = $_GET['idn'];
	
	if(empty($idnotificacao)){
		echo "<script>window.location.href='logout.php'</script>";
		exit();
	}
	else{
		// GRAVA DO BANCO
		include_once "../conecta.php";
		$sql = "DELETE FROM tz_notificacao WHERE id='$idnotificacao'";
		$qry = mysqli_query($conexao,$sql);
		
		echo "<script>alert('Notificação excluída com sucesso!');</script>";
		echo "<script>window.location.href='notifica.php'</script>";
		exit();
		
	}
?>

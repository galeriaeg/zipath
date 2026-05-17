<?php
	include_once "session.php";
	
	$mensagem = $_POST['notificacao'];
	$idUsuario = $_POST['idusuario'];
	
	if((empty($mensagem)) || (empty($idUsuario))){
		echo "<script>window.location.href='logout.php'</script>";
		exit();
	}
	else{
		
		// GRAVA DO BANCO
		include_once "../conecta.php";
		$sql="INSERT INTO tz_notificacao (mensagem,status,idUsuario)
		VALUES ('$mensagem',1,'$idUsuario')";
		$conf = $conexao->query($sql)or die ($conexao->error);	
		
		echo "<script>alert('Notificação enviada.')</script>";
		echo "<script>window.location.href='notifica.php'</script>";
		
	}
?>

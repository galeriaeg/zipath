<?php
	include_once "session.php";
	
	$idnotificacao = $_GET['idn'];
	$status = $_GET['status'];
	
	if(empty($idnotificacao)){
		echo "<script>window.location.href='logout.php'</script>";
		exit();
	}
	else{
		include_once "../conecta.php";
		if($status==0){
			$sql = "UPDATE tz_notificacao SET status=1 WHERE id=$idnotificacao ";
			$update = mysqli_query($conexao, $sql);	
		}
		else{
			$sql = "UPDATE tz_notificacao SET status=0 WHERE id=$idnotificacao ";
			$update = mysqli_query($conexao, $sql);	
		}
		
		echo "<script>window.location.href='notifica.php'</script>";
		exit();
		
	}
?>

<?php
$idnotificacao = $_GET['n'];

if (empty($idnotificacao)) {
	echo "<script>window.location = 'logout.php'</script>";
	exit();
} else {
	date_default_timezone_set('America/Sao_Paulo');
	$hoje = date('d/m/Y');

	require "../conecta.php";
	$sql = "UPDATE tz_notificacao SET aceite='SIM - $hoje', status='0' WHERE id = '$idnotificacao'";
	$update = mysqli_query($conexao, $sql);
	if ($update > 0) {
		echo "<script>alert('Aceite realizado com sucesso. A plataforma está liberada.');</script>";
		echo "<script>window.location = 'index.php'</script>";
		exit();
	}
}

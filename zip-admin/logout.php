<?php
	include_once "session.php";
	$idUsuarioSessao =  $_SESSION["idu"];
	include_once "../conecta.php";
	$sql = "DELETE FROM tz_token where id_usuario='$idUsuarioSessao' ";
	$qry = mysqli_query($conexao,$sql);
	
	//session_start();
	session_unset();
	session_destroy();
	echo "<script>window.location.href='../login.php';</script>";
?>
<?php
session_start();

if(isset($_SESSION['logado'])){
	//echo "sessao ativa";
	$idUsuarioSessao =  $_SESSION["idu"];
	if($idUsuarioSessao>0){
		echo"<script>window.location.href='zip-adm/index.php'</script>";
		}
}
else{
	//echo"nao ativo";
	echo"<script>window.location.href='login.php'</script>";
	exit();
}

?>
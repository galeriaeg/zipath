<?php
	include_once "session.php"; 
	include_once "../conecta.php";
	$idUsuarioSessao =  $_SESSION["idu"];
	
	$sql = "SELECT cpf FROM tz_usuario 
	WHERE id=$idUsuarioSessao LIMIT 1 ";
	$res = mysqli_query($conexao, $sql);
	while ($row = mysqli_fetch_array($res)) {
		$cpf	= 	$row['cpf'];
	}
	
	$sql = "SELECT idPlano,status,dataPagamento 
	FROM tz_contrato WHERE cpfUsuario=$cpf";
	$cons = $conexao->query($sql)or die($conexao->error);
	while($row = $cons->fetch_array()){
		$idPlano	= $row['idPlano'];
		$status	= $row['status'];
		$dataPagamento	= $row['dataPagamento'];
	}	
	
	$sql = "SELECT titulo,preco,tipo 
	FROM tz_plano WHERE id=$idPlano";
	$cons = $conexao->query($sql)or die($conexao->error);
	while($row = $cons->fetch_array()){
		$titulo	= $row['titulo'];
		$preco	= $row['preco'];
		$tipo	= $row['tipo'];
	}
	
	
	if(($status==0)||($dataPagamento==0)){
		if($tipo=='A'){
			echo $botaoPagar = "<div class='boxAlertaPagamento'>
			$titulo R$ $preco
			<img class='btn-pagar' src='imgs/btn-pagar.png' alt='botão pagar' onclick='window.location.href=\"https://buy.stripe.com/4gw3g4bopb4TcZa000\"' />
			<img src='imgs/icones-pagamentos.png' alt='icone pagamento' />
			</div> ";			
		}
		else{
			echo $botaoPagar = "<div class='boxAlertaPagamento'>
			$titulo R$ $preco
			<img class='btn-pagar' src='imgs/btn-pagar.png' alt='botão pagar' onclick='window.location.href=\"https://buy.stripe.com/28obMAfEF6ODgbm7st\"' />
			<img src='imgs/icones-pagamentos.png' alt='icone pagamento' />
			</div> ";			
		}
	}
	else{
		echo $botaoPagar="";
	}
	
?>

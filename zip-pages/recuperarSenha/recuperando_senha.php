<?php
	
	$cpf = $_POST['cpf'];	
	
	include "conecta.php";
	
	$sql = "SELECT id,nome,email FROM tz_usuario WHERE cpf='$cpf' LIMIT 1";
	$cons = $conexao->query($sql)or die($conexao->error);
	$totalUsuario = mysqli_num_rows($cons);
	while($row = $cons->fetch_array()){
		$id = $row['id'];
		$nome = $row['nome'];
		$email = $row['email'];
	}
	
	if($totalUsuario>0){
		/*$randInicio = rand(001,999);
		$randFim = rand(001,999);
		$novasenha = $randInicio."@yG-".$randFim;
        */
        
        /* gerar nova senha */
        $array = ['a','A','b','B','c','C','d','D','e','E','f','F','g','G','h','H','i','j','J','L','m','M','@','#','&','!','*'];
        $num1 = rand(10,99);
        $char1 = rand(0,26);
        $char2 = rand(0,26);
        $char3 = rand(0,26);
        $pos1 = $array[$char1];
        $pos2 = $array[$char2];
        $pos3 = $array[$char3];
        $passChar = $pos1.$pos2.$pos3;
        $passdNum = rand(111,999);
        $novasenha = $num1.$passChar.$passdNum; 
        
		$novasenhaCrip = sha1($novasenha);
		
		$sql = "UPDATE tz_usuario SET senha='$novasenhaCrip' WHERE cpf = '$cpf' ";
		$update = mysqli_query($conexao,$sql);
		include_once "recupera_senha_email.php";
		exit();
	}
	else{
		echo "<script>this.location='recuperar_senha.php';</script>";
		exit(); 
		
	}
?>
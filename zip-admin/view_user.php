<?php
	include_once "session.php";
	include_once "../conecta.php";
	
	$idUsuarioSessao =  $_SESSION["idu"];
	$idusuario =  $_GET["idu"];
	
	
	if( (empty($idusuario)) || ($idusuario != $idUsuarioSessao) ){
	
		echo "<script>window.location.href='logout.php';</script>";
		exit();
	}
	else{
		
		$sql = "SELECT * FROM tz_usuario WHERE id = $idusuario LIMIT 1 ";
		$cons = $conexao->query($sql)or die($conexao->error);
		while($row = $cons->fetch_array()){
			$id			= 	$row['id'];
			$nome	=	$row['nome'];
			$email	=	$row['email'];
			$cpf	=	$row['cpf'];
			$tipo	=	$row['tipo'];
			$status	=	$row['status'];
		}
		
		$sql = "SELECT dataCadastro FROM tz_contrato WHERE cpfUsuario = '$cpf'  LIMIT 1 ";
		$cons = $conexao->query($sql)or die($conexao->error);
		while($row = $cons->fetch_array()){
			$dataCadastro = $row['dataCadastro'];
		}

		if($tipo==2)
		$tipoLabel = "Cliente";
		else
		$tipoLabel = "Administrador";
		
		if($status==1)
		$statusLabel = "Checado <i class='iconChecado fa fa-check' aria-hidden='true'></i>";
		else
		$statusLabel = "Não checado";
		
	}
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<title>Zipath!</title>
        <meta charset="utf-8" />
		<link rel="stylesheet" href="css/zipath.css"/>
		<meta name="googlebot" content="noindex">
		<meta name="robots" content="noindex"/>
		<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
		<link rel="preconnect" href="https://fonts.gstatic.com" />
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
		<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
		<link rel="icon" type="image/png" href="imgs/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" type="image/png" href="imgs/favicon-16x16.png" sizes="16x16" />
		<script type="text/javascript" src="js/busca.js"></script>
		<script type="text/javascript" src="js/valida-url.js"></script>
	</head>
	
	
	<body>

	
		<section id="boxFull" class="boxtopo">
			<div class="boxmenu" style="display:flex;align-items:center;height:30px;">
				<a href="index.php" class="menu">HOME</a> |
				<a href="logout.php" class="menu">SAIR</a>
			</div>
			<div class="boxmenu" style="display:flex;align-items:center;float:left">
				<img src="imgs/icone-user.png" class="iconeUsuario" />
				<a href="view_user.php?idu=<?php echo $idUsuarioSessao; ?>" class="menu">Bem-vindo <?php echo $_SESSION["nomeu"]; ?></a>
			</div>
		</section>
		
		
		
		<section id="container" style="margin-bottom:200px;">
			
			<section class="col1">
				<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
			</section>
			
			<section class="col1 textoSimples">
				<span class="tituloSimples">Perfil</span>
				<?php
					echo "<strong>Nome:</strong> ". $nome."<br />";
					echo "<section class='fio-simples'></section>";
					echo "<strong>Email:</strong> ".$email."<br />";
					echo "<section class='fio-simples'></section>";
					echo "<strong>Status do email:</strong> <strong style='color:#4fb346'>".$statusLabel."</strong><br />";
					echo "<section class='fio-simples'></section>";
					echo "<strong>CPF:</strong> ".$cpf."<br />";
					echo "<section class='fio-simples'></section>";
					echo "<strong>Tipo:</strong> ".$tipoLabel."<br />";
					echo "<section class='fio-simples'></section>";

					
					//Tipo:1 admin;
					//Tipo:2 cliente;
				?>
				
			</section>
			
			
			
			<section class="box-nav-footer col1">
				<i onclick="window.location.href='index.php'" class="btnVoltar fa fa-regular fa-arrow-left"></i>
			</section>
			
		</section>
		
		
		
		<section class="fio-full"></section>
		
		
		<section id="boxFull" class="boxFooterTexto">
			Copyright © 2024 - Zipath - Encurtador de URL  - Todos os direitos reservados
			<br />
			<a href="index.php" class="alink" >Home</a> - <a href="#" class="alink">Contato</a> - <a href="#" class="alink">Inspecionar URL</a> 
		</section>
	</body>
</html>

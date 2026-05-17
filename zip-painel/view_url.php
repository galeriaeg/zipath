<?php
	include_once "session.php";
	include_once "../conecta.php";
	
	$idUsuarioSessao =  $_SESSION["idu"];
	@$url =  $_GET["url"];
	
	if(!empty($url)){
		
		$sql = "SELECT * FROM tz_url_criada
		WHERE id=$url
		AND idUsuario=$idUsuarioSessao";
		$cons = $conexao->query($sql)or die($conexao->error);
		$total = mysqli_num_rows($cons);
		while($row = $cons->fetch_array()){
			$id			= 	$row['id'];
			$data_criacao	=	$row['data_criacao'];
			$diretorio_nome	=	$row['diretorio_nome'];
			$url_original	=	$row['url_original'];
			$url_nova	=	$row['url_nova'];
			$status	=	$row['status'];
			$qtde_acessos	=	$row['qtde_acessos'];
		}
		
		if($total<1){
			echo "<script>window.location.href='logout.php';</script>";
			exit();
		}
	}
	else{
		echo "<script>window.location.href='logout.php';</script>";
		exit();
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
		<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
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
				<img src="imgs/icone-user.png">
				<a href="view_user.php?idu=<?php echo $idUsuarioSessao; ?>" class="menu">Bem-vindo <?php echo $_SESSION["nomeu"]; ?></a>
			</div>
		</section>
	
	
	
	<section id="container" style="margin-bottom:200px;">
		
		<section class="col1">
			<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
		</section>
		
		<section class="col1 textoSimples">
			<p class="tituloSimples">Consultar URL</p>
			<?php
				echo "<strong>ID:</strong> ". $id."<br />";
				echo "<section class='fio-simples'></section>";
				echo "<strong>Data de criação:</strong> ".$data_criacao."<br />";
				echo "<section class='fio-simples'></section>";
				echo "<strong>Nome:</strong> ".$diretorio_nome."<br />";
				echo "<section class='fio-simples'></section>";
				echo "<strong>URL original:</strong> ".$url_original."<br />";
				echo "<section class='fio-simples'></section>";
				echo "<strong>URL Zipath:</strong> <a href='$url_nova' target='_blank'>".$url_nova."</a><br />";
				echo "<section class='fio-simples'></section>";
				echo "<strong>Nº de acessos:</strong> ".$qtde_acessos."<br />";
				echo "<section class='fio-simples'></section>";
			?>
		</section>
		
		
		
		
		<section class="box-nav-footer col1">
			<i onclick="window.location.href='index.php'" class="btnVoltar fa fa-regular fa-arrow-left"></i>
			<i onclick="window.location.href='exclude_url.php?idurl=<?php echo $id; ?>&c=0'" class="btnExcluirReg fas fa-trash-alt"></i>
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
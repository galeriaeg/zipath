<?php
	include_once "session.php";
	include_once "../conecta.php";
	
	$idUsuarioSessao =  $_SESSION["idu"];
	$idplano =  $_GET["p"];
	@$edit =  $_GET["edit"];
	
	if(empty($idplano)){
		
		echo "<script>window.location.href='logout.php';</script>";
		exit();
	}
	else{
		
		$sql = "SELECT * FROM tz_plano WHERE id = $idplano LIMIT 1 ";
		$cons = $conexao->query($sql)or die($conexao->error);
		while($row = $cons->fetch_array()){
			$id			= 	$row['id'];
			$titulo	=	$row['titulo'];
			$preco	=	$row['preco'];
			$descricao	=	$row['descricao'];
			$tipo	=	$row['tipo'];
			$cotaUrl	=	$row['cotaUrl'];
		}
		
		if($tipo=="S")
		$tipoLabel = "Semestral";
		else
		$tipoLabel = "Anual";
		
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
		<script type="text/javascript" src="js/moeda.js"></script>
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
			
			<section class="col1">
				
				<span class="tituloSimples">Plano</span>
				
				<?php 
					if($edit=="true")
					echo "<div class='boxAlertaSucesso'>Registro editado com sucesso!</div>";
				?>
				
				<form action="plano_edita.php" method="POST">
					<div class="col1">
						<label>Título</label>
						<input type="text" class="campo-m" name="titulo" value="<?php echo $titulo; ?>" />
					</div>
					
					<div class="col1">
						<label>Preço</label>
						<input type="text" class="campo-m" name="preco" id="preco" value="<?php echo $preco; ?>" maxlength="8" onkeyup="javascript:apenas_numeros(this); moeda(value);" />
						
					</div>
					
					<div class="col1">
						<label>Descrição</label>
						<textarea type="text"  class="textarea-m" rows="5" name="descricao"><?php echo $descricao; ?></textarea>
					</div>
					
					<div class="col1">
						<label>Tipo</label>
						<input type="text" disabled  class="campo-padrao" name="tipo" value="<?php echo $tipo; ?>" />
					</div>
					
					<div class="col1">
						<label>Cota</label>
						<input type="number"  class="campo-padrao" name="cotaUrl" value="<?php echo $cotaUrl; ?>" />
					</div>
					<input type="hidden"  name="idplano" value="<?php echo $id; ?>" />
					
					<div class="col1" style="margin-top:40px;">
						<input type="submit" value="Salvar" class="botao-padrao" />
					</div>
					
				</form>
				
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

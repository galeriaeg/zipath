<?php	
	require_once "zip-lgpd/session.php";
	
	$email = $_GET['email'];
	$idusuario = $_GET['u'];
	
	$ultimoIDUsuarioBase = base64_decode($idusuario);
	
	require_once "conecta.php";
	$sql = "UPDATE tz_usuario SET status=1 WHERE email='$email' AND id=$ultimoIDUsuarioBase ";
	$update = mysqli_query($conexao,$sql);
	
?>
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<title>Zipath!</title>
        <meta charset = "utf-8" />
		<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
		<link rel="stylesheet" href="zip-css/zipath.css"/>
		<script type="text/javascript" src="zip-js/autentica.js"></script>
		<link rel="preconnect" href="https://fonts.gstatic.com" />
		<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
		<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />
	</head>
	
	
	<body>
		
		<section id="boxFull" class="boxtopo">
			<div class="boxmenu">
				<a href="login.php" class="menu">LOGIN</a> | 
				<a href="conta_nova.php" class="menu">CADASTRE-SE</a>
			</div>
		</section>
		
		
		<section id="contentcenter">
		
			<section class="col1">
				<img src="zip-img/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo_p" />
			</section>
			
			<h2 class="tituloSimples" style="color:#00dd93;">&#10004; Sucesso!</h2>
			
			<section class="col1">
				<span class="textoSimples">
					<strong>Sua conta foi validada com sucesso.</strong>
					Faça login para acessar sua área administrativa.
					<br /><br /><a href="login.php">Fazer Login</a>
				</span>
			</section>
			
			
			<section class="col1 divider-redes">
				<?php include_once "i_redes_sociais.php"; ?>
			</section>
			
		</section>	
		
		
		<section id="boxFull" class="boxFooter">	
			<?php include_once "i_parceiros.php"; ?>
		</section>
		
		
		<section id="boxFull" class="boxFooterTexto">
			<?php include "i_footer.php"; ?>
		</section>

	</body>
</html>

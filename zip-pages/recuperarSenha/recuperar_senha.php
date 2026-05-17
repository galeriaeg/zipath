<?php	
	require_once "zip-lgpd/session.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<title>Zipath!</title>
        <meta charset = "utf-8" />
		<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
		<link rel="stylesheet" href="zip-css/zipath.css"/>
		<script type="text/javascript" src="zip-js/cpf.js"></script>
		<script type="text/javascript" src="zip-js/somente_numeros.js"></script>
		<script type="text/javascript" src="zip-js/recuperar_senha.js"></script>
		<link rel="preconnect" href="https://fonts.gstatic.com" />
		<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
		<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizes="32x32" />
		<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />
		<!-- Link para redes -->
		<meta property="og:locale" content="pt_BR" />
		<meta property="og:type" content="website">
		<meta property="og:url" content="https://www.zipath.net" />
		<meta property="og:title" content="Zipath - Encurtador de URL" />
		<meta property="og:description" content="Um Encurtador simples de URL customizada!" />
		<meta property="og:image" itemprop="image" content="https://www.zipath.net/z-img/logo-id.jpg" />
		<link itemprop="thumbnailUrl" href="https://www.zipath.net/z-img/logo-id.jpg" /> 
		<meta property="og:image:type" content="image/jpeg" />
		<meta property="og:image:width" content="300" />
		<meta property="og:image:height" content="300" />
		<meta property="og:updated_time" content="updatedtime" />
		<!-- Link para redes -->
		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-HB8E9EDCF2"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			
			gtag('config', 'G-HB8E9EDCF2');
		</script>
		<!-- propriedade do sire -->
		<meta name="google-site-verification" content="FdcPnPl_gvq5pjKV1iU1F5DWbupPeNtB9kQmo5jVPCM" />
		
		<!-- google AdSense -->
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8391039071159594"
		crossorigin="anonymous"></script>
	</head>
	
	
	<body>
		
		<section id="boxFull" class="boxtopo">
			<div class="boxmenu">
				<a href="index.php" class="menu">HOME</a> | 
				<a href="login.php" class="menu">LOGIN</a>
			</div>
		</section>
		
		
		<section id="contentcenter">
			
			<section class="col1">
				<img src="zip-img/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo_p" />
			</section>
			
			<h2 class="tituloSimples">Recuperar senha</h2>
			
			<section class="col1">
				<span class="textoSimples">Informe seu CPF para redefinir uma nova senha.</span>
			</section>
			
			<section class="col1">
				<form action="recuperando_senha.php" method="POST" onsubmit="return valida_cpf(this);" name="formRecuperarSenha">
					<div id="alert"></div>
					<label>CPF:</label>
					<input type="text" id="cpf" name="cpf" maxlength="11" class="input-padrao" onkeyup="javascript:somente_numero(this);" onblur="return verificarCPF(this.value)" />
					<input type="submit" class="boton-padrao" name="btnLogin" value="ENTRAR" />
				</form>
			</section>
			
			
			<section class="col1 divider-redes">
				<?php include_once "i_redes_sociais.php"; ?>
			</section>
			
		</section>	
		
		
		<section id="boxFull" class="boxFooter">	
			<?php include_once "i_parceiros.php"; ?>
		</section>	
		
		
		<section id="boxFull" class="boxFooterTexto">
			<?php include_once "i_footer.php"; ?>
		</section>
		
	</body>
</html>
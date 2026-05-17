<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<title>Zipath!</title>
        <meta charset = "utf-8" />
		<link rel="stylesheet" href="zip-css/zipath.css"/>
		<link rel="stylesheet" href="zip-css/captcha.css"/>
		<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
		<script type="text/javascript" src="zip-js/valida-url.js"></script>
		<script type="text/javascript" src="zip-js/captcha.js"></script>
		<link rel="preconnect" href="https://fonts.gstatic.com" />
		<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
		<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizipes="32x32" />
		<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />
		
		<!-- Link para redes -->
		<meta property="og:locale" content="pt_BR" />
		<meta property="og:type" content="website">
		<meta property="og:url" content="https://www.zipath.net" />
		<meta property="og:title" content="Zipath - Encurtador de URL" />
		<meta property="og:description" content="O Um Encurtador simples de URL customizada!" />
		<meta property="og:image" itemprop="image" content="https://www.zipath.net/z-img/logo-id.jpg" />
		<link itemprop="thumbnailUrl" href="https://www.zipath.net/z-mgs/logo-id.jpg" /> 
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
		<!-- Global site tag (gtag.js) - Google Analytics -->
	</head>
	
	<body>
		
		<section id="boxFull" class="boxtopo">
			<div class="boxmenu">
				<a href="login.php" class="menu">LOGIN</a> | 
				<a href="conta_nova.php" class="menu">CADASTRE-SE</a>
			</div>
		</section>
		
		
		<section id="container" style="margin-bottom:200px;">
			<section>
				
				
				<section class="col1">
					<img src="zip-img/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo_p" />
				</section>
				
				<h2 class="tituloSimples">Inspecionar URL</h2>
				
				<span class="textoSimples textLeft" style="width:100% !important;">
					
					<?php
						$urlzipath = $_POST['url'];
						
						$result = strstr($urlzipath, "net/", false);
						$res = strstr($result, "/", false);
						$nomeLink = str_replace('/', '', $res);
						
						
						include ("conecta.php");
						$sql = "SELECT * FROM tz_url_criada WHERE diretorio_nome='$nomeLink' LIMIT 1";
						$cons = $conexao->query($sql)or die($conexao->error);
						$totalUserLogado = mysqli_num_rows($cons);
						
						if($totalUserLogado<1){
							echo "<script>alert('A URL informada não existe');</script>";
							echo "<script>window.location.href='inspeciona.php'</script>";
							exit();
						}
						
						
						while($row = $cons->fetch_array()){
							$id = $row['id'];
							$data_criacao = $row['data_criacao'];
							$diretorio_nome = $row['diretorio_nome'];
							$url_original = $row['url_original'];
							$url_nova = $row['url_nova'];
							$qtde_acessos = $row['qtde_acessos'];
						}
						
						echo "<b>Código: </b>".$id."<hr />";
						echo "<b>Data de criação: </b>".$data_criacao."<hr />";
						echo "<b>nome do link: </b>".$diretorio_nome."<hr />";
						echo "<b>Link original: </b>".$url_original."<hr />";
						echo "<b>Link curto: </b>".$url_nova."<hr />";
						echo "<b>Quantidade de acessos: </b>".$qtde_acessos."<br />";
						
					?>
					<p><a href="inspeciona.php">&#129044; Voltar</a></p>
				</span>
			</section>
		</section>
		
		<section id="boxFull" class="boxFooter">	
			<div class="col4"><img src="zip-img/logo-mdc.png" class="logo-parceiro" /></div>
			<div class="col4"><img src="zip-img/logo-geg.png" class="logo-parceiro" /></div>
			<div class="col4"><img src="zip-img/logo-via85.png" class="logo-parceiro" /></div>
			<div class="col4"><img src="zip-img/logo-ot.png" class="logo-parceiro" /></div>
		</section>	
		
		
		
		<section id="boxFull" class="boxFooterTexto">
			<?php include "i_footer.php"; ?>
		</section>	
		
	</body>
</html>
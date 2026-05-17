<!DOCTYPE html>
<html lang="pt-br">

<head>
	<title>Zipath!</title>
	<meta charset="utf-8" />
	<link rel="stylesheet" href="zip-css/zipath.css" />
	<link rel="stylesheet" href="zip-css/captcha.css" />
	<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
	<script type="text/javascript" src="zip-js/inspeciona_url.js"></script>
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
	<meta property="og:image" itemprop="image" content="https://www.zipath.net/zip-img/logo-id.jpg" />
	<link itemprop="thumbnailUrl" href="https://www.zipath.net/zip-img/logo-id.jpg" />
	<meta property="og:image:type" content="image/jpeg" />
	<meta property="og:image:width" content="300" />
	<meta property="og:image:height" content="300" />
	<meta property="og:updated_time" content="updatedtime" />
	<!-- Link para redes -->

	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-HB8E9EDCF2"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());

		gtag('config', 'G-HB8E9EDCF2');
	</script>
	<!-- Global site tag (gtag.js) - Google Analytics -->
</head>


<body onload="captcha();">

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

		<h2 class="tituloSimples">Inspecionar URL</h2>

		<span class="textoSimples textLeft">
			Não compactuamos com o uso indevido do Ziapth. Para obter mais informações sobre o link que você recebeu,
			informe-o no campo abaixo e clique em "Inspecionar", caso o mesmo ofereça algum tipo de perigo ou conteúdo
			impróprio, entre em <a href="contato.php">contato</a> conosco.
		</span>

		<div id="alert"></div>

		<form action="inspeciona_envia.php" name="formInsp" onsubmit="return inspeciona_url(this)" method="POST">
			<input type="text" name="url" class="input-contato" placeholder="Link" />
			<section class="boxCaptcha">
				<i id="viewCaptcha" class="viewCaptcha"></i>
				<img src="zip-img/bnt-reload.png" onclick="captcha()" title="Gerar novo código" class="icon-reload" /><br />
				<input type="hidden" name="randCaptcha" id="randCaptcha" />
				<input type="text" class="input-contato" maxlength="4" placeholder="Repita o código" name="meuCaptcha" onblur="validaCaptcha()" id="meuCaptcha" />
			</section>
			<input type="submit" class="boton-padrao" value="INSPECIONAR" />
		</form>

	</section>

	<section id="boxFull" class="boxFooter">
		<div class="col4"><img src="zip-img/logo-mdc.png" class="logo-parceiro" /></div>
		<div class="col4"><img src="zip-img/logo-geg.png" class="logo-parceiro" /></div>
		<div class="col4"><img src="zip-img/logo-via85.png" class="logo-parceiro" /></div>
		<div class="col4"><img src="zip-img/logo-ot.png" class="logo-parceiro" /></div>
	</section>

	<?php require_once "zip-components/footer/footer.php" ?>

</body>

</html>
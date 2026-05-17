<!DOCTYPE html>
<html lang="pt-br">

<head>
	<title>Zipath!</title>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
	<script type="text/javascript" src="zip-components/captcha/captcha.js"></script>
	<link rel="preconnect" href="https://fonts.gstatic.com" />
	<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
	<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizes="32x32" />
	<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />

	<!-- Global -->
	<script type="module" src="./zip-js/global.js"></script>
	<link rel="stylesheet" href="./zip-css/global.css" />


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
</head>


<body onload="captcha();">

	<section class="box-topo">
		<?php require_once "../../zip-components/topo/topo.php" ?>
	</section>

	<section class="box-contentcenter">
		<section class="col1">
			<img src="zip-img/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo_p" />
		</section>

		<h1>Contato</h1>

		<p>
			Preencha o formulário abaixo, deixe sua mensagem,
			comentário ou sugestão, em breve entraremos em contato.<br /><br />
		</p>

		<div class="box-input">
			<label for="nome">Nome:</label>
			<input type="text" id="nome" name="nome" class="input-padrao" />
		</div>
		<div class="box-input">
			<label for="email">Email:</label>
			<input type="email" id="email" name="email" required class="input-padrao" />
		</div>
		<div class="box-input">
			<label for="mensagem">Mensagem:</label>
			<textarea class="input-padrao" id="mensagem" rows="8" name="mensagem"></textarea>
		</div>
		<div class="box-input">
			<label for="randCaptcha">Captcha:</label>
			<div style="display:flex">
				<i id="viewCaptcha" class="viewCaptcha"></i>
				<img src="zip-components/captcha/bnt-reload.png" onclick="captcha()" title="Gerar novo código" class="icon-reload" /><br />
				<span class="alerta-captcha" id="alerta-captcha" style="display:none">Captcha Inválido!</span>
			</div>
		</div>
		<div class="box-input">
			<input type="hidden" name="randCaptcha" id="randCaptcha" />
			<input type="text" class="input-padrao" placeholder="Repita o Captcha" onkeyup="javascript:somente_numero(this);" name="meuCaptcha" onblur="validaCaptcha()" onclick="limpa();" maxlength="4" id="meuCaptcha" />
		</div>
		<button onclick="validarContato()" class="boton-padrao">ENVIAR</button>
	</section>

	<section class="box-footer">
		<?php require_once "../../zip-components/footer/footer.php" ?>
	</section>

	<!-- Alerta Global -->
	<?php require_once "../../zip-components/alerta/alerta.html"; ?>
	<!-- Funcao do componente -->
	<script src="./zip-pages/contato/contato.js"></script>

</body>

</html>
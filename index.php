<!DOCTYPE html>
<html lang="pt-br">

<head>
	<title>Zipath!</title>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
	<link rel="preconnect" href="https://fonts.gstatic.com" />
	<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
	<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizes="32x32" />
	<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />

	<script type="module" src="zip-global/global.js"></script>
	<link rel="stylesheet" href="zip-global/global.css" />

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

<body>

	<section class="box-topo">
		<?php require_once "zip-components/topo/topo.php"
		?>
	</section>


	<main id="conteudo-principal">
		<?php
		// Captura a URL atual
		//$request = $_SERVER['REQUEST_URI'];
		// Remove a base do projeto para isolar a rota (ex: /login)
		//$path = str_replace('/zipath/', '', $request);
		//$path = trim($path, '/'); // Remove barras extras


		// 1. Captura a URL completa
		$request = $_SERVER['REQUEST_URI'];

		// 2. Extrai apenas o caminho (path), ignorando o que vem depois do '?'
		// Isso transforma "/zipath/token?code=123456" em "/zipath/token"
		$path = parse_url($request, PHP_URL_PATH);

		// 3. Remove a base do projeto
		$path = str_replace('/zipath/', '', $path);
		$path = trim($path, '/');


		// Define o que carregar baseado na rota
		switch ($path) {
			case 'login':
				require_once "zip-pages/login/index.php";
				break;
			case 'token':
				require_once "zip-pages/token/index.php";
				break;
			case 'token_aut':
				require_once "zip-pages/token/token_aut.php";
				break;
			case 'cadastro':
				require_once "zip-pages/cadastro/index.php";
				break;
			case 'valida-cadastro':
				require_once "zip-pages/cadastro/cadastroValida.php";
				break;
			default:
				// Conteúdo Home
				echo '<section class="box-container">';
				require_once "zip-components/sobre/sobre.php";
				echo '</section>';
				echo '<section class="box-container-max box-encurtarUrl">';
				require_once "zip-components/encurtarUrl/encurtarUrl.php";
				echo '</section>';
				echo '<section class="box-container box-relatorio">';
				require_once "zip-components/relatorio/relatorio.php";
				echo '</section>';
				echo '<section class="box-container-max box-parceiros">';
				require_once "zip-components/parceiros/parceiros.php";
				echo '</section>';
				break;
		}
		?>
	</main>

	<section class="box-footer">
		<?php require_once "zip-components/footer/footer.php";
		?>
	</section>

	<!-- Alerta Global -->
	<?php require_once "zip-components/alerta/alerta.html";
	?>

	<script src="zip-js/router.js"></script>

</body>

</html>
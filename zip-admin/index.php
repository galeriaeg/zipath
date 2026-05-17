<?php
include_once "session.php";

$idUsuarioSessao =  $_SESSION["idu"];

include_once "../conecta.php";
$sql = "SELECT id,nome,email FROM tz_usuario WHERE id=$idUsuarioSessao AND tipo=1";
$cons = $conexao->query($sql) or die($conexao->error);
$total = mysqli_num_rows($cons);

if ($total < 1) {
	echo "<script>window.location.href='logout.php';</script>";
	exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
	<title>Zipath!</title>
	<meta charset="utf-8" />
	<link rel="stylesheet" href="css/zipath.css" />
	<meta name="googlebot" content="noindex">
	<meta name="robots" content="noindex" />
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


		<section class="col1 box-logo-nav">
			<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
			<nav class="menunav">

				<a href="notifica.php" class="textoSimples"><i class="fa fa-envelope" aria-hidden="true"></i> Notificar usuário</a>

			</nav>
		</section>

		<section class="col1">

			<div id="card produtos" class="col3" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-plano.png" class="icon-dash" border="0" />
						<strong>Produtos</strong>
					</div>
					<?php
					$sql = "SELECT id,titulo FROM tz_plano";
					$cons = $conexao->query($sql) or die($conexao->error);
					while ($row = $cons->fetch_array()) {
						$idplano	= $row['id'];
						$tituloplano	= $row['titulo'];

						echo "<a href='plano.php?p=$idplano'>$tituloplano</a><br />";
					}
					?>
				</span>
			</div>

			<div class="col3" id="card Clientes" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-uso.png" class="icon-dash" border="0" />
						<strong>Clientes</strong>
					</div>
					<?php
					$sql = "SELECT COUNT(*) as contagem FROM tz_usuario WHERE tipo=2 ";
					$cons = $conexao->query($sql) or die($conexao->error);
					while ($row = $cons->fetch_array()) {
						$contagem	= $row['contagem'];
						echo "<strong>Total:</strong> $contagem<br />";
					}
					?>
					<?php
					$sql = "SELECT COUNT(*) as contagem FROM tz_usuario WHERE tipo=2 AND validado='V' ";
					$cons = $conexao->query($sql) or die($conexao->error);
					while ($row = $cons->fetch_array()) {
						$contagem	= $row['contagem'];
						echo "<strong>Validados:</strong> $contagem<br />";
					}
					?>
					<?php
					$sql = "SELECT COUNT(*) as contagem FROM tz_usuario WHERE tipo=2 AND validado='F'";
					$cons = $conexao->query($sql) or die($conexao->error);
					while ($row = $cons->fetch_array()) {
						$contagem	= $row['contagem'];
						echo "<strong>Não validados:</strong> $contagem<br />";
					}
					?>
				</span>
			</div>



			<div class="col3" id="card Financeiro" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-financeiro.png" class="icon-dash" border="0" />
						<strong>Financeiro</strong>
					</div>
					<strong>Faturamento:</strong>
					<?php
					$sql = "SELECT SUM(valor_liq) AS total FROM tz_pagamento";
					$res = mysqli_query($conexao, $sql);
					$row = mysqli_fetch_assoc($res);
					echo "<b style='color:#2ec003;'> R$  " . number_format($row['total'], 2, ',', '.') . "</b>";
					?><br />
					<?php
					$sql = "SELECT COUNT(*) as contagem FROM tz_contrato WHERE status=1";
					$cons = $conexao->query($sql) or die($conexao->error);
					while ($row = $cons->fetch_array()) {
						$contagem	= $row['contagem'];
						echo "<strong>Contratos ativos:</strong> $contagem<br />";
					}
					?>
				</span>
			</div>
		</section>



		<section class="fio-full">
			<div onclick="abreAba(1);" id="listaurl" class="abaOn">Últimas URLs</div>
			<div onclick="abreAba(2);" id="criaurl" class="abaOff">Buscar Clientes</div>
		</section>



		<section id="sessao-url" class="col1">
			<?php include_once "i_url.php"; ?>
		</section>



		<section class="col1" style="display:none;" id="sessao-clientes">
			<?php include_once "i_clientes.php"; ?>
		</section>


	</section>



	<section class="fio-full"></section>


	<section id="boxFull" class="boxFooterTexto">
		Copyright © 2024 - Zipath - Encurtador de URL - Todos os direitos reservados
		<br />
		<a href="index.php" class="alink">Home</a> - <a href="#" class="alink">Contato</a> - <a href="#" class="alink">Inspecionar URL</a>
	</section>


	<script>
		//matem aba Clientes
		var url_string = window.location.href;
		var url = new URL(url_string);
		var cpf = url.searchParams.get("cpf"); //pega o cpf
		var status = url.searchParams.get("status"); //pega o status
		var statusplano = url.searchParams.get("statusplano"); //pega o status
		if ((cpf > 0) || (status == 1) || (statusplano == 1)) {
			document.getElementById('sessao-url').style.display = "none";
			document.getElementById('sessao-clientes').style.display = "block";
			document.getElementById('listaurl').className = "abaOff";
			document.getElementById('criaurl').className = "abaOn";
		}
	</script>


	<script>
		function abreAba(v) {
			if (v == 1) {
				document.getElementById('sessao-url').style.display = "block";
				document.getElementById('sessao-clientes').style.display = "none";
				document.getElementById('listaurl').className = "abaOn";
				document.getElementById('criaurl').className = "abaOff";
			} else {
				document.getElementById('sessao-url').style.display = "none";
				document.getElementById('sessao-clientes').style.display = "block";
				document.getElementById('listaurl').className = "abaOff";
				document.getElementById('criaurl').className = "abaOn";
			}

		}
	</script>

	<?php
	echo $cpf;
	if (!empty($cpf)) {
		"<script>
				alert('hi');
				document.getElementById('sessao-url').style.display='none';
				document.getElementById('sessao-clientes').style.display='block';
				</script>";
	}
	?>


</body>

</html>
<?php
include_once "session.php";
header('Content-Type: text/html; charset=utf-8');

$idUsuarioSessao =  $_SESSION["idu"];
$idusuario =  $_GET["idu"];

if (empty($idusuario)) {
	echo "<script>window.location.href='logout.php';</script>";
	exit();
} else {

	include_once "../conecta.php";
	$sql = "SELECT * FROM tz_usuario WHERE id = $idusuario AND tipo=2 LIMIT 1 ";
	$cons = $conexao->query($sql) or die($conexao->error);
	$total = mysqli_num_rows($cons);
	while ($row = $cons->fetch_array()) {
		$id		= 	$row['id'];
		$nome	=	$row['nome'];
		$email	=	$row['email'];
		$cpf	=	$row['cpf'];
		$validado	=	$row['validado'];
		$tipo	=	$row['tipo'];
		$status	=	$row['status'];
	}

	if ($status == 1)
		$statusLabel = "<strong style='color:#4fb346'>Sim</strong> <i class='iconChecado fa fa-check' aria-hidden='true'></i>";
	else
		$statusLabel = "<strong style='color:#df2929'>Não</strong> <i class='fa fa-ban iconProblema' aria-hidden='true'></i>";


	if ($validado == 'V')
		$validadoLabel = "<strong style='color:#4fb346'>Sim</strong> <i class='iconChecado fa fa-check' aria-hidden='true'></i>";
	else
		$validadoLabel = "<strong style='color:#df2929'>Não</strong> <i class='fa fa-ban iconProblema' aria-hidden='true'></i>";


	if ($tipo == 2)
		$tipoLabel = "Cliente";
	else
		$tipoLabel = "Administrador";


	if ($total < 1) {
		echo "<script>window.location.href='logout.php';</script>";
		exit();
	} else {

		//$sql = "SELECT * FROM tz_contrato WHERE cpfUsuario = '$cpf' LIMIT 1 ";
		$sql = "SELECT tc.id AS idcontrato, tc.idPlano, tc.status, tc.dataPagamento, tc.dataFinal, tc.dataCadastro, tc.cpfUsuario, tp.id, tp.titulo, tp.preco, tp.descricao, tp.tipo, tp.cotaUrl
            FROM tz_contrato AS tc, tz_plano AS tp 
            WHERE tc.cpfUsuario = '$cpf' 
            AND tc.idPlano = tp.id
						ORDER BY tc.dataPagamento ASC
            LIMIT 1";
		$cons = $conexao->query($sql) or die($conexao->error);
		while ($row = $cons->fetch_array()) {
			$idContrato = $row['idcontrato'];
			$idPlanoContrato = $row['idPlano'];
			$statusContrato = $row['status'];
			$dataPagamentoContrato = $row['dataPagamento'];
			$dataFinalContrato = $row['dataFinal'];
			$dataCadastroContrato = $row['dataCadastro'];
			$cpfUsuarioContrato = $row['cpfUsuario'];

			$tituloPlano = $row['titulo'];
			$precoPlano = $row['preco'];
			$tipoPlano = $row['tipo'];
			$cotaPlano = $row['cotaUrl'];
		}

		if ($statusContrato == 0)
			$statusContrato = "<strong style='color:#df2929'>Não</strong> <i class='fa fa-ban iconProblema' aria-hidden='true'></i>";
		else
			$statusContrato = "<strong style='color:#4fb346'>Sim</strong> <i class='iconChecado fa fa-check' aria-hidden='true'></i>";

		if ($dataPagamentoContrato == 0)
			$dataPagamentoContrato = "<strong style='color:#df2929'>Pendente</strong> <i class='fa fa-ban iconProblema' aria-hidden='true'></i>";
		else
			$dataPagamentoContrato = $dataPagamentoContrato;

		if ($tipoPlano == "S")
			$labelTipoPlano = "Semestral";
		else
			$labelTipoPlano = "Anual";
	}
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
			echo "<strong>Nome:</strong> " . $nome . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Email:</strong> " . $email . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Ativo:</strong> " . $statusLabel . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Email validado:</strong> " . $validadoLabel . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>CPF:</strong> " . $cpf . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Tipo:</strong> " . $tipoLabel . "<br />";
			echo "<section class='fio-simples'></section>";
			?>
		</section>

		<section class="col1 textoSimples">
			<br />DADOS DO CONTRATO<br /><br />
			<?php

			echo "<strong>ID contrato:</strong> " . @$idContrato . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Contrato ativo:</strong> " . @$statusContrato . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Data de cadastro:</strong> " . @$dataCadastroContrato . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Data do pagamento:</strong> " . @$dataPagamentoContrato . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Data final do contrato:</strong> " . @$dataFinalContrato . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Plano contratado:</strong> " . @$tituloPlano . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Preço:</strong> " . @$precoPlano . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Tipo do plano:</strong> " . $labelTipoPlano . "<br />";
			echo "<section class='fio-simples'></section>";
			echo "<strong>Cota:</strong> " . @$cotaPlano . " links<br />";
			echo "<section class='fio-simples'></section>";

			$sql = "SELECT * FROM tz_url_criada WHERE idUsuario = $idusuario ";
			$cons = $conexao->query($sql) or die($conexao->error);
			$totalLinks = mysqli_num_rows($cons);

			echo "<strong>Consumo:</strong> " . @$totalLinks . " link(s)<br />";
			?>
		</section>

		<section class="box-nav-footer col1">
			<i onclick="window.location.href='index.php'" class="btnVoltar fa fa-regular fa-arrow-left"></i>
		</section>

	</section>


	<section class="fio-full"></section>


	<section id="boxFull" class="boxFooterTexto">
		Copyright © 2024 - Zipath - Encurtador de URL - Todos os direitos reservados
		<br />
		<a href="index.php" class="alink">Home</a> - <a href="#" class="alink">Contato</a> - <a href="#" class="alink">Inspecionar URL</a>
	</section>

	<?php mysqli_close($conexao); ?>

</body>

</html>
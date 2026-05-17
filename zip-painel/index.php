<?php
include_once "session.php";

$idUsuarioSessao =  $_SESSION["idu"];


include_once "../conecta.php";
$sql = "SELECT id,nome,email FROM tz_usuario WHERE id=$idUsuarioSessao AND tipo=2";
$cons = $conexao->query($sql) or die($conexao->error);
$total = mysqli_num_rows($cons);
if ($total < 1) {
	echo "<script>window.location.href='logout.php';</script>";
	exit();
}


$sql = "SELECT tzc.*,tzp.titulo,tzp.tipo,tzp.cotaUrl,
tzu.id AS idUsuario, tzu.cpf AS cpf_usuario, tzp.preco AS preco
	FROM tz_contrato AS tzc, tz_plano AS tzp, tz_usuario AS tzu, tz_pagamento AS tzpg
	WHERE tzu.id=$idUsuarioSessao
	AND tzc.cpfUsuario=tzu.cpf
	AND tzc.IdPlano = tzp.id
	AND tzc.idPlano=tzp.id ORDER BY tzc.id DESC LIMIT 1";
$cons = $conexao->query($sql) or die($conexao->error);
while ($row = $cons->fetch_array()) {
	$idContrato		= 	$row['id'];
	$statusContrato =	$row['status'];
	$idPlanoContrato =	$row['idPlano'];
	$dataPagamentoContrato	=	$row['dataPagamento'];
	$dataFimCiclo	=	$row['dataFinal'];
	$dataAdesaoContrato	=	$row['dataCadastro'];
	$cotaUrlPlano	=	$row['cotaUrl'];
	$tituloPlano	=	$row['titulo'];
	$precoPlano	=	$row['preco'];
	$tipoPlano	=	$row['tipo'];
	$cpfUsuario	=	$row['cpf_usuario'];
}


if ($statusContrato == 0) {
	$statusPagamento = "<span class='tagInativo'>Pendente</span>";
	$statusContratoLabel = "<span class='tagInativo'>Inativo</span>";
} elseif ($statusContrato == 1) {
	$statusPagamento = "<span class='tagAtivo'>Confirmado</span>";
	$statusContratoLabel = "<span class='tagAtivo'>Ativo</span>";
}


if ($dataPagamentoContrato != 0) {
	$cicliInicio = substr($dataPagamentoContrato, 0, 10);
	$diaPagamento = $cicliInicio[0] . $cicliInicio[1];
	$mesPagamento = $cicliInicio[3] . $cicliInicio[4];
	$anoPagamento =  substr($dataPagamentoContrato, 6, 4);
	$cicloFim = $diaPagamento . "/" . $mesPagamento . "/" . ($anoPagamento + 1);
} else {
	$cicliInicio = "...";
	$cicloFim = "...";
}


if ($tipoPlano == 'A') {
	$tipoPlanoLabel = "Anual";
} else {
	$tipoPlanoLabel = "Semestral";
}


$sql = "SELECT COUNT(*) AS totalUrl FROM tz_url_criada WHERE idUsuario=$idUsuarioSessao AND status=2";
$cons = $conexao->query($sql) or die($conexao->error);
while ($row = $cons->fetch_array()) {
	$total_url	= $row['totalUrl'];
}
//exit();	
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
	<?php include_once "pagamento_pendente.php"; ?>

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

		<section class="col1">
			<div class="col3" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-plano.png" class="icon-dash" border="0" />
						<strong>Produto</strong>
					</div>
					<strong>Adesão:</strong> <?php echo $dataAdesaoContrato; ?><br />
					<strong>Plano contratado:</strong> <?php echo $tituloPlano . " (" . $tipoPlanoLabel . ")"; ?><br />
					<strong>Preço: </strong>R$ <?php echo $precoPlano; ?>
				</span>
			</div>

			<div class="col3" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-uso.png" class="icon-dash" border="0" />
						<strong>Uso</strong>
					</div>
					<strong>Início do ciclo:</strong> <?php echo $cicliInicio; ?><br />
					<strong>Fim do ciclo:</strong> <?php echo $dataFimCiclo //$cicloFim; 
																					?><br />
					<strong>Cota de Links:</strong> <?php echo $total_url . " de " . $cotaUrlPlano; ?>
				</span>
			</div>

			<div class="col3" style="min-height:141px;border-radius:5px;">
				<span class="textoSimples" style="padding:12px;float:left;">
					<div class="box-dash">
						<img src="imgs/icone-financeiro.png" class="icon-dash" border="0" />
						<strong>Financeiro</strong>
					</div>
					<strong>Status do Plano:</strong> <?php echo $statusContratoLabel; ?><br />
					<strong>Status do Pagamento:</strong> <?php echo $statusPagamento; ?><br />
					<strong>Data do pagamento: </strong><?php echo $dataPagamentoContrato; ?>
				</span>
			</div>
		</section>


		<section class="fio-full">
			<div onclick="boxEncurtador(1);" id="listaurl" class="abaOn">URLs criadas</div>
			<div onclick="boxEncurtador(2);" id="criaurl" class="abaOff">Encurtar URL</div>
		</section>



		<section id="sessao-busca" class="col1">
			<?php include_once "i_busca.php"; ?>
		</section>



		<section class="col1" style="display:none;" id="sessao-encutador">
			<?php
			// verifica notificao
			$sql = "SELECT * FROM tz_notificacao WHERE idUsuario=$idUsuarioSessao AND status=1 ";
			$cons = $conexao->query($sql) or die($conexao->error);
			$totalNotificacao = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$idNotificacao	=	$row['id'];
				$mensagem	=	$row['mensagem'];

				if ($totalNotificacao > 0) {
					echo "<div class='boxAlertaNotificacao'>";
					echo "<div style='float:left;text-align:left;'>
					<i class='fa fa-info-circle iconeAviso' aria-hidden='true'></i> <span style='color:red;'>Aviso</span><p style='margin-right:15px;'>$mensagem</p></div>";
					echo "<button class='button-padao' onclick=\"window.location.href='aceita_notificacao.php?n=$idNotificacao'\">Ciente</button>";
					echo "</div>";
				}
			}

			if ($totalNotificacao === 0) {
				include_once "i_encurtador.php";
			}


			?>
		</section>


	</section>



	<section class="fio-full"></section>


	<section id="boxFull" class="boxFooterTexto">
		Copyright © 2024 - Zipath - Encurtador de URL - Todos os direitos reservados
		<br />
		<a href="index.php" class="alink">Home</a> - <a href="#" class="alink">Contato</a> - <a href="#" class="alink">Inspecionar URL</a>
	</section>



	<script>
		function boxEncurtador(v) {
			if (v == 1) {
				document.getElementById('sessao-busca').style.display = "block";
				document.getElementById('sessao-encutador').style.display = "none";
				document.getElementById('listaurl').className = "abaOn";
				document.getElementById('criaurl').className = "abaOff";
			} else {
				document.getElementById('sessao-busca').style.display = "none";
				document.getElementById('sessao-encutador').style.display = "block";
				document.getElementById('listaurl').className = "abaOff";
				document.getElementById('criaurl').className = "abaOn";
			}

		}
	</script>

	<script>
		function copyToClipboard(text) {
			window.prompt("Copie para área de transferência: Ctrl+C e tecle Enter", text);
		}
	</script>

</body>

</html>
<?php
include_once "session.php";
$idUsuarioSessao =  $_SESSION["idu"];
include_once "../conecta.php";

$nomeu = $_SESSION["nomeu"];
$primeiroNome = explode(" ", $nomeu);
$primeiroNome[0];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
	<title>Zipath!</title>
	<meta charset="utf-8" />
	<link rel="stylesheet" href="css/zipath.css" />
	<meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport" />
	<script type="text/javascript" src="js/valida-url.js"></script>
	<link rel="preconnect" href="https://fonts.gstatic.com" />
	<link href="https://fonts.googleapis.com/css2?family=Varela+Round&display=swap" rel="stylesheet" />
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.4.2/css/all.css" integrity="sha384-/rXc/GQVaYpyDdyxK+ecHPVYJSN9bmVFBvjA/9eOB+pb3F2w2N6fc5qB9Ew5yIns" crossorigin="anonymous" />
	<link rel="icon" type="image/png" href="imgs/favicon-32x32.png" sizes="32x32" />
	<link rel="icon" type="image/png" href="imgs/favicon-16x16.png" sizes="16x16" />
</head>


<body>

	<section id="boxFull" class="boxtopo">
		<div class="boxmenu" style="display:flex;align-items:center;height:30px;">
			<a href="index.php" class="menu">HOME</a> |
			<a href="logout.php" class="menu">SAIR</a>
		</div>
		<div class="boxmenu" style="display:flex;align-items:center;float:left">
			<img src="imgs/icone-user.png">
			<a href="view_user.php?idu=<?php echo $idUsuarioSessao; ?>" class="menu">Bem-vindo <?php echo $primeiroNome[0]; ?></a>
		</div>
	</section>



	<section id="container" style="margin-bottom:200px;">

		<section class="col1">
			<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
		</section>

		<section id="col1">

			<?php
			$urlbig = $_GET['bigurl'];
			$meudir = $_GET['meudir'];
			$idusuario = $_GET['idu'];
			$cpfusuario = $_GET['cpfu'];
			$idcontrato = $_GET['idcontrato'];


			if ((empty($urlbig)) || (empty($meudir)) || (empty($idusuario)) || (empty($cpfusuario)) || (empty($idcontrato))) {
				echo "<script>window.location.href='logout.php'</script>";
				exit();
			} else {

				$http = strstr($urlbig, 'https');
				if (empty($http)) {
					echo "<span class='boxAlertaErro' style='margin-bottom: 20px;'>
							A sua URL é inválida. É necessária a existencia do protocolo <strong>https</strong>.
							</span>";
					echo "<section class='col1'><i onclick=\"window.location.href='index.php'\" class='btnVoltar fa fa-regular fa-arrow-left'></i></section>";
					exit();
				}


				$zip = (strpos($meudir, 'zip') !== false);
				if ($zip) {
					echo "<span class='boxAlertaErro'>
							Erro! O nome escolhido já está em uso.
							</span>";
					echo "<section class='col1'><i onclick=\"window.location.href='index.php'\" class='btnVoltar fa fa-regular fa-arrow-left'></i></section>";
					exit();
				}


				$igual = (strpos($meudir, '=') !== false);
				if ($igual) {
					echo "<script>window.location.href='logout.php'</script>";
					exit();
				}


				$meudir = str_replace(' ', '', $meudir);
				$meudir = strtolower($meudir);
				$tamNome = strlen($meudir);


				echo verificaStatusDoContrato($cpfusuario, $idcontrato, $urlbig, $meudir, $idUsuarioSessao);


				if ($tamNome < 5) {
					echo "<script>alert('Erro! O nome do seu link é muito curto.');</script>";
					echo "<script>history.back();</script>";
					exit();
				}





				// evita caractres especiais no nome da URL
				$string = $meudir;
				$elementos  = ['*', '-', '/', '.', '=', '+', '@', '!', '#', '^', '|', '?', '%', '&', '(', ')', '[', ']', '{', '}', '~', ':', ';', 'ª', 'º', 'ç', '<', '>'];
				$tam = count($elementos);
				for ($i = 0; $i < $tam; $i++) {
					$pos = strripos($string, $elementos[$i]);
					if (!empty($pos)) {
						//echo "achou na posição ".$pos;
						echo "<script>alert('Erro!Não use caracteres especiais.')</script>";
						echo "<script>window.location.href='index.php'</script>";
						exit();
					}
				}
			}

			exit();


			function verificaStatusDoContrato($cpf, $idcontrato, $urlbig, $meudir, $idUsuario)
			{

				//echo $cpf;
				//echo "--";
				//echo $idcontrato;

				include "../conecta.php";
				$sql = "SELECT id,idPlano,status,dataPagamento 
						FROM tz_contrato 
						WHERE id='$idcontrato' 
						AND cpfUsuario ='$cpf'
						AND status = 0";
				$cons = $conexao->query($sql) or die($conexao->error);
				$totalResultado = mysqli_num_rows($cons);

				if ($totalResultado > 0) {
					echo "<span class='textoSimples'>
							Nº do contrato: $idcontrato<br />
							Status do Plano: <span style='color:red'>Pendente ou Expirado</span><br />
							Status do Pagamento: <span style='color:red'>Pendente</span>
							</span>";

					echo "<span class='boxAlertaErro' style='margin-bottom: 20px;'>
							<i class='fa fa-ban' aria-hidden='true'></i> &nbsp;Erro! Efetue o pagamento ou aguarde o mesmo ser confirmado.
							</span>";

					echo "<section class='col1'>
							<i onclick=\"window.location.href='index.php'\" class='btnVoltar fa fa-regular fa-arrow-left'></i>
							</section>";
					exit();
				} else {

					$sql = "SELECT * FROM tz_url_criada WHERE diretorio_nome ='$meudir'";
					$cons = $conexao->query($sql) or die($conexao->error);
					$totalreg = mysqli_num_rows($cons);
					while ($row = $cons->fetch_array()) {
						$id				= 	$row['id'];
						$data_criacao	=	$row['data_criacao'];
						$diretorio_nome	=	$row['diretorio_nome'];
						$url_original	=	$row['url_original'];
						$url_nova		=	$row['url_nova'];
						$status			=	$row['status'];
						$qtde_acessos	=	$row['qtde_acessos'];
					}
					if ($totalreg > 0) {
						echo "<script>alert('Erro! O nome escolhido já está em uso!');</script>";
						echo "<script>window.location.href='index.php'</script>";
						exit();
					} else {

						//FORMATAÇÕES ESTÁTICAS
						$titulo   = "Zipath!";
						//$conteudo = "<img src='https://www.zipath.net/zip-img/loadmov.gif' alt='loadingf'/> Carregando...";
						$conteudo = "Carregando...";

						$pastaRoot = "";

						// MONTA O HTML
						// \t é o tab, \n a quebra de linha
						$html  = "<html>\n";
						$html .= "\t<head>\n";
						$html .= "\t\t<title>" . htmlentities($titulo) . "</title>\n";
						$html .= "\t</head>\n";
						$html .= "\t<body onload='autosend();'>\n";
						$html .= "\t\t<div class='textSimples'>" . htmlentities($conteudo) . "</div>\n";
						$html .= "<form action='https://www.zipath.net/contador.php' method='POST' id='formz'>
								<input type='hidden' name='urlbig' value='$urlbig' />
								<input type='hidden' name='meudir' value='$meudir' />
								</form>	
								<script>	
								function autosend() {
								document.getElementById(\"formz\").submit();
								}	
								</script>\n";
						$html .= "\t</body>\n";
						$html .= "</html>\n";


						// CRIA O ARQUIVO	
						$myfile =  "index.html";
						file_put_contents($myfile, $html);


						//CRIA O DIRETÓRIO
						$mydir = "../" . $meudir . "/";
						mkdir($mydir, 0777);


						// FAZ A COPIA DO ARQUIVO PARA O DIR FINAL
						if (copy($pastaRoot . $myfile, $mydir . $myfile)) {
							//echo "Arquivo copiado com Sucesso.";
							echo "";
						} else {
							echo "Erro ao copiar arquivo.";
						}


						date_default_timezone_set('America/Sao_Paulo');
						$dateAtual = date('d/m/Y H:i');
						//FORMATA NOVA URL
						$labelnewurl = "https://www.zipath.net/" . $meudir;

						// GRAVA DO BANCO
						$sql = "INSERT INTO tz_url_criada (
								data_criacao,
								diretorio_nome,
								url_original,
								url_nova,
								status,
								qtde_acessos,
								idusuario
								)
								VALUES (
								'$dateAtual',
								'$meudir',
								'$urlbig',
								'$labelnewurl',
								'2',
								'0',
								'$idUsuario'
								)";
						$conf = $conexao->query($sql) or die($conexao->error);


						if ($conf) {

							// APAGA ARQUIVO DEPOIS DA CÓPIA
							unlink($myfile);

							// VOLTA PRA HOME
							echo "<script>window.location.href='index.php?url=https://www.zipath.net/$meudir'</script>";
						}
					}
				}
			}


			?>

		</section>

		<section class="col1">
			<i onclick="window.location.href='index.php'" class="btnVoltar fa fa-regular fa-arrow-left"></i>
			<a class="btnExcluirReg" href=""><i class="fa fa-cog btnEdita' aria-hidden='true"></i> Editar registro</a>
			<a class="btnExcluirReg" href=""><i class="fa fa-times" aria-hidden="true"></i> Apagar registro</a>
		</section>

	</section>



	<section id="boxFull" class="boxFooterTexto">
		Copyright © 2021 - Zipath - Encurtador de URL gratuito - Todos os direitos reservados
	</section>


</body>

</html>
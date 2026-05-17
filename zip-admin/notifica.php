<?php
	include_once "session.php";
	$idUsuarioSessao =  $_SESSION["idu"];
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<title>Zipath!</title>
        <meta charset="utf-8" />
		<link rel="stylesheet" href="css/zipath.css"/>
		<meta name="googlebot" content="noindex">
		<meta name="robots" content="noindex"/>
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
			
			<section class="col1">
				<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
			</section>	
			
			
			<section class="col1 textoSimples">
				<p class="tituloSimples">Notificar usuário</p>
			</section>	
			
			<section class="col1 textoSimples">
				<form action="notifica_usuario.php" method="POST">
					<label>Notificar usuário:</label>
					<div class="col1" style="margin-bottom:10px;">
						<input type="text" required placeholder="ID do usuário" class="campo-padrao" name="idusuario" />
					</div>
					<textarea required name="notificacao"  rows="5" class="textarea-g"></textarea>
					<input type="submit" value="Enviar" class="botao-padrao" />
				</form>


				<section class="fio-simples"></section>
				
				<section class="col1 textoSimples">
					<p class="textoSimples"><strong>Notificações enviadas</strong></p>
				</section>
				
				
				<?php
					include_once "../conecta.php";
					$sql = "SELECT * FROM tz_notificacao";
					$cons = $conexao->query($sql)or die($conexao->error);
					$totalNotificacao = mysqli_num_rows($cons);
					while($row = $cons->fetch_array()){
						$idnot		=	$row['id'];
						$mensagem	=	$row['mensagem'];
						$status		=	$row['status'];
						$idUsuario	=	$row['idUsuario'];
						$aceite		=	$row['aceite'];
						
						if($status==0){
							$statusLabel = "bt-status-off";
						}
						else{
							$statusLabel = "bt-status-on";
						}
						
						
						if($totalNotificacao!=0){
						
						echo "<span class='col1 box-notificacao textoSimples'>
						<span style='color:#999'>
						Notificação: $idnot<br /> 
						Usuário: $idUsuario<br /> 
						</span>
						$mensagem <br />
						<i class='textoSimples' style='color:#4b3bc2'>Aceite: $aceite</i>
						<div class='col1 nav-msg'>
						<i class='fas fa-trash-alt bt-deleta' aria-hidden='true' onclick=\"window.location='notificacao_deleta.php?idn=$idnot'\"></i>
						<i class='fa fa-check $statusLabel' onclick=\"window.location='notificacao_edita.php?idn=$idnot&status=$status'\" aria-hidden='true'></i>
						</div>
						</span>";
						}
	
					}
					
					if($totalNotificacao == 0){
						echo "<span class='boxAlertaNotificacao'>Não há notificações cadastradas.</span>";
					}

				?>
			</section>	
			
			<section class="box-nav-footer col1">
				<i onclick="window.location.href='index.php'" class="btnVoltar fa fa-regular fa-arrow-left"></i>
			</section>

		</section>	
		
		
		<section class="fio-full"></section>
		
		
		<section id="boxFull" class="boxFooterTexto">
			Copyright © 2024 - Zipath - Encurtador de URL  - Todos os direitos reservados
			<br />
			<a href="index.php" class="alink" >Home</a> - <a href="#" class="alink">Contato</a> - <a href="#" class="alink">Inspecionar URL</a> 
		</section>	
		
		


		
	</body>
</html>
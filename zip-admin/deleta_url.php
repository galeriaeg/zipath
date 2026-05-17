<?php
	include_once "session.php";
	
	$idurl =  $_GET["idurl"];
	$confirma =  $_GET["c"];
	
	
	if(!empty($idurl)){
		
		include_once "../conecta.php";
		$sql = "SELECT diretorio_nome FROM tz_url_criada WHERE id=$idurl";
		$cons = $conexao->query($sql)or die($conexao->error);
		$total = mysqli_num_rows($cons);
		while($row = $cons->fetch_array()){
			$diretorio_nome = $row['diretorio_nome'];
		}
	}
	else{
		echo "<script>window.location.href='logout.php';</script>";
		exit();
	}
	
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
				<img src="imgs/icone-user.png" class="iconeUsuario" />
				<a href="view_user.php?idu=<?php echo $idUsuarioSessao; ?>" class="menu">Bem-vindo <?php echo $_SESSION["nomeu"]; ?></a>
			</div>
		</section>
		
		
		
		<section id="container" style="margin-bottom:200px;">
			
			<section class="col1">
				<img src="imgs/logozipath.png" onclick="window.location.href='index.php'" border="0" class="logo" />
			</section>
			
			<section class="col1 textoSimples">
				<p class="tituloSimples">Excluir URL</p>
				<?php
					
					if($total>0){
						
						
						if($confirma==1){
							
							$sql = "DELETE FROM tz_url_criada WHERE id='$idurl'";
							$qry = mysqli_query($conexao,$sql);
							
							unlink("../".$diretorio_nome."/index.html");
							rmdir("../".$diretorio_nome);
							
							echo "<script>alert('Cadastro excluído!');</script>";
							echo "<script>window.location.href='index.php';</script>";
							exit();
							
						}
						else{
							
							echo "<span class='boxAlertaNotificacao'>";
							echo "Tem certeza que deseja excluir o registro <i>".$diretorio_nome."?</i>";
							echo "&nbsp;&nbsp;&nbsp;&nbsp;<a href='deleta_url.php?idurl=$idurl&c=1'>SIM</a>";
							echo "&nbsp;&nbsp;&nbsp;&nbsp;<a href='index.php'>NÃO</a>";
							echo "</span>";
							
						}
						
					}
					else{
						echo "<script>window.location.href='logout.php';</script>";
						exit();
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

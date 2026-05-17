<?php include_once "session.php";?>

<span class="col1 textoSimples">
	<i class="fa fa-info-circle iconeAviso" aria-hidden="true"></i> Cole o seu link longo no campo URL abaixo. Informe um nome que identificará melhor o seu link encurtado e em seguida, clique no botão Encurtar.
</span>

<section  class="boxEncurtador">
	
	<div id="step1">
		<form action="cadastra_url.php" name="formurl" onsubmit="return valida_url(this)" method="GET">
			<input type="text" name="bigurl" class="input-zipath inp-bigurl" onkeydown="limpa();" onclick="limpa();" placeholder="URL" />
			<input type="text" name="meudir" class="input-zipath inp-link" onkeydown="limpa();" onclick="limpa();" placeholder="Nome" />
			<input type="hidden" name="idu" value="<?php echo $idUsuarioSessao; ?>" />
			<input type="hidden" name="cpfu" value="<?php echo $cpfUsuario; ?>" />
			<input type="hidden" name="idcontrato" value="<?php echo $idContrato; ?>" />
			<input type="submit" class="boton-zipath" value="ENCURTAR" />
		</form>
		<div id="alert"></div>
	</div>
	
	<div id="step2">
		<?php
			if(empty($labelnewurl)){
				echo "";
			}
			else{
				echo "<span class='textoSimples alertaSucesso'>SUCESSO!</span>";
				echo "<a name='sucesso'></a>";
				echo "<input id=\"inputMyUlr\" name='viewnewurl' class='input-zipath inp-url-curta' type='text' value='$labelnewurl' />";	
				echo "<input type='submit' class='boton-copy' onclick=\"copiarTexto()\" value='COPIAR URL' />";
				echo "<div id='alertCopy'></div>";
				echo "<a href='https://www.zipath.net/home#sucesso' class='linka'>Limpar</a>";
			}
		?>		
	</div>
	
</section>
<section class="box-left">
	<h1>Relatório de clicks</h1>
	<p>
		Com o <strong>ZiPath</strong> você além de ter seu link curto e customizado
		ainda tem acesso a um relátório de clicks para acompanhar o número de acessos realizados
		em seu link. Informe no campo "Nome do Link" o nome dado ao seu link.
	</p>
</section>

<section class="box-right">
	<p>Entre com o nome do seu link:</p></br>
	<div class="box-relatorio">
		<input type="text" id="urlNome" name="urlNome" class="input-relatorio" placeholder="Nome do link" />
		<button onclick="relatorio();" class="boton-padrao">BUSCAR</button>
	</div>
</section>


<script src="zip-components/relatorio/relatorio.js"></script>

<?php
@$busca = $_GET['busca'];
if (!empty($busca))
	require_once "relatorioDetalhe.php";
?>
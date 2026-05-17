<?php
include_once "session.php";
@$chaveBusca = $_GET['chave'];
@$dataBusca = $_GET['data'];
?>



<section class="col1 topobusca">
	<span class="labelBusca">Busca por:</span>
	<form action="index.php" method="GET" onsubmit="return validaBusca(this);" name="formBusca">
		<input type="text" name="chave" id="chave" placeholder="Palavra chave" class="campo-padrao" />
		<img style="float:left;" src="imgs/ou.png" />
		<input type="text" name="data" id="data" maxlength="10" placeholder="Data" onkeypress="return somenteNumeros();" onkeyup="return addMaskData();" class="campo-padrao" />
		<input type="submit" value="Buscar" class="botao-padrao" />
		<?php
		if ($chaveBusca || $dataBusca) {
			echo "<button class='botao-neutro' onclick=\"window.location.href='index.php'\" id='btn-neutro'>Limpar</button>";
		}
		?>
	</form>
</section>

<div id="alertaBuscaVazia" style="display:none;" class="boxAlertaErro"></div>


<section class="col1">

	<table class="grid" border='0'>
		<tr>
			<th class='cel1'>ID</th>
			<th class='cel2'>Link</th>
			<th class='cel3'>Criação</th>
			<th class='cel4'>Ações</th>
		</tr>

		<?php

		if ((!empty($chaveBusca)) && (empty($dataBusca))) {

			$sql = "SELECT * FROM tz_url_criada 
				WHERE diretorio_nome LIKE '%$chaveBusca%' ";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$id_url	= $row['id'];
				$data_criacao_url = $row['data_criacao'];
				$nome_diretorio_url	= $row['diretorio_nome'];
				$url_nova	= $row['url_nova'];
				$qtde_acessos	= $row['qtde_acessos'];

				echo "<tbody id='corpoTabela'>";
				echo "<tr>
					<td>$id_url</td>
					<td><a href='$url_nova' target='_blank'><b>$url_nova</b></a></td>
					<td>$data_criacao_url</td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
					<a href='deleta_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>Palavra chave não localizada!</div>";
		} else if ((empty($chaveBusca)) && (!empty($dataBusca))) {
			$sql = "SELECT * FROM tz_url_criada 
				WHERE data_criacao LIKE '%$dataBusca%' ";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$id_url	= $row['id'];
				$data_criacao_url = $row['data_criacao'];
				$nome_diretorio_url	= $row['diretorio_nome'];
				$url_nova	= $row['url_nova'];
				$qtde_acessos	= $row['qtde_acessos'];

				echo "<tbody id='corpoTabela'>";
				echo "<tr>
					<td>$id_url</td>
					<td><a href='$url_nova' target='_blank'>$url_nova</a></td>
					<td><b>$data_criacao_url</b></td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
					<a href='deleta_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>Não há registros para a data informada!</div>";
		} else {

			$sql = "SELECT * FROM tz_url_criada WHERE status=2 LIMIT 10";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$id_url	= $row['id'];
				$data_criacao_url = $row['data_criacao'];
				$nome_diretorio_url	= $row['diretorio_nome'];
				$url_nova	= $row['url_nova'];
				$qtde_acessos	= $row['qtde_acessos'];

				echo "<tbody id='corpoTabela'>";
				echo "<tr>
					<td>$id_url</td>
					<td><a href='$url_nova' target='_blank'>$url_nova</a></td>
					<td>$data_criacao_url</td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
					<a href='deleta_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaNotificacao'>Não há URLs cadastradas!</div>";
		}

		?>

	</table>

	<div class='col1 box-nav-pag'>
		<button id="prev" onclick="mudarPagina(-1)">&#x25C4;</button>
		<span id="label">Página 1</span>
		<button id="next" onclick="mudarPagina(1)">&#x25BA;</button>
	</div>

</section>
</div>
<script src="js/paginacao.js"></script>
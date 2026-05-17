<?php
include_once "session.php";
@$chaveBusca = $_GET['chave'];
@$dataBusca = $_GET['data'];
@$urlzipath = $_GET['url'];
?>

<section class="col1 topobusca">
	<?php
	if (!empty($urlzipath)) {
		echo "<div class='boxAlertaSucesso flex'><i class='fa fa-solid fa-check'></i>&nbspEssa é sua URL encurtada:";
		echo "<input id='newurl' class='campourl' value='$urlzipath' /><button class='btncopy' onclick='copiaUrl();'>Copiar</button>";
		echo "</div>";
	}
	?>
	<span class="labelBusca">Busca por:</span>
	<form action="index.php" method="GET" onsubmit="return validaBusca(this);" name="formBusca">
		<input type="text" name="chave" id="chave" placeholder="Palavra chave" class="campo-padrao" />
		<img style="float:left;" src="imgs/ou.png" />
		<input type="text" name="data" id="data" maxlength="10" placeholder="Data" onkeypress="return somenteNumeros();" onkeyup="return addMaskData();" class="campo-padrao" />
		<input type="submit" value="Buscar" class="botao-padrao" />
	</form>
</section>

<div id="alertaBuscaVazia" style="display:none;" class="boxAlertaErro"></div>

<section class="col1">
	<table class="grid" border='0'>
		<thead>
			<tr>
				<th class='cel1'>ID</th>
				<th class='cel2'>Link</th>
				<th class='cel3'>Criação</th>
				<th class='cel4'>Nº Visitas</th>
				<th class='cel5'>Ações</th>
			</tr>
		</thead>

		<?php
		if ((!empty($chaveBusca)) && (empty($dataBusca))) {

			$sql = "SELECT * FROM tz_url_criada 
				WHERE diretorio_nome LIKE '%$chaveBusca%' 
				AND idUsuario=$idUsuarioSessao";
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
					<td><a href='$url_nova' target='_blank'><strong>$url_nova</strong></a></td>
					<td>$data_criacao_url</td>
					<td>$qtde_acessos</td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta'></i></a>
					<a href='exclude_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>Palavra chave não localizada!</div>";
		} else if ((empty($chaveBusca)) && (!empty($dataBusca))) {
			$sql = "SELECT * FROM tz_url_criada 
				WHERE data_criacao LIKE '%$dataBusca%' 
				AND idUsuario=$idUsuarioSessao";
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
					<td><strong>$data_criacao_url</strong></td>
					<td>$qtde_acessos</td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta'></i></a>
					<a href='exclude_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>Não há registros para a data informada!</div>";
		} else {

			$sql = "SELECT * FROM tz_url_criada WHERE idUsuario=$idUsuarioSessao AND status=2";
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
					<td>$qtde_acessos</td>
					<td>
					<a href='view_url.php?url=$id_url'><i class='fa fa-search bt-consulta'></i></a>
					<a href='exclude_url.php?idurl=$id_url&c=0'><i class='fas fa-trash-alt bt-deleta'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaNotificacao'>Não há URLs cadastradas!</div>";
		}
		?>
	</table>
</section>

<div class='col1 box-nav-pag'>
	<button id="prev" onclick="mudarPagina(-1)">&#x25C4;</button>
	<span id="label">Página 1</span>
	<button id="next" onclick="mudarPagina(1)">&#x25BA;</button>
</div>

<script src="js/paginacao.js"></script>

<script>
	let copiaUrl = () => {
		const inputTest = document.querySelector("#newurl");
		inputTest.select();
		let x = document.execCommand('copy');
		alert('URL copiada!');
	};
</script>

<!-- script>
	const linhasPorPagina = 6;
	let paginaAtual = 0;
	const linhas = document.querySelectorAll('#corpoTabela tr');

	function renderizar() {
		linhas.forEach((tr, index) => {
			const inicio = paginaAtual * linhasPorPagina;
			const fim = inicio + linhasPorPagina;
			tr.style.display = (index >= inicio && index < fim) ? '' : 'none';
		});
		document.getElementById('label').innerText = `Página ${paginaAtual + 1}`;
		document.getElementById('prev').disabled = paginaAtual === 0;
		document.getElementById('next').disabled = (paginaAtual + 1) * linhasPorPagina >= linhas.length;
	}

	function mudarPagina(dir) {
		paginaAtual += dir;
		renderizar();
	}
	renderizar(); // Inicializa
</script-->
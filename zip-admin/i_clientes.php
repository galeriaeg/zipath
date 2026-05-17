<?php
include_once "session.php";
@$cpf = $_GET['cpf'];
@$status = $_GET['status'];
@$statusplano = $_GET['statusplano'];
?>


<section class="col1 topobusca">
	<span class="labelBusca">Busca por:</span>
	<form action="index.php" method="GET" onsubmit="return validaBusca(this);" name="formBusca">
		<input type="text" name="cpf" id="cpf" maxlength="11" placeholder="CPF" onkeypress="return somenteNumeros();" class="campo-padrao" />
		<input type="submit" value="Buscar" class="botao-padrao" />
	</form>
	<input type="submit" value="&raquo; Validados" onclick="window.location.href='index.php?status=1'" class="botao-padrao" style="margin-left:30px" />
	<input type="submit" value="&raquo; Ativos" onclick="window.location.href='index.php?statusplano=1'" class="botao-padrao" style="margin-left:30px" />
	<?php
	if ($cpf) {
		echo "<button class='botao-neutro' onclick=\"window.location.href='index.php'\" id='btn-neutro'>Limpar</button>";
	}
	?>
</section>


<section class="col1">

	<table class="grid" border='0'>
		<tr>
			<th class='cel1'>ID</th>
			<th class='cel2'>Nome</th>
			<th class='cel3 esconde'>CPF</th>
			<th class='cel4'>Ações</th>
		</tr>

		<?php

		if (!empty($cpf)) {
			$sql = "SELECT * FROM tz_usuario 
				WHERE cpf LIKE '%$cpf%' AND tipo=2 ";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$idu	= $row['id'];
				$nomeu = $row['nome'];
				$cpfu	= $row['cpf'];
				echo "<tbody id='corpoTabelaCliente'>";
				echo "<tr>
					<td>$idu</td>
					<td>$nomeu</td>
					<td class='esconde'><strong>$cpfu</strong></td>
					<td>
						<a href='view_cliente.php?idu=$idu'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
						<a href='#'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
					</td>
					</tr>";
				echo "</tbody>";
			}

			if ($total < 1)
				echo "<div class='boxAlertaErro'>O CPF informado não foi localizado!</div>";
		} else if (!empty($status == 1)) {
			$sql = "SELECT * FROM tz_usuario 
					WHERE status=1 AND tipo=2 AND validado='V'";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$idu	= $row['id'];
				$nomeu = $row['nome'];
				$cpfu	= $row['cpf'];

				echo "<tbody id='corpoTabelaCliente'>";
				echo "<tr>
						<td>$idu</td>
						<td><i class='fa fa-check' style='color:#2ec003;'></i> $nomeu</td>
						<td class='esconde'>$cpfu</td>
						<td>
						<a href='view_cliente.php?idu=$idu'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
						<a href='#'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
						</td>
						</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>O CPF informado não foi localizado!</div>";
		} else if (!empty($statusplano == 1)) {
			$sql = "SELECT tzu.id, tzu.nome, tzu.email,tzu.cpf, tzc.idPlano,tzc.status,tzc.dataPagamento 
					FROM tz_usuario AS tzu,tz_contrato AS tzc
					WHERE tzu.status=1 AND tzu.tipo=2 
					AND tzu.validado='V'
					AND tzu.cpf = tzc.cpfUsuario
					AND tzc.status=1";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$idu	= $row['id'];
				$nomeu = $row['nome'];
				$cpfu	= $row['cpf'];
				$idu	= $row['id'];

				echo "<tbody id='corpoTabelaCliente'>";
				echo "<tr>
						<td>$idu</td>
						<td><i class='far fa-credit-card' style='color:#01b301'></i>  $nomeu</td>
						<td class='esconde'>$cpfu</td>
						<td>
						<a href='view_cliente.php?idu=$idu'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
						<a href='#'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
						</td>
						</tr>";
				echo "</tbody>";
			}
			if ($total < 1)
				echo "<div class='boxAlertaErro'>O CPF informado não foi localizado!</div>";
		} else {

			$sql = "SELECT * FROM tz_usuario WHERE tipo=2 LIMIT 10";
			$cons = $conexao->query($sql) or die($conexao->error);
			$total = mysqli_num_rows($cons);
			while ($row = $cons->fetch_array()) {
				$idu	= $row['id'];
				$nomeu = $row['nome'];
				$cpfu	= $row['cpf'];

				echo "<tbody id='corpoTabela'>";
				echo "<tr>
						<td>$idu</td>
						<td>$nomeu</td>
						<td class='esconde'>$cpfu</td>
						<td>
						<a href='view_cliente.php?idu=$idu'><i class='fa fa-search bt-consulta' aria-hidden='true'></i></a>
						<a href='#'><i class='fas fa-trash-alt bt-deleta' aria-hidden='true'></i></a>
						</td>
						</tr>";
				echo "</tbody>";
			}

			if ($total < 1)
				echo "<div class='boxAlertaNotificacao'>Não há URLs cadastradas!</div>";
		}
		?>
	</table>

	<!-- div class='col1 box-nav-pag'>
		<button id="prevCliente" onclick="mudarPaginaCliente(-1)">&#x25C4;</button>
		<span id="label">Página 1</span>
		<button id="nextCliente" onclick="mudarPaginaCliente(1)">&#x25BA;</button>
	</div-->

</section>

<!-- script src="js/paginacaoCliente.js"></script-->
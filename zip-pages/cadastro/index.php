<link rel="stylesheet" href="zip-pages/cadastro/cadastro.css" />

<section class="box-contentcenter">

	<section>
		<img src="zip-img/logozipath.png" onclick="window.location.href='home'" border="0" class="logo-p" />
	</section>

	<h1>Cadastre-se</h1>

	<p>
		<span class="textoSimples">Realize seu cadastro ou faça <a href="login">login no Zipath.</a></span><br /><br />
	</p>

	<div class="col1">

		<div class="box-input">
			<label for="nome">Nome:</label>
			<input type="text" id="nome" name="nome" class="input-padrao" />
		</div>

		<div class="box-input">
			<label for="email">Email:</label>
			<input type="email" id="email" name="email" class="input-padrao" />
		</div>

		<div class="box-input">
			<label for="cpf">CPF:</label>
			<input type="text" id="cpf" name="cpf" maxlength="11" class="input-padrao" onkeyup="javascript:somenteNumero(this);" onblur="return verificarCPF(this.value)">
		</div>

		<div class="box-input" style="display:flow-root;">
			<label for="senha">Senha:</label>
			<input type="password" id="senha" name="senha" maxlength="12" class="input-padrao" />
			<img src="zip-img/icon-senha-off.svg" data-name="show" alt="icone esconde senha" onclick="mostraEscondeSenha(this);" class="icon-olho">
		</div>

		<div class="col1 container-planos">
			<?php
			include_once "conecta.php";
			$sql = "SELECT * FROM tz_plano";
			$cons = $conexao->query($sql) or die($conexao->error);
			while ($row = $cons->fetch_array()) {
				$id		= 	$row['id'];
				$titulo	=	$row['titulo'];
				$preco	=	$row['preco'];
				$descricao	=	$row['descricao'];
				$tipo	=	$row['tipo'];

				//$descricao = utf8_encode($descricao);
				$precoReal = number_format($preco, 2, ',', '.');

				if ($tipo == 'S') {
					$tipolabel = "Semestral";
					echo "
									<div id='boxPlanoConn' class='box-plano box-plano-inativo'>
									<strong class='titulo-plano'>$titulo 
									<input type='radio' class='radio-plano' name='plano' value='S' onclick='setaPlano(this.value);' />
									</strong>
									<strong>R$ $precoReal</strong>
									<br />- $tipolabel<br />
									$descricao
									</div>							
									";
				} else {
					$tipolabel = "Anual";
					echo "
									<div id='boxPlanoMaxx' class='box-plano box-plano-ativo'>
									<strong class='titulo-plano'>$titulo 
									<input type='radio' class='radio-plano' checked name='plano' value='A' onclick='setaPlano(this.value);' />
									</strong>
									<strong>R$ $precoReal</strong>	
									<br />- $tipolabel<br />
									$descricao
									</div>							
									";
				}
			}
			?>
		</div>
		<input type="hidden" name="planoSelecionado" readonly id="planoSelecionado" value="A" />
		<button onclick="cadastrarUsuario(event);" class="boton-padrao">Cadastrar</button>
	</div>
</section>

<script src="zip-pages/cadastro/cadastro.js"></script>
<script src="zip-pages/cadastro/validarCpf.js"></script>
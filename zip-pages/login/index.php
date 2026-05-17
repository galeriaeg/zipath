<link rel="stylesheet" href="zip-pages/login/login.css" />
<script>
	confirmaCadastro();
</script>

<section class="box-contentcenter">

	<section>
		<img src="zip-img/logozipath.png" onclick="window.location.href='home'" border="0" class="logo-p" />
	</section>

	<h1>Login</h1>

	<p>
		Faça o login ou <a href="cadastro">crie uma conta</a><br /><br />
	</p>

	<section>
		<div class="box-input">
			<label for="email">Email:</label>
			<input type="email" id="email" name="login" class="input-padrao" />
		</div>

		<div class="box-input" style="display:flow-root;">
			<label for="senha">Senha:</label>
			<input type="password" id="senha" name="senha" class="input-padrao" />
			<img src="zip-img/icon-senha-off.svg" data-name="show" alt="icone esconde senha" onclick="mostraEscondeSenha(this);" class="icon-olho" />
		</div>

		<div class="box-input">
			<p>
				<a href="recuperar_senha.php">Esqueci minha senha!</a>
			</p>
		</div>

		<div class="box-input">
			<button type="button" onclick="aut(event);" class="boton-padrao">Entrar</button>
		</div>

	</section>
</section>
<script src="zip-pages/login/aut.js"></script>
<script src="zip-pages/login/login.js"></script>
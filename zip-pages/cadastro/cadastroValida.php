<link rel="stylesheet" href="zip-pages/cadastro/cadastro.css" />

<section class="box-contentcenter">

	<section>
		<img src="zip-img/logozipath.png" onclick="window.location.href='home'" border="0" class="logo-p" />
	</section>

	<p>
		<img src="zip-img/icon-sucesso.png" class="icone-sucesso" alt="icone sucesso" />
	</p>

	<h1>Ótimo! Estamos quase lá.</h1>

	<p>
		<strong>Seu cadastro foi realizado com sucesso.</strong>
		Para finalizar o processo, informe o token de validação enviado para o seu e-mail.
	</p>

	<br />

	
	<div class="box-input">
		<label for="email">Token:</label>
		<input type="text" name="token" id="token" class="input-padrao" placeholder="Token de validação" />
	</div>
	<div class="box-input">
		<button onclick="validaCadastro(event);" class="boton-padrao">Enviar</button>
	</div>

	<br /><br />

	<p>
		<a href="login">Fazer Login</a>
	</p>

</section>
<script src="zip-pages/cadastro/cadastroValida.js"></script>
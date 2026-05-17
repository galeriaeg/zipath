<?php
require_once "conecta.php";
$hash = $_GET['i'] ?? '';
$email = $_GET['email'] ?? '';
if (strlen($hash) != 8) {
	echo "<script>window.location.href='login';</script>";
	exit();
} else {
	$sql = "SELECT id_usuario 
	FROM tz_token 
	WHERE hash_url='$hash'  
	LIMIT 1 ";
	$res = mysqli_query($conexao, $sql);
	if (mysqli_num_rows($res) < 1) {
		echo "<script>window.location.href='login';</script>";
		exit();
	}
}
?>

<link rel="stylesheet" href="zip-pages/token/token.css" />
<section class="box-contentcenter">

	<section>
		<img src="zip-img/logozipath.png" onclick="window.location.href='home'" border="0" class="logo-p" />
	</section>

	<h1>Autenticação</h1>

	<p>
		Informe abaixo o código que você recebeu por email:<br /><br />
	</p>

	<section>
		<div class="box-input">
			<label for="token">Código:</label>
			<input type="text" id="token" name="token" maxlength="6" onkeyup="javascript:somente_numero(this);" class="input-padrao" />
			<input type="hidden" id="email" name="email" value="<?php echo $email; ?>" />
		</div>
		<div class="box-input al">
			<button type="submit" onclick="validaToken(event);" class="boton-padrao">Enviar</button>
			<p><a href="login">Fazer Login</a></p>
		</div>
	</section>

</section>
<script src="zip-pages/token/token.js"></script>
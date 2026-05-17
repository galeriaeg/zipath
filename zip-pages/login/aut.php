<?php
require_once __DIR__ . '/../../conecta.php';

date_default_timezone_set('America/Sao_Paulo');
$hoje =  date('d/m/Y H:i');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$login = $_POST['email'] ?? '';
	$senha = $_POST['senha'] ?? '';

	$senha = sha1($senha);

	$sql = "SELECT id, nome, email, tipo 
	FROM tz_usuario 
	WHERE email='$login' 
	AND senha='$senha' 
	AND status=1 
	LIMIT 1 ";
	$res = mysqli_query($conexao, $sql);
	if (mysqli_num_rows($res) > 0) {
		$usuario = mysqli_fetch_assoc($res);
		if ($usuario) {
			$idUsuario    =   $usuario['id'];
			//gera Token de acesso
			$token = rand(111111, 999999);
			//gera hash para URL
			$hash = rand(111111, 999999);
			$hash = base64_encode($hash);
			// verifica se token ja existe
			$sql = "SELECT cod_token
					FROM tz_token WHERE cod_token='$token' OR id_usuario='$idUsuario' ";
			$res = mysqli_query($conexao, $sql);
			// se token não existir faz o insert
			if (mysqli_num_rows($res) < 1) {
				$sql = "INSERT INTO tz_token (id_usuario,email_usuario,data_hora,cod_token,hash_url,invalido)
							VALUES ('$idUsuario','$login','$hoje','$token','$hash','NAO')";
				$conf = $conexao->query($sql) or die($conexao->error);
				//envia email com token + link com hash
				//include_once "token_email.php";
				echo json_encode(['status' => 'true', 'hash' => $hash, 'email' => $login]);
				exit();
			} else {
				//se existir, limpa registros perdidos
				$sql = "DELETE FROM tz_token where id_usuario='$idUsuario' ";
				$qry = mysqli_query($conexao, $sql);
				exit();
			}
		}
	} else {
		echo "false"; // retorna erro para o JS tratar
		exit();
	}
}
mysqli_close($conexao);

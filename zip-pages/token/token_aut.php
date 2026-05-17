<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../conecta.php';

$mytoken = $_GET['token'] ?? '';
$myemail = $_GET['email'] ?? '';

$valido = false;

if ((!empty($mytoken)) && (!empty($myemail))) {
	$sql = "SELECT cod_token FROM tz_token WHERE cod_token = '$mytoken'";
	$res = mysqli_query($conexao, $sql);
	if (mysqli_num_rows($res) > 0) {
		//token correto:
		$valido = true;
	} else {
		//token incorreto:
		$qtde = 0;
		// captura a qtde atual da tz_acesso
		//$sql = "SELECT qtde,invalido FROM tz_acesso WHERE login = '$myemail' AND invalido='NAO'";
		"SELECT a.qtde,a.invalido, t.cod_token 
		FROM tz_acesso AS a, tz_token AS t 
		WHERE a.login = '$myemail'
		AND a.login = t.email_usuario
		AND a.invalido='NAO'
  	AND t.cod_token <>'' ";
		$res = mysqli_query($conexao, $sql);

		if (mysqli_num_rows($res) > 0) {
			$dados = mysqli_fetch_assoc($res);
			$qtde = $dados['qtde'];
			$acessoInvalido = $dados['invalido'];
			$cod_token = $dados['cod_token'];
			if ($qtde < 3) {
				// Incrementa qtde
				$qtde++;
				$sql_update = "UPDATE tz_acesso SET qtde = $qtde, data_hora = NOW() WHERE login = '$myemail' ";
				mysqli_query($conexao, $sql_update);
			} else {
				$valido = false;
			}
		} else {
			// Se não existir registro de acesso 
			//mas existe o token, cria o primeiro registro com qtde 1
			if (!empty($cod_token)) {
				$sql_insert = "INSERT INTO tz_acesso (tipo, data_hora, login, qtde,invalido) 
												 VALUES ('TOKEN', NOW(), '$myemail', 1,'NAO')";
				mysqli_query($conexao, $sql_insert);
			} else {
				//se não existe o token
				$valido = false;
			}
		}

		// 4. apaga token (se chegou a 3 tentativas)
		if ($qtde == 3) {
			$res_user = mysqli_query($conexao, "SELECT id FROM tz_usuario WHERE email = '$myemail'");
			$id_usuario = (mysqli_num_rows($res_user) > 0) ? mysqli_fetch_assoc($res_user)['id'] : null;
			if ($id_usuario) {
				// invalida Acesso
				$sql_update = "UPDATE tz_acesso SET invalido = 'SIM' WHERE login = '$myemail'";
				mysqli_query($conexao, $sql_update);
				//apaga token
				$sql_delete = "DELETE FROM tz_token WHERE email_usuario = '$myemail'";
				mysqli_query($conexao, $sql_delete);
			}
			$valido = false;
			echo json_encode([
				'valid' => $valido,
				'message' => "Token expirado ou inválido. Faça Login novamente."
			]);
			exit();
		}
		$valido = false;
	}
}
echo json_encode(['valid' => $valido]);
mysqli_close($conexao);



// <?php
// header('Content-Type: application/json');
// $token = $_GET['token'] ?? '';
// $valido = false;
// if (!empty($token)) {
//     // Consulta no banco (exemplo com PDO)
//     $pdo = new PDO('mysql:host=localhost;dbname=seu_banco', 'usuario', 'senha');
//     $stmt = $pdo->prepare("SELECT id FROM tokens WHERE token = ? AND usado = 0");
//     $stmt->execute([$token]);
//     $valido = $stmt->rowCount() > 0;
// }
// echo json_encode(['valid' => $valido]);
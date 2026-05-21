<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../conecta.php';

date_default_timezone_set('America/Sao_Paulo');
$hoje =  date('d/m/Y H:i');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	//$nome = $_POST['nome'] ?? '';
	$nome = mb_strtoupper(trim($_POST['nome'] ?? ''), 'UTF-8');
	$email = mb_strtolower(trim($_POST['email'] ?? ''), 'UTF-8');
	//$email = $_POST['email'] ?? '';
	$senha = $_POST['senha'] ?? '';
	$cpf = $_POST['cpf'] ?? '';
	$plano = $_POST['plano'] ?? '';

	if ((empty($nome)) ||
		(empty($email)) ||
		(empty($cpf)) ||
		(empty($senha)) ||
		(empty($plano))
	) {
		echo json_encode(["success" => false, "message" => "Todos os campos são obrigatórios."]);
		exit();
	} else {

		$senhaTamanho = strlen($senha);

		if (($senhaTamanho < 8) || ($senhaTamanho > 12)) {
			echo json_encode([
				"status" => false,
				"mensagem" => "Erro! Sua senha deve ter entre 8 e 12 caracteres."
			]);
			exit();
		}

		$sql = "SELECT * FROM tz_usuario WHERE email ='$email' OR cpf='$cpf' ";
		$cons = $conexao->query($sql) or die($conexao->error);
		$total = mysqli_num_rows($cons);
		if ($total > 0) {
			echo json_encode([
				"status" => false,
				"mensagem" => "Email ou CPF já cadastrado. Tente recuperar sua senha."
			]);
			exit();
		} else {
			$sql = "SELECT id FROM tz_plano WHERE tipo ='$plano'";
			$cons = $conexao->query($sql) or die($conexao->error);
			while ($row = mysqli_fetch_array($cons)) {
				$idPlano = $row['id'];
			}

			//cadastra novo contrato
			$sql = "INSERT INTO tz_contrato (
				idPlano,status,dataPagamento,dataCadastro,cpfUsuario
			)VALUES(
				'$idPlano',0,0,'$hoje','$cpf'
			)";
			$conf = $conexao->query($sql) or die($conexao->error);

			//cadastra novo usuario
			$senha = sha1($senha);
			$sql = "INSERT INTO tz_usuario (
				nome,email,senha,cpf,validado,tipo,status
			)VALUES(
			'$nome','$email','$senha','$cpf','F','2','0'
			)";
			$conf = $conexao->query($sql) or die($conexao->error);
			$ultimoIDUsuario = mysqli_insert_id($conexao);

			$ultimoIDUsuarioBase = base64_encode($ultimoIDUsuario);

			//envia email de validção ao usuário
			//include_once "cadastroEmailValida.php";

			echo json_encode([
				"status" => true,
				"mensagem" => "Cadastro realizado com sucesso! Valide sua conta através do email enviado para você."
			]);
			exit();
		}
	}
}


mysqli_close($conexao);

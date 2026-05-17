<?php
header('Content-Type: application/json');
// Limpa qualquer saída acidental (espaços ou warnings) para não quebrar o JSON

require_once __DIR__ . '/../../conecta.php';

date_default_timezone_set('America/Sao_Paulo');
$hoje =  date('d/m/Y H:i');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $token = $_POST['token'] ?? '';

  file_put_contents('debug.log', "TOKEN: $token | DATA: $hoje\n", FILE_APPEND);

  if (empty($token)) {
    echo json_encode([
      'sucesso' => false,
      'mensagem' => 'Token não preenchido.'
    ]);
    exit();
  } else {

    // se informou token consulta o token na base
    $sql = "SELECT * FROM tz_token WHERE cod_token ='$token' ";
    $cons = $conexao->query($sql) or die($conexao->error);
    $total = mysqli_num_rows($cons);
    if ($total > 0) {
      //ATUALIZA TOKEN
      $sql = "DELETE FROM tz_token WHERE cod_token = '$token'";
      $delete = mysqli_query($conexao, $sql);
      if ($delete > 0) {
        echo json_encode([
          'sucesso' => true,
          'mensagem' => 'Cadastro validado com sucesso! Faca seu login.',
          'token_detectado' => $token
        ]);
        exit();
      }
    } else {
      echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Token invalido ou expirado.',
        'token_detectado' => $token
      ]);
      exit();
    }
  }
}
mysqli_close($conexao);

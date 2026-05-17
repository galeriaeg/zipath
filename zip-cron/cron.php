<?php
date_default_timezone_set('America/Sao_Paulo');
mysqli_query($conexao, "SET time_zone = '-03:00'");


// 1. Caminho absoluto para evitar erros de diretório no Windows
$arquivo_log = __DIR__ . '/log_teste.txt';

// 2. Mensagem com data e hora
$mensagem = "Cron executado com sucesso em: " . date('d/m/Y H:i:s') . PHP_EOL;

// 3. Salva no arquivo (se não existir, ele cria)
file_put_contents($arquivo_log, $mensagem, FILE_APPEND);

// 4. Se quiser ver algo no terminal enquanto testa o .bat manualmente:
echo "Log gerado em: " . $arquivo_log;

// No final do seu script PHP
file_put_contents('log_cron.txt', date('Y-m-d H:i:s') . " - apagou registro - Executado com sucesso\n", FILE_APPEND);




// 1. Conexão com o banco (Use caminhos absolutos para o Cron)
include __DIR__ . '/conexao.php';
// 2. Query para apagar registros com mais de 10 minutos
// Tradução: "Delete de tz_token onde data_hora é MENOR que (agora - 10 minutos)"
$sql_delete_antigos = "DELETE FROM tz_token WHERE data_hora < DATE_SUB(NOW(), INTERVAL 10 MINUTE)";
if (mysqli_query($conexao, $sql_delete_antigos)) {
  $linhas_afetadas = mysqli_affected_rows($conexao);

  // 3. Log de controle (opcional, mas muito útil para o Cron)
  $msg = date('Y-m-d H:i:s') . " - Limpeza realizada. Tokens removidos: $linhas_afetadas" . PHP_EOL;
  file_put_contents(__DIR__ . '/log_limpeza.txt', $msg, FILE_APPEND);
} else {
  // Caso ocorra algum erro no banco
  $erro = date('Y-m-d H:i:s') . " - Erro na limpeza: " . mysqli_error($conexao) . PHP_EOL;
  file_put_contents(__DIR__ . '/log_erro.txt', $erro, FILE_APPEND);
}
// Fechar conexão
mysqli_close($conexao);

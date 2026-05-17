<?php
session_start();
require_once __DIR__ . '/../../conecta.php';

$mytoken = $_POST['token'] ?? '';

if (!empty($mytoken)) {
  $sql = "SELECT t.cod_token, t.id_usuario, u.nome, u.email, u.tipo 
        FROM tz_token t
        INNER JOIN tz_usuario u ON u.id = t.id_usuario
        WHERE t.cod_token = '$mytoken'";
  $res = mysqli_query($conexao, $sql);

  if (mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);

    $_SESSION["logado"] = true;
    $_SESSION['idu'] = $row['id_usuario'];
    $_SESSION['nomeu'] = $row['nome'];
    $_SESSION['emailu'] = $row['email'];
    $_SESSION['tipou'] = $row['tipo'];

    if ($_SESSION['tipou'] == 1) {
      echo "<script>window.location.href='../../zip-admin/index.php';</script>";
    } else {
      echo "<script>window.location.href='../../zip-painel/index.php';</script>";
    }
    exit();
  }
}

<?php
include_once "session.php";

include_once "../conecta.php";
$sql = "SELECT tc.idPlano, tc.status, tp.id, SUM(tp.preco) AS total
	FROM tz_contrato AS tc,tz_plano AS tp
	WHERE status=1 
	AND tc.idPlano = tp.id
	";
$cons = $conexao->query($sql) or die($conexao->error);
//$total = mysqli_num_rows($cons);
while ($row = $cons->fetch_array()) {
	$idPlano = $row['idPlano'];
	$totalBruto = $row['total'];
}
$taxaStripe = $totalBruto * 5.28 / 100;
$totalLiq = $totalBruto - $taxaStripe;

echo "<b style='color:#2ec003;'> R$ " . number_format($totalLiq, 2, ",", ".") . "</b>";

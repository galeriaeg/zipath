<?php
session_start();

if (isset($_SESSION['logado'])) {
	//echo "sessao ativa";
} else {
	echo "<script>window.location.href='../login.php?erro=true'</script>";
	exit();
}

<?php 
	include_once("session.php"); 
	$idUsuarioSessao =  $_SESSION["idu"];
	include_once "../conecta.php";
	
    $idplano = $_GET['idplano'];
    $result = $_GET['result'];
	
	date_default_timezone_set('America/Sao_Paulo');
	$hoje =  date('d/m/Y H:i');
	
   //exit();
	if(($result=='true') && (!empty($idplano))){
	
		$sql = "SELECT cpf FROM tz_usuario 
		WHERE id=$idUsuarioSessao LIMIT 1 ";
		$res = mysqli_query($conexao, $sql);
		while ($row = mysqli_fetch_array($res)) {
			$cpf	= 	$row['cpf'];
		}

		$sql = "UPDATE tz_contrato SET status=1, dataPagamento='$hoje'  WHERE cpfUsuario ='$cpf' ";
		$update = mysqli_query($conexao,$sql);
		//echo "Sucesso! Pagamento realizado.";
		echo "<script>this.location.href = 'index.php';</script>";
		exit();
		

		
	}
	else{
		echo "algo deu errado";
	}
	
?>

<!-- Meta Pixel Code -->
<!-- Ref. anuncio facebook ADS -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '1660670968034324');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=1660670968034324&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

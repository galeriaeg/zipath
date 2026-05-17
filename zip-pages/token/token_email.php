<?php
	
	$destinatatio	= $login;
    $destinoCopia = "galeriaeg@gmail.com";

	$message="
	<table width='600' border='0' style='padding:10px;margin:8px;border-collapse:0;'>
	<tr>
	<td><img width='150' src='https://www.zipath.net/zip-img/logozipath.png'/><br /><br /></td>
	</tr>
	<tr>
	<td style='height:30px;color:#FFF;background:#4b43c3;font:bold 18px calibri,verdana'>&nbsp;&nbsp;AUTENTICAÇÃO</td>
	</tr>
	<tr>
	<td style='height:40px;color:#555;font:normal 18px calibri,verdana'>
	<strong><br />Chegou seu código de confirmação do Zipath!<br /></strong>
	Para concluir o login na sua conta do Zipath!, digite este código de confirmação:
	
	<div style='padding:4px 10px;font:bold 20px arial;display:table'>$token</div>
	
	Não compartilhe esse código com ninguém. <br /><br />
	</td>
	</tr>
	<tr>
	<td style='height:30px;color:#555;background:#f5f5f5;font:normal 14px calibri,verdana;'>
	&nbsp;&nbsp;2024 &copy; Zipath  -	<a target='_blank' href'https://www.zipath.net/'>www.zipath.net/</a>
	</td>
	</tr>
	</table>";
	
	include "zip-phpMailerAutoload/PHPMailerAutoload.php";
	$msg = new PHPMailer();
	$msg->CharSet = "UTF-8";
	$msg->isSMTP(); 
	$msg->Host = 'mail.zipath.net'; 
	$msg->SMTPAuth = true; 
	$msg->SMTPSecure = 'tls';
	$msg->Username = 'contato@zipath.net'; 
	$msg->Password = 'ziP*Z23_#2'; 
	$msg->Port = 587; 
    $msg->setFrom('contato@zipath.net','Zipath!');
	$msg->SMTPAutoTLS = false;
    $msg->IsHTML(true);
	$msg->CharSet = 'UTF-8';
    $msg->Subject  = "Zipath | Autenticação";
	$msg->addReplyTo('contato@zipath.net', 'Zipath');
    $msg->AddAddress($destinatatio, $nomeUsuario); //destino
	$msg->AddCC($destinoCopia, 'Galeria'); // Copia
    $msg->Body = $message;
	
	$enviado = $msg->Send();
	
	// Limpo todos os registros de destinatários e arquivos 
	//$msg->ClearAllRecipients();
	
	if ($enviado){
		echo "<script>this.location='token.php';</script>";
		exit(); 
	}
	else {
		echo "Não foi possível enviar o e-mail.";
		echo "<b>Informações do erro:</b> " . $msg->ErrorInfo;
	}
?>


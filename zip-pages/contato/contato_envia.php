<!DOCTYPE html>
	<html lang="pt-br">
		<head>
			<title>Zipath!</title>
			<meta charset="utf-8" />
			<link rel="icon" type="image/png" href="zip-img/favicon-32x32.png" sizes="32x32" />
			<link rel="icon" type="image/png" href="zip-img/favicon-16x16.png" sizes="16x16" />
			<link rel="shortcut icon" href="imgs/favicon.png" />
			<!-- Global site tag (gtag.js) - Google Analytics -->
			<script async src="https://www.googletagmanager.com/gtag/js?id=G-HB8E9EDCF2"></script>
			<script>
			  window.dataLayer = window.dataLayer || [];
			  function gtag(){dataLayer.push(arguments);}
			  gtag('js', new Date());

			  gtag('config', 'G-HB8E9EDCF2');
			</script>
		</head>
		
		<body>

		<?php

		$nome = utf8_decode($_POST['nome']);
		$email = $_POST['email'];
		$texto= utf8_decode($_POST['mensagem']);
		$randCaptcha = $_POST['randCaptcha'];
		$meuCaptcha = $_POST['meuCaptcha'];
        
        
        // evitar link no corpo
        $pos_string = strpos($texto,"http");
        if($pos_string > 0){
        	echo "<script>location.href='https://www.zipath.net/contato';</script>";
    		exit();
        } 
    	
      
        $pos_string_www = strpos($texto,"www");
        if($pos_string_www > 0){
        	echo "<script>location.href='https://www.zipath.net/contato';</script>";
    		exit();
        }  
        
        
        $pos_string_mail = strpos($texto,"@");
        if($pos_string_mail > 0){
        	echo "<script>location.href='https://www.zipath.net/contato';</script>";
    		exit();
        } 
        // evitar link no corpo        


		if($randCaptcha <> $meuCaptcha){
			echo "<script>alert('Erro! Código verificador incoreto.')</script>";
			echo "<script>window.history.back();</script>";
            exit();
		}

          
        if( (empty($nome)) or (empty($email)) or (empty($texto)) ){
			echo "<script>window.location='contato'</script>";
          	exit();
		}


		$to	= 'contato@zipath.net';
		$subject = 'Zipath | Contato via site';
		$message="
		<table width='800' border='0' style='padding:10px;margin:8px;border-collapse:0;'>
			<tr>
				<td><img width='150' src='https://www.zipath.net/zip-img/logozipath.png'/><br /><br /></td>
			</tr>
			<tr>
				<td style='height:30px;color:#FFF;background:#4b43c3;font:bold 18px calibri,verdana'>&nbsp;&nbsp;CONTATO VIA SITE</td>
			</tr>
			<tr>
				<td style='height:40px;color:#555;font:normal 18px calibri,verdana'>
					<br />
					<b>Nome: </b> $nome<br />
					<b>E-mail: </b> $email<br />
					<b>Mensagem: </b><br />$texto
					<br /><br />
				</td>
			</tr>
			<tr>
				<td style='height:30px;color:#555;background:#f5f5f5;font:normal 14px calibri,verdana;'>
					&nbsp;&nbsp;2021 &copy; Zipath  -	<a target='_blank' href'https://www.zipath.net/'>www.zipath.net/</a>
				</td>
			</tr>
		</table>";

    
        // To send HTML mail, the Content-type header must be set
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=iso-8859-1';
        
        // Additional headers
        $headers[] = 'To:<contato@zipath.net>';
        $headers[] = 'From:<contato@zipath.net>';
        $headers[] = 'Reply-To:'.$email;
        //$headers[] = 'Cc: birthdayarchive@example.com';
        //$headers[] = 'Bcc: birthdaycheck@example.com';    
        
        $envio = mail($to, $subject, $message, implode("\r\n", $headers));



		if($envio){
			echo "<script>alert('Email enviado com sucesso!')</script>";
			echo "<script>window.location='contato'</script>";
		}
		else{
			echo "A mensagem não pode ser enviada";
		}        

		?>
		</body>
</html>

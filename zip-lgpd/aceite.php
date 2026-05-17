<?php
   
   @session_start();
   session_cache_expire();
   
   //pega IP do Usuario
   $ip_atual = $_SERVER["REMOTE_ADDR"];
   
   //recebe URL via Get
   $url= $_GET['u'];
   
   //exit();
   
   //guarda IP da sessão
   $_SESSION["ipUser"] = $ip_atual;

   date_default_timezone_set('America/Sao_Paulo');
   $today = date("d/m/Y H:i:s");

   // CRIA E GRAVA IP E DATA EM TEXTO
      //criamos o arquivo
      $arquivo = fopen('lgpd.txt','a');
      //verificamos se foi criado
      if ($arquivo == false) die('Não foi possível criar o arquivo.');
      //escrevemos no arquivo
      $texto = "$today - $ip_atual\r\n";
      fwrite($arquivo, $texto);
      //Fechamos o arquivo após escrever nele
      fclose($arquivo);   
   // CRIA E GRAVA IP E DATA EM TEXTO

   
   echo "<script>window.location.href='$url'</script>";

?>
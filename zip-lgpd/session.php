<?php
	session_cache_expire();

	if (session_id() == ""){
		session_start();
      }
	  
	@$ipUser =  $_SESSION['ipUser'];
	
	$url = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	
    if(empty($ipUser)){
        echo "
        <section class='box-lgpd'>
		<img src='zip-img/icon-cookies.png' class='icon-cookies' />
        <span class='textoSimples box-txt-cookies'>Usamos cookies para personalizar conteúdos e melhorar a sua experiência de acordo com a nossa <a href='LGPD/LGPD-Multprivate-1.0.pdf' target='_blank' style='color:#6e5aff;'>Politica de Privacidade</a>.
        Ao continuar navegando, você concorda com estas condições.</span>        
		<input type='submit' onclick='clica();' class='boton-lgpd' value='CONCORDO'>
        </section>"; 
    }

?>
<script>
	function clica(){
			window.location.href='zip-lgpd/aceite.php?u=<?php echo $url; ?>';
		}
</script>

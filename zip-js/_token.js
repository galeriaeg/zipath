function valida_token(formToken){
	
	if (formToken.token.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe o código!</div>";
		formToken.token.focus();
		return (false); 
	}
	
}

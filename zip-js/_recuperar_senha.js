function valida_cpf(formRecuperarSenha){
	
	if (formRecuperarSenha.cpf.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe seu CPF!</div>";
		formRecuperarSenha.cpf.focus();
		return (false); 
	}
}
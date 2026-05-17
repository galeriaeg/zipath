function valida_login(formLogin){
	
	if (formLogin.login.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe seu email!</div>";
		formLogin.login.focus();
		return (false); 
	}
	
	if (formLogin.senha.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe sua senha!</div>";
		formLogin.senha.focus();
		return (false); 
	}
}

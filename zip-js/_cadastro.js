function valida_cadastro(formCadastro){
	
	if (formCadastro.nome.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe seu nome!</div>";
		formCadastro.nome.focus();
		return (false); 
	}
	
	if (formCadastro.email.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe seu email!</div>";
		formCadastro.email.focus();
		return (false); 
	}
	
	if (formCadastro.cpf.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe seu CPF!</div>";
		formCadastro.cpf.focus();
		return (false); 
	}
	
	if (formCadastro.senha.value == ""){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe uma senha!</div>";
		formCadastro.senha.focus();
		return (false); 
	}
	
	if ((formCadastro.plano.value != "A")&&(formCadastro.plano.value != "S")){ 
		document.getElementById('alert').innerHTML="<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Escolha um plano!</div>";
		formCadastro.plano.focus();
		return (false); 
	}	
	
	
	
}

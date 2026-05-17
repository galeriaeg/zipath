function somenteNumeros(evt) {
    var theEvent = evt || window.event;
    var key = theEvent.keyCode || theEvent.which;
    key = String.fromCharCode(key);
    //var regex = /^[0-9.,]+$/;
    var regex = /^[0-9]+$/;
    if (!regex.test(key)) {
        theEvent.returnValue = false;
        if (theEvent.preventDefault) theEvent.preventDefault();
    }
}

function addMaskData() {
    var t = document.getElementById('data').value;
    tam = t.length;
    if (tam == 2) {
        document.getElementById('data').value += "/";
    }
    if (tam == 5) {
        document.getElementById('data').value += "/";
    }
}



function validaBusca(formBusca){

    let chave = document.getElementById('chave').value;
    let data = document.getElementById('data').value;
    
	
    if((chave=="") && (data=="")){
        //alert('Erro! Imforme uma palavra chave ou uma data para a sua busca.');
        document.getElementById('alertaBuscaVazia').innerHTML = "Erro! Imforme uma palavra chave ou uma data para a sua busca.";
        document.getElementById('alertaBuscaVazia').style.display='block';
        formBusca.chave.focus();
		return (false);
    }
   
}

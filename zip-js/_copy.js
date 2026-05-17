	
	let copiarTexto = () =>{

            //captura o elemento input
            const inputTest = document.querySelector("#inputMyUlr");
            
            //seleciona todo o texto do elemento
            inputTest.select();
            //executa o comando copy
            //aqui é feito o ato de copiar para a area de trabalho com base na seleção
            document.execCommand('copy');
            document.getElementById('alertCopy').innerHTML="<div class='boxAlerta'>Link copiado!</div>";
            setTimeout(function(){  document.getElementById('alertCopy').innerHTML=""; }, 2000);
        };

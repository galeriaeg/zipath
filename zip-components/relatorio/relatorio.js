function relatorio() {
  var valor = document.getElementById("urlNome");
  var urlNome = valor.value;
  const msgNome = "Informe o nome do seu link e obtenha um breve relatório.";

  if (urlNome === "") {
    //abreAlerta(msgNome); // chame funcao global
    let mensagem = msgNome;
    montaAlerta(mensagem, "info"); // chame funcao global
    return;
  } else {
    window.location.href = "home?busca=" + urlNome;
  }
}

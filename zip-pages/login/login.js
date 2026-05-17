function mostraEscondeSenha(elemento) {
  let statusAtual = elemento.dataset.name;
  const inputSenha = document.getElementById("senha");

  if (statusAtual === "show") {
    // Lógica para mostrar a senha
    elemento.src = "zip-img/icon-senha-on.svg";
    elemento.dataset.name = "hide";
    inputSenha.type = "text";
  } else {
    // Lógica para esconder a senha
    elemento.src = "zip-img/icon-senha-off.svg";
    elemento.dataset.name = "show";
    inputSenha.type = "password";
  }
}

function encurtarUrl() {
  var inputLink = document.getElementById("bigurl");
  var inputNome = document.getElementById("meudir");
  var valorLink = inputLink.value;
  var valorNome = inputNome.value;
  const msgLink = "Cole a URL que deseja encurtar.";
  const msgNome = "Informe um nome para identificar seu novo link.";

  if (valorLink === "") {
    let mensagem = msgLink;
    //abreAlerta(mensagem); // chame funcao global
    montaAlerta(mensagem, "info"); // chame funcao global
    return;
  }
  if (valorNome === "") {
    let mensagem = msgNome;
    //abreAlerta(mensagem); // chame funcao global
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return;
  }

  //Limpa todos os inputs da página
  const inputs = document.querySelectorAll("input");
  inputs.forEach((input) => {
    input.value = "";
  });

  //Opcional: Limpa também textareas e selects, se houver
  const textareas = document.querySelectorAll("textarea");
  textareas.forEach((textarea) => {
    textarea.value = "";
  });
  //window.location = "login?url=" + valorLink + "&name=" + valorNome;
  window.location = "login";
}

function valida_url(formurl) {
  if (formurl.bigurl.value == "") {
    //alert("Informe a URL!");
    document.getElementById("alert").innerHTML =
      "<div class='boxAlertaErro'>Informe sua URL longa!</div>";
    formurl.bigurl.focus();
    return false;
  }

  if (formurl.meudir.value == "") {
    document.getElementById("alert").innerHTML =
      "<div class='boxAlertaErro'>Informe um nome para seu link!</div>";
    formurl.meudir.focus();
    return false;
  }
}

function limpa() {
  document.getElementById("alert").innerHTML = "";
  document.getElementById("alertaBusca").innerHTML = "";
}

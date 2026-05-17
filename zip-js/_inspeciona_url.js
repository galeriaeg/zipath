function valida_url(formurl) {
  if (formurl.bigurl.value == "") {
    //alert("Informe a URL!");
    document.getElementById("alert").innerHTML =
      "<div class='boxAlerta'><span style='font-size:1.5em'>&otimes;</span> Informe a URL!</div>";
    formurl.bigurl.focus();
    return false;
  }

  if (formurl.meudir.value == "") {
    document.getElementById("alert").innerHTML =
      "<div class='boxAlerta'><span style='font-size:1.5em'>&otimes;</span> Informe o nome do seu link!</div>";
    formurl.meudir.focus();
    return false;
  }
}

function limpa() {
  document.getElementById("alert").innerHTML = "";
  document.getElementById("alertaBusca").innerHTML = "";
}

function valida_busca(formurbusca) {
  if (formurbusca.meudir.value == "") {
    //alert("Informe a URL!");
    document.getElementById("alertaBusca").innerHTML =
      "<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe o nome do seu link!</div>";
    formurbusca.meudir.focus();
    return false;
  }
}

function fecha_relatorio() {
  document.getElementById("boxRelatorio").style.display = "none";
  window.location.href = "index.php";
}

function inspeciona_url(formInsp) {
  if (formInsp.url.value == "") {
    document.getElementById("alert").innerHTML =
      "<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe o link!</div>";
    formInsp.url.focus();
    return false;
  }

  if (formInsp.meuCaptcha.value == "") {
    document.getElementById("alert").innerHTML =
      "<div class='boxAlertaBusca'><span style='font-size:1.5em'>&otimes;</span> Informe o captcha!</div>";
    formInsp.meuCaptcha.focus();
    return false;
  }
}

function validarContato() {
  var inputNome = document.getElementById("nome");
  var inputEmail = document.getElementById("email");
  var textMensagem = document.getElementById("mensagem");
  var captcha = document.getElementById("meuCaptcha");

  if (inputNome && inputEmail && textMensagem) {
    var nome = inputNome.value;
    var email = inputEmail.value;
    var texto = textMensagem.value;
    var captchaCod = captcha.value;

    const msg = [
      "Informe seu nome.",
      "Informe seu email.",
      "Escreva sua mensagem.",
      "Repita o código captcha.",
    ];

    if (nome == "") {
      montaAlerta(msg[0], "sucess"); // chame funcao global
      return false;
    }
    if (email == "") {
      abreAlerta(msg[1]); // chame funcao global
      return false;
    }
    if (texto == "") {
      abreAlerta(msg[2]); // chame funcao global
      return false;
    }
    if (captchaCod == "") {
      captcha.focus();
      abreAlerta(msg[3]); // chame funcao global
      return false;
    }
  }

  window.location = "contato_envia.php";
}

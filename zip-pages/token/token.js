async function validaToken() {
  const inputToken = document.getElementById("token");
  const inputEmail = document.getElementById("email");
  const tokenValue = inputToken.value.trim();
  const emailValue = inputEmail.value.trim();

  console.log("Token digitado:", tokenValue);
  console.log("Email capturado:", emailValue);

  const msgToken = "Informe o código que foi enviado para o seu email.";
  const msgTokenErro = "O código informado não é válido.";

  if (tokenValue === "" || emailValue === "") {
    montaAlerta(msgToken, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  } else {
    try {
      const response = await fetch(
        // envia token e email ao php via GET
        `zip-pages/token/token_aut.php?token=${tokenValue}&email=${emailValue}`,
      );
      const data = await response.json();

      if (data.valid === true) {
        // se token valido segue o  fluxo
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "zip-pages/token/token_acesso.php";

        // envia o token
        const inputToken = document.createElement("input");
        inputToken.type = "hidden";
        inputToken.name = "token";
        inputToken.value = tokenValue;
        form.appendChild(inputToken);

        // envia o email
        const inputEmail = document.createElement("input");
        inputEmail.type = "hidden";
        inputEmail.name = "email";
        inputEmail.value = emailValue;
        form.appendChild(inputEmail);

        document.body.appendChild(form);
        form.submit();
        return true;
      } else {
        const msgParaExibir = data.message || msgTokenErro;
        montaAlerta(msgParaExibir, "err");
        return false;
      }
    } catch (error) {
      //token invalido
      montaAlerta("Erro ao validar o token. Tente novamente.", "erro");
      return false;
    }
  }
}

//permite somente numeros
function somente_numero(campo) {
  var digits = "0123456789";
  var campo_temp;
  for (var i = 0; i < campo.value.length; i++) {
    campo_temp = campo.value.substring(i, i + 1);
    if (digits.indexOf(campo_temp) == -1) {
      campo.value = campo.value.substring(0, i);
    }
  }
}

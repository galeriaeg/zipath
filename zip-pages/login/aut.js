async function aut(event) {
  if (event) {
    event.preventDefault();
  }

  // Captura os valores dos inputs
  const email = document.getElementById("email");
  const senha = document.getElementById("senha");
  let mensagem = "Email ou Senha incorretos.";
  const msgEmail = "Informe seu email.";
  const msgSenha = "Informe sua senha.";
  const msgToken = "Erro inesperado. Tente novamente.";

  if (email.value == "") {
    mensagem = msgEmail;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }
  if (senha.value == "") {
    mensagem = msgSenha;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }

  // Cria um objeto FormData para enviar via POST
  const formData = new FormData();
  formData.append("email", email.value);
  formData.append("senha", senha.value);

  try {
    const response = await fetch("zip-pages/login/aut.php", {
      method: "POST",
      body: formData,
    });

    //const resultado = await response.text();
    const dados = await response.json();

    // Agora verificamos o atributo 'status' que veio do PHP
    if (dados.status === "true") {
      console.log("Sucesso! Redirecionando com token:", dados.hash);
      // Passamos o token pela URL
      window.location.assign(
        "./token?i=" + dados.hash + "&email=" + dados.email,
      );
    } else {
      console.log("Login falhou.");
      montaAlerta(mensagem, "err");
      return false;
    }
  } catch (error) {
    montaAlerta(msgToken, "err");
    console.error("Erro na requisição:", error);
  }
}

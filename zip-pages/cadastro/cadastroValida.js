const urlParams = new URLSearchParams(window.location.search);
const valorCad = urlParams.get("cad");
const mensagem = "Cadastro realizado com sucesso!";
const mensagemErro = "Informe o Token de validação!";
const mensagemErroCom = "Erro de comunicação com o servidor";

// confirmado cadastro
function confirmaCadastro() {
  if (valorCad == "true") {
    montaAlerta(mensagem, "sucess");
    return true;
  } else {
    window.location.href = "home";
  }
}
window.addEventListener("load", confirmaCadastro);

// Valida Cadastro
async function validaCadastro(event) {
  if (event) {
    event.preventDefault();
  }
  const tokenInput = document.getElementById("token");

  if (tokenInput && tokenInput.value.trim() !== "") {
    const token = tokenInput.value.trim();
    console.log("Token a ser enviado:", token);

    try {
      // Envia o token para o arquivo PHP via POST assíncrono
      const response = await fetch(
        "zip-pages/cadastro/cadastroValidaService.php",
        {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded",
          },
          body: new URLSearchParams({ token: token }),
        },
      );

      const resultado = await response.json();
      if (resultado.sucesso === true) {
        montaAlerta(resultado.mensagem, "sucess");
        return true;
      } else {
        montaAlerta(resultado.mensagem || "Erro na validação.", "error");
        return false;
      }
    } catch (error) {
      console.error("Erro na requisição:", error);
      montaAlerta(mensagemErroCom, "error");
      return false;
    }
  } else {
    montaAlerta(mensagemErro, "info");
    return false;
  }
}

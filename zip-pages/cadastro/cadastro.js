function setaPlano(tipo) {
  if (tipo == "S") {
    document.getElementById("boxPlanoConn").className =
      "box-plano box-plano-ativo";
    document.getElementById("boxPlanoMaxx").className =
      "box-plano box-plano-inativo";
    document.getElementById("planoSelecionado").value = "S";
  } else {
    document.getElementById("boxPlanoMaxx").className =
      "box-plano box-plano-ativo";
    document.getElementById("boxPlanoConn").className =
      "box-plano box-plano-inativo";
    document.getElementById("planoSelecionado").value = "A";
  }
}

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

async function cadastrarUsuario(event) {
  if (event) {
    event.preventDefault();
  }
  // Captura dados para cadastro
  const nome = document.getElementById("nome");
  const email = document.getElementById("email");
  const cpf = document.getElementById("cpf");
  const senha = document.getElementById("senha");
  const plano = document.getElementById("planoSelecionado");

  //Mensagens
  const msgNome = "Informe seu nome completo!";
  const msgEmail = "Informe seu email!";
  const msgCpf = "Informe seu CPF!";
  const msgSenha = "Informe sua senha!";
  const msgPlanos = "Escolha um dos planos!";

  if (nome.value == "") {
    mensagem = msgNome;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }
  if (email.value == "") {
    mensagem = msgEmail;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }
  if (cpf.value == "") {
    mensagem = msgCpf;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }
  if (senha.value == "") {
    mensagem = msgSenha;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }
  if (plano.value == "") {
    mensagem = msgPlanos;
    montaAlerta(mensagem, "info"); // chame funcao global, passa a mensagem o tipo de alerta
    return false;
  }

  // Cria um objeto FormData para enviar via POST
  const formData = new FormData();
  formData.append("nome", nome.value);
  formData.append("email", email.value);
  formData.append("cpf", cpf.value);
  formData.append("senha", senha.value);
  formData.append("plano", plano.value);

  try {
    const response = await fetch("zip-pages/cadastro/cadastroService.php", {
      method: "POST",
      body: formData,
    });

    const dados = await response.json();

    // Agora verificamos o atributo 'status' que veio do PHP
    if (dados.status === true) {
      //window.location.href = "valida-cadastro?cad=true";
      nome.value = "";
      email.value = "";
      cpf.value = "";
      senha.value = "";
      plano.value = "";
      montaAlerta(dados.mensagem, "sucess");

      //limpar campos
      return true;
    } else {
      console.log("Falha ao cadastrar usuário.");
      montaAlerta(dados.mensagem, "err");
      return false;
      c;
    }
  } catch (error) {
    montaAlerta(dados.mensagem, "err");
    console.error("Erro na requisição:", error);
  }
}

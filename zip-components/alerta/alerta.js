//Funções globais

// class CSS para tipo 'err' = erro
// class CSS para tipo 'sucess' = sucesso
// class CSS para tipo 'info' = informacao

export function montaAlerta(msg, tipo) {
  let tagAl = "tag-alert-info.png";
  let tagEr = "tag-alert-erro.png";
  let tagSu = "tag-alert-sucesso.png";
  let path = "zip-img/";

  if (tipo === "err") {
    abreAlerta(msg, "al-erro", tagEr);
    document.getElementById("tag-alerta").src = path + tagEr;
    document.getElementById("titulo-al").textContent = "Erro";
  } else if (tipo === "sucess") {
    abreAlerta(msg, "al-sucesso", tagSu);
    document.getElementById("tag-alerta").src = path + tagSu;
    document.getElementById("titulo-al").textContent = "Sucesso";
  } else {
    abreAlerta(msg, "al-info", tagAl);
    document.getElementById("tag-alerta").src = path + tagAl;
    document.getElementById("titulo-al").textContent = "Alerta";
  }
}

export function abreAlerta(msg, newclass) {
  document.getElementById("msg-alerta").textContent = msg.trim();
  document.getElementById("gbl-malha").style.display = "block";
  document.getElementById("gbl-alerta").style.display = "block";
  document.getElementById("gbl-alerta").className = "alert " + newclass;
}

export function fechaAlerta() {
  document.getElementById("msg-alerta").textContent = "";
  document.getElementById("gbl-malha").style.display = "none";
  document.getElementById("gbl-alerta").style.display = "none";
}

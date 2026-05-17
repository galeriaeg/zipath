/*
const linhasPorPagina = 3;
let paginaAtual = 0;
const linhas = document.querySelectorAll("#corpoTabelaCliente tr");

function renderizarClientes() {
  linhas.forEach((tr, index) => {
    const inicio = paginaAtual * linhasPorPagina;
    const fim = inicio + linhasPorPagina;
    tr.style.display = index >= inicio && index < fim ? "" : "none";
  });
  document.getElementById("labelCliente").innerText =
    `Página ${paginaAtual + 1}`;
  document.getElementById("prevCliente").disabled = paginaAtual === 0;
  document.getElementById("nextCliente").disabled =
    (paginaAtual + 1) * linhasPorPagina >= linhas.length;
}

function mudarPaginaCliente(dir) {
  paginaAtual += dir;
  renderizarClientes();
}
renderizarClientes(); // Inicializa
*/

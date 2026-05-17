document.addEventListener("DOMContentLoaded", () => {
  const navLinks = document.querySelectorAll(".menu");
  navLinks.forEach((link) => {
    link.addEventListener("click", (e) => {
      const page = link.getAttribute("href");

      // Isso força o navegador a carregar o arquivo, descartando todo o JS anterior
      window.location.href = `zip-pages/${page}/index.php`;
      return; // Sai da função, não precisamos do fetch

      // Para as outras páginas, continue com seu SPA (fetch)
      e.preventDefault();
      carregarPaginaViaFetch(page);
    });
  });
});

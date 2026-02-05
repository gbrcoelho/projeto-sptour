

// Seleciona o botão hamburger no HTML
const hamburger = document.querySelector(".hamburger-menu");

// Seleciona a lista de links (o menu) no HTML
const navMenu = document.querySelector(".nav-menu");

// Adiciona um "escutador de eventos" que espera por um clique no botão
hamburger.addEventListener("click", () => {
    // Quando o botão for clicado, ele adiciona ou remove a classe "active" do menu
    navMenu.classList.toggle("active");
});
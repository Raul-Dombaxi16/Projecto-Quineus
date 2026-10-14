const formConsulta = document.getElementById("formConsulta");
const campoIdentificador = document.getElementById("identificador");
const mensagemConsulta = document.getElementById("mensagemConsulta");

if (formConsulta && campoIdentificador && mensagemConsulta) {
  formConsulta.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const identificador = campoIdentificador.value.trim();
    mensagemConsulta.classList.add("visivel");

    if (!identificador) {
      mensagemConsulta.textContent =
        "Introduza o número da ficha para continuar.";
      campoIdentificador.focus();
      return;
    }

    mensagemConsulta.textContent =
      "A pesquisa ainda não está ligada à base de dados.";
  });
}

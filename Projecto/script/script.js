 const formConsulta = document.getElementById("formConsulta");
    const campoIdentificador = document.getElementById("identificador");
    const mensagemConsulta = document.getElementById("mensagemConsulta");

    formConsulta.addEventListener("submit", function (evento) {
      evento.preventDefault();

      const identificador = campoIdentificador.value.trim();

      if (!identificador) {
        mensagemConsulta.textContent =
          "Introduza o número da candidatura ou o seu nome completo.";
      } else {
        mensagemConsulta.textContent =
          "Os seus dados consultados com sucesso";
      }

      mensagemConsulta.classList.add("visivel");
    });
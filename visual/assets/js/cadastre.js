
let data = document.querySelector("#current-year");
data.textContent = new Date().getFullYear();

const Next = document.querySelector("#btnProximo");
const before = document.querySelector("#btnAnterior");

const etapas = document.querySelectorAll(".etapa");
const pontos = document.querySelectorAll(".ponto");

let ativado = 0;

function mostrarEtapa() {

    etapas[ativado].hidden = false;
    etapas[ativado].classList.add("active");

    before.disabled = ativado === 0;

   if (ativado === etapas.length - 1) {
    Next.textContent = "Submeter";
    Next.type = "submit";
} else {
    Next.textContent = "Próximo →";
    Next.type = "button";
}
}

function esconderEtapa() {
    etapas[ativado].hidden = true;
    etapas[ativado].classList.remove("active");
}

Next.addEventListener("click", () => {

    if (ativado < etapas.length - 1) {

        esconderEtapa();

        ativado++;

        mostrarEtapa();
    }

});

before.addEventListener("click", () => {

    if (ativado > 0) {

        esconderEtapa();

        ativado--;

        mostrarEtapa();
    }

});

mostrarEtapa();

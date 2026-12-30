
let data = document.querySelector("#current-year");
let timeNow=new Date()
data.textContent = timeNow.getFullYear();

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


let textoLetivo=document.querySelector("#ano");

textoLetivo.textContent=`${timeNow.getFullYear()}/ ${timeNow.getFullYear() + 1}`;

// Obter valor de formularios e enviar ao node em forma de objecto/json



const form = document.querySelector("#formInscricao");
let alunos

form.addEventListener("submit", (e) => {
    e.preventDefault();

    const info = new FormData(form);

    alunos={
        pessoais: {
            nome: info.get("nome"),
            nascimento: info.get("nascimento"),
            sexo: info.get("sexo"),
            bi: info.get("bi"),
            nacionalidade: info.get("nacionalidade"),
            naturalidade: info.get("naturalidade"),
            telefone: info.get("telefone"),
            email: info.get("email"),
            provincia: info.get("provincia"),
            municipio: info.get("municipio"),
            bairro: info.get("bairro")
        },

        academicos: {
            anoLectivo: info.get("anoLectivo"),
            classe: info.get("classe"),
            curso: info.get("curso"),
            tipoCandidatura: info.get("tipoCandidatura"),
            escolaAnterior: info.get("escolaAnterior"),
            ultimaClasse: info.get("ultimaClasse")
        },

        familiares: {
            pai: {
                nome: info.get("nomePai"),
                telefone: info.get("telefonePai"),
                profissao: info.get("profissaoPai")
            },

            mae: {
                nome: info.get("nomeMae"),
                telefone: info.get("telefoneMae"),
                profissao: info.get("profissaoMae")
            }
        },

        encarregado: {
            nome: info.get("nomeEncarregado"),
            parentesco: info.get("parentesco"),
            bi: info.get("biEncarregado"),
            telefone: info.get("telefoneEncarregado"),
            profissao: info.get("profissaoEncarregado"),
            morada: info.get("moradaEncarregado")
        },

        documentacao: {
            documentoBI: info.get("documentoBI"),
            certificado: info.get("certificado"),
            fotografia: info.get("fotografia"),
            declaracao: info.get("declaracao")
        },

        pagamento: {
            metodo: info.get("metodoPagamento"),
            referencia: info.get("referenciaPagamento"),
            comprovativo: info.get("comprovativo")
        },

        confirmacao: {
            declaracaoVerdade: info.get("declaracaoVerdade")
        }
    } 
    
});
console.log(alunos)


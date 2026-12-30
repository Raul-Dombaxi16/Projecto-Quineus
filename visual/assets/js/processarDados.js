const dados = {
    pessoal: {},
    academico: {},
    encarregado: {},
    pagamentos: [],
    documentos: []
};

class Aluno {
    constructor(dados) {
        this.pessoal = dados.pessoal;
        this.academico = dados.academico;
        this.encarregado = dados.encarregado;
        this.pagamentos = dados.pagamentos;
        this.documentos = dados.documentos;
    }
}
 const alunos = [];

class Aluno {
    constructor(dados) {
        this.pessoal = dados.pessoal;
        this.academico = dados.academico;
        this.encarregado = dados.encarregado;
        this.pagamentos = dados.pagamentos;
        this.documentos = dados.documentos;
    }
}

// Seleccionar formulário
const formAluno = document.querySelector("#formAluno");

// Evento submit
formAluno.addEventListener("submit", function(event) {

    // Impedir recarregamento da página
    event.preventDefault();

    // Recolher os dados do formulário
    const formData = new FormData(formAluno);


    const dados = {
        pessoal: {
            nome: formData.get("nome"),
            bi: formData.get("bi"),
            telefone: formData.get("telefone")
        },

        academico: {
            curso: formData.get("curso"),
            classe: formData.get("classe")
        },

        encarregado: {},

        pagamentos: [],

        documentos: []
    };

    // Criar instância
    const novoAluno = new Aluno(dados);

    // Guardar no array
    alunos.push(novoAluno);

    // Verificar resultado
    console.log(alunos);

    // Limpar formulário
    formAluno.reset();

});
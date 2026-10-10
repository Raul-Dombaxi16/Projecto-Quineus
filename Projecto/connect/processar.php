<?php

// ============================================
// FICHEIRO: index.php
// FUNÇÃO: Mostrar formulário e processar inscrição
// ============================================

// Inclui o ficheiro de ligação à base de dados
include("conexao.php");

// Variável para guardar mensagens de erro (começa vazia)
$mensagem_erro = "";

// Verifica se o formulário foi enviado (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --------------------------------------------
    // 1. RECEBER OS DADOS DO FORMULÁRIO
    // --------------------------------------------

    // Recebe o nome completo digitado pelo utilizador
    $nome_completo = $_POST['nome_completo'];

    // Recebe o número do BI
    $numero_bi = $_POST['nUmero_BI'];

    // Recebe a data de nascimento
    $data_nascimento = $_POST['data_nascimento'];

    

    // Recebe o telefone
    $telefone = $_POST['telefone'];

    // Recebe o curso escolhido
    $curso = $_POST['curso'];
    
    $sexo = $_POST['sexo'];
    $classe = $_POST['classe'];
    $morada=$_POST['morada'];
    

    // --------------------------------------------
    // 2. PROCESSAR A FOTO ENVIADA
    // --------------------------------------------

    // Pasta onde as fotos serão guardadas
    $pasta_destino = "../uploads/";

    // Extrai a extensão do ficheiro (ex: "jpg", "png")
    // pathinfo() → "informação_do_caminho"
    // PATHINFO_EXTENSION → "extensão_do_caminho"
    $extensao = strtolower(pathinfo($_FILES['numero_foto']['name'], PATHINFO_EXTENSION));

    // Gera um nome único para o ficheiro (evita nomes duplicados)
    // uniqid() → "identificador_único"
    $nome_ficheiro = uniqid("foto_") . "." . $extensao;

    // Caminho completo onde a foto será guardada
    $caminho_final = $pasta_destino . $nome_ficheiro;

    // Lista de extensões permitidas
    $extensoes_permitidas = ["jpg", "jpeg", "png"];

    // --------------------------------------------
    // 3. VALIDAÇÕES
    // --------------------------------------------

    // Verifica se a extensão está na lista permitida
    // in_array() → "está_no_array"
    if (!in_array($extensao, $extensoes_permitidas)) {
        $mensagem_erro = "Erro: Apenas ficheiros JPG, JPEG ou PNG são aceites.";
    }
    // Verifica se o ficheiro é maior que 5MB
    // 5 * 1024 * 1024 = 5 megabytes em bytes
    elseif ($_FILES['numero_foto']['size'] > 5 * 1024 * 1024) {
        $mensagem_erro = "Erro: O ficheiro não pode ser maior que 5MB.";
    }
    // Verifica se é realmente uma imagem
    // getimagesize() → "obter_tamanho_da_imagem"
    elseif (getimagesize($_FILES['numero_foto']['tmp_name']) === false) {
        $mensagem_erro = "Erro: O ficheiro não é uma imagem válida.";
    }
    // Se passou em todas as validações...
    else {

        // Move o ficheiro da pasta temporária para a pasta final
        // move_uploaded_file() → "mover_ficheiro_enviado"
        // tmp_name → "nome_temporário"
        if (move_uploaded_file($_FILES['numero_foto']['tmp_name'], $caminho_final)) {

            // --------------------------------------------
            // 4. INSERIR NA BASE DE DADOS (com prepare)
            // --------------------------------------------

            // Prepara o comando SQL com placeholders (?)
            // prepare() → "preparar"
            $instrucao = $conexao->prepare(
                "INSERT INTO alunos 
                (nome_completo, numero_bi, data_nascimento, telefone, curso, caminho_foto,sexo,classe,morada) 
                VALUES (?,?,?,?,?,?,?,?,?)"
            );

            // Liga os valores aos placeholders
            // bind_param() → "ligar_parâmetros"
            // "sssssss" = 7 strings (um 's' para cada valor)
            $instrucao->bind_param(
                "sssssssss",
                $nome_completo,
                $numero_bi,
                $data_nascimento,
                $telefone,
                $curso,
                $caminho_foto,
                $sexo,
                $classe,
                $morada
                
            );

            // Executa o comando preparado
            // execute() → "executar"
            if ($instrucao->execute()) {

                // Pega o ID gerado automaticamente pelo MySQL
                // insert_id → "id_da_inserção"
                $id_estudante = $instrucao->insert_id;

                // Fecha a instrução (liberta memória)
                // close() → "fechar"
                $instrucao->close();

                // Redireciona o navegador para a página da ficha PDF
                header("Location: ficha.php?id=" . $id_estudante);
                exit();

            } else {
                $mensagem_erro = "Erro ao registar: " . $instrucao->error;
            }

        } else {
            $mensagem_erro = "Erro: Não foi possível guardar a foto.";
        }
    }
}
?>





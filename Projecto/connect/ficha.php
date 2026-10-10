<?php
ini_set('display', 1);
error_reporting(E_ALL & ~E_DEPRECATED);
require('../fpdf19/fpdf.php');

include("conexao.php");

// Verifica se o ID foi passado no URL
if (!isset($_GET['id'])) {
    die("Estudante não encontrado.");
}

// Converte o ID para número inteiro (segurança)
// intval() → "valor_inteiro"
$id = intval($_GET['id']);

// Busca os dados do estudante na base de dados
// query() → "consultar"
$resultado = $conexao->query("SELECT * FROM alunos WHERE id = $id");

// Se não encontrar nenhum registo, para tudo
// num_rows → "número_de_linhas"
if ($resultado->num_rows == 0) {
    die("Estudante não encontrado.");
}

// Guarda os dados numa variável como array associativo
// fetch_assoc() → "buscar_associativo"
$estudante = $resultado->fetch_assoc();

// --------------------------------------------
// CONFIGURAÇÕES DA ESCOLA
// --------------------------------------------
$nome_escola = "Instituto Médio de Gestão Quineus";
$iban_escola = "AO06 0040 0000 1234 5678 9012 3";

// ============================================
// CRIAÇÃO DO PDF
// ============================================

// Cria uma classe personalizada que herda do FPDF
// class → "classe"
// extends → "herda_de"
class FichaPDF extends FPDF {

    // Propriedade para guardar o nome da escola
    // public → "público" (acessível de fora)
    public $nome_escola = "";

    // Propriedade para guardar o IBAN
    public $iban_escola = "";

    // Método que corre automaticamente no topo de cada página
    // function → "função"
    // Cabecalho() → "cabeçalho"
    function Header() {
        // Define a fonte: Arial, Negrito, tamanho 22
        // SetFont() → "definir_fonte"
        $this->SetFont('Arial', 'B', 22);

        // Define a cor do texto em RGB (azul)
        // SetTextColor() → "definir_cor_do_texto"
        $this->SetTextColor(26, 115, 232);

        // Escreve o nome da escola centrado
        // Cell() → "célula"
        // utf8_decode() → "descodificar_utf8" (converte acentos)
        // $this-> → "este" (refere-se ao próprio objeto)
        $this->Cell(0, 12, utf8_decode($this->nome_escola), 0, 1, 'C');

        // Define a cor das linhas (azul)
        // SetDrawColor() → "definir_cor_do_desenho"
        $this->SetDrawColor(26, 115, 232);

        // Define a espessura da linha
        // SetLineWidth() → "definir_largura_da_linha"
        $this->SetLineWidth(0.5);

        // Desenha uma linha horizontal separadora
        // Line() → "linha"
        // GetY() → "obter_Y" (posição vertical atual)
        $this->Line(10, $this->GetY() + 2, 200, $this->GetY() + 2);

        // Salta 8 milímetros
        // Ln() → "linha_nova" (Line New)
        $this->Ln(8);

        // Define fonte para o título
        $this->SetFont('Arial', 'B', 16);

        // Define cor do texto para preto
        $this->SetTextColor(0, 0, 0);

        // Escreve o título "FICHA DE INSCRIÇÃO"
        $this->Cell(0, 10, utf8_decode('FICHA DE INSCRIÇÃO'), 0, 1, 'C');

        // Salta 5 milímetros
        $this->Ln(5);
    }

    // Método que corre automaticamente no fundo de cada página
    function Footer() {
        // Posiciona 25 mm a contar do fundo da página
        // SetY() → "definir_Y" (posição vertical)
        $this->SetY(-25);

        // Define cor da linha (cinza)
        $this->SetDrawColor(180, 180, 180);

        // Desenha linha separadora
        $this->Line(10, $this->GetY(), 200, $this->GetY());

        // Salta 3 milímetros
        $this->Ln(3);

        // Escreve o IBAN da escola
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 6, utf8_decode('IBAN da Escola: ') . $this->iban_escola, 0, 1, 'C');

        // Escreve aviso em letra pequena
        // 'I' → itálico
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 5, utf8_decode('Documento gerado automaticamente pelo sistema'), 0, 0, 'C');
    }
}

// Cria o PDF (Retrato, milímetros, A4)
// 'P' → Portrait (retrato)
// 'mm' → milímetros
// 'A4' → tamanho do papel
$pdf = new FichaPDF('P', 'mm', 'A4');

// Passa os valores para dentro da classe
$pdf->nome_escola = $nome_escola;
$pdf->iban_escola = $iban_escola;

// Adiciona uma página em branco
// AddPage() → "adicionar_página"
$pdf->AddPage();

// Define a fonte do corpo do documento
$pdf->SetFont('Arial', '', 12);

// --------------------------------------------
// FUNÇÃO AUXILIAR: Desenhar linha da tabela
// --------------------------------------------
// Cria uma função para evitar repetir código
function linhaTabela($pdf, $etiqueta, $valor) {

    // Define cor de fundo (cinza claro)
    // SetFillColor() → "definir_cor_de_preenchimento"
    $pdf->SetFillColor(240, 240, 240);

    // Define fonte (negrito)
    $pdf->SetFont('Arial', 'B', 11);

    // Desenha a célula da etiqueta (coluna esquerda)
    // 55 = largura; 12 = altura
    // 1 = borda; 0 = sem quebra; 'L' = esquerda
    // true = preenchimento ativo
    $pdf->Cell(55, 12, utf8_decode($etiqueta), 1, 0, 'L', true);

    // Define fonte (normal)
    $pdf->SetFont('Arial', '', 11);

    // Desenha a célula do valor (coluna direita)
    // 0 = largura até ao fim da linha; 1 = com quebra
    $pdf->Cell(0, 12, utf8_decode($valor), 1, 1, 'L');
}

// --------------------------------------------
// DADOS DO ESTUDANTE
// --------------------------------------------

// Nome completo
linhaTabela($pdf, 'Nome Completo:', $estudante['nome_completo']);

// Número do BI
linhaTabela($pdf, 'Número do BI:', $estudante['numero_bi']);

// Data de nascimento (formatada para DD/MM/AAAA)
// date() → "data"
// strtotime() → "string_para_tempo" (converte texto em data)
$data_formatada = date('d/m/Y', strtotime($estudante['data_nascimento']));
linhaTabela($pdf, 'Data de Nascimento:', $data_formatada);

// E-mail
// linhaTabela($pdf, 'E-mail:', $estudante['email']);

// Telefone
linhaTabela($pdf, 'Telefone:', $estudante['telefone']);

// Curso
linhaTabela($pdf, 'Curso Pretendido:', $estudante['curso']);

// Número de inscrição (gerado a partir do ID)
// str_pad() → "preencher_string"
// STR_PAD_LEFT → "preencher_pela_esquerda"
$numero_inscricao = '#' . str_pad($estudante['id'], 5, '0', STR_PAD_LEFT);
linhaTabela($pdf, 'Número de Inscrição:', $numero_inscricao);

// Data da inscrição
$data_inscricao = date('d/m/Y H:i', strtotime($estudante['data_inscricao']));
linhaTabela($pdf, 'Data da Inscrição:', $data_inscricao);

// --------------------------------------------
// VALIDAÇÃO DA FOTO (sem inserir no PDF)
// --------------------------------------------
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode('Estado do Certificado:'), 0, 1, 'L');

$caminho_foto = $estudante['caminho_foto'];

// Verifica se o ficheiro existe no servidor
// file_exists() → "ficheiro_existe"
if (file_exists($caminho_foto)) {

    // Obtém informações da imagem
    // getimagesize() → "obter_tamanho_da_imagem"
    $info_imagem = getimagesize($caminho_foto);

    if ($info_imagem !== false) {

        // [0] = largura em pixels
        // [1] = altura em pixels
        $largura_px = $info_imagem[0];
        $altura_px  = $info_imagem[1];

        // Condição: imagem com pelo menos 200x200 pixels
        if ($largura_px >= 200 && $altura_px >= 200) {

            $pdf->SetFont('Arial', '', 11);
            $pdf->SetTextColor(0, 128, 0);  // Verde

            // MultiCell() → "várias_células" (aceita várias linhas)
            // \n → quebra de linha dentro do texto
            // {$variavel} → interpolação
            $pdf->MultiCell(0, 8, utf8_decode(
                "Imagem enviada com sucesso.\n" .
                "Dimensões: {$largura_px} x {$altura_px} pixels."
            ), 0, 'L');

        } else {
            $pdf->SetFont('Arial', 'I', 11);
            $pdf->SetTextColor(200, 0, 0);  // Vermelho

            $pdf->MultiCell(0, 8, utf8_decode(
                "Imagem enviada, mas com dimensões baixas.\n" .
                "Dimensões: {$largura_px} x {$altura_px} pixels (mínimo recomendado: 200x200)."
            ), 0, 'L');
        }

    } else {
        $pdf->SetTextColor(200, 0, 0);
        $pdf->SetFont('Arial', 'I', 11);
        $pdf->Cell(0, 8, utf8_decode('Ficheiro inválido.'), 0, 1);
    }

}else{
    $pdf->SetTextColor(200, 0, 0);
    $pdf->SetFont('Arial', 'I', 11);
    $pdf->Cell(0, 8, utf8_decode('Nenhuma imagem encontrada.'), 0, 1);
}

// --------------------------------------------
// NOTA IMPORTANTE
// --------------------------------------------
$pdf->Ln(8);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, utf8_decode('NOTA IMPORTANTE:'), 0, 1, 'L');

$pdf->SetFont('Arial', '', 10);
$pdf->MultiCell(0, 6, utf8_decode(
    'Apresente esta ficha impressa no dia da matrícula, juntamente com o ' .
    'Bilhete de Identidade original e o certificado de habilitações.'
), 0, 'L');

// --------------------------------------------
// SAÍDA DO PDF
// --------------------------------------------
// Output() → "saída"
// 'D' → Download (força descarregamento)
// 'I' → Inline (mostra no navegador)
// 'F' → Ficheiro (guarda no servidor)
ob_end_clean(); // limpa qualquer lixo no buffer
$pdf->Output('I' , 'ficha_inscricao_' . $estudante['id'] . '.pdf');

// Fecha a ligação à base de dados
$conexao->close();

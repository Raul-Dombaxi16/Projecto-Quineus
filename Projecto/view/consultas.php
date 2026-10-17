<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Consultas — IMPGQ</title>

  <link rel="stylesheet" href="../materiais/estilos.css">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body class="consultas">
  <header class="header">
    <a class="marca" href="Home.php" aria-label="Página inicial do IMPGQ">
      
      <img src="../img/logo.jpeg" >
      <div class="marca-texto">
        <h2>IMPGQ</h2>
        <p>EXCELÊNCIA&nbsp; DEDICAÇÃO&nbsp; INOVAÇÃO</p>
      </div>
    </a>

    <nav class="navegacao" >
      <a class="ativo" href="cadastre.php">Cadastre</a>
      <a href="https://wa.me/942252523">Contacto</a>
      <a class="inicio" href="Home.php">início</a>
    </nav>
  </header>

  <main>
    <div class="consultas-container">
      <section class="consultas-hero">
        <div class="icone-principal" >
          <i class="fa-solid fa-file-circle-check"></i>
        </div>

        <h1>Consultas do I.M.P.G.Q</h1>
        <p>
          Consulte a sua ficha de inscrição e acompanhe o estado
          da sua candidatura de forma rápida e simples.
        </p>
      </section>
<?php if (($_GET["erro"] ?? "") === "nao_encontrado"): ?>

    <div class="card-erro" id="cardErro">
        <h3>Aluno não encontrado!</h3>

        <p>
            Não encontrámos nenhum aluno com os dados introduzidos.
        </p>

        <button type="button" onclick="fecharCard()">
            Fechar
        </button>
    </div>
    
<?php endif; ?>
      <form class="consulta-form"
      id="formConsulta"
      action="../connect/consultar.php"
      method="POST">
        <label class="campo-pesquisa" for="identificador">
        <i class="fa-regular fa-user" aria-hidden="true"></i>
      <input id="identificador" name="identificador" type="text" placeholder="Introduza o número da sua ficha para ser consultada..." required>
          
        </label>

        <button class="botao-consultar" type="submit">
          <i class="fa-solid fa-magnifying-glass" ></i>
          Consultar
        </button>
      </form>

      <p class="mensagem" id="mensagemConsulta" ></p>

      <section class="opcoes-consulta" aria-label="Informações disponíveis">
       
       <a class="cartao-consulta" href="../connect/ficha.php">
          
       <div class="cartao-icone" aria-hidden="true">
            <i class="fa-solid fa-file-circle-check"></i>
          </div>
          <div class="cartao-texto">
            <h2>Ficha de Inscrição</h2>
            <p>
              Aceda à sua ficha de inscrição e verifique os dados
              submetidos no processo de candidatura.
            </p>
          </div>
          <i class="fa-solid fa-arrow-right cartao-seta" ></i>
        </a>

        <a class="cartao-consulta" href="estado-candidatura.php">
          <div class="cartao-icone">
            <i class="fa-solid fa-clipboard-check"></i>
          </div>
          <div class="cartao-texto">
            <h2>Estado da Candidatura</h2>
            <p>
              Acompanhe o andamento da sua candidatura e saiba
              em que fase se encontra.
            </p>
          </div>
          <i class="fa-solid fa-arrow-right cartao-seta" ></i>
        </a>
      </section>
    </div>
  </main>

  <?php include("../reutilizaveis/footer.php")?>
  <script src="../script/script.js"></script>
</body>
</html>

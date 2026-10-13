
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../materiais/estilos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="cadastre">
    <?php include("../reutilizaveis/cabecalho.php")?>
    <header>
        <h1>Cadastre-se</h1>
        <h2>Faça parte da nossa escola e construa o seu futuro!</h2>
        <p>Preencha os dados abaixo para realizar a sua inscrição</p>
    </header>
    <form action="../connect/processar.php" method="POST" enctype="multipart/form-data" id="form">

        <article>
            
          <div>
            <h2><i class="fa-solid fa-user" style="background:var(--footer); padding:10px; border-radius:15px; color:white;"></i> &nbsp;Dados do Aluno</h2>
            <p>Informações pessoais e academicas</p>
          </div>  
        </article>
        
        <label for="nome_completo" style="text-align: left !important; width:100%;">Nome Completo:</label>
        <input type="text" value="" name="nome_completo" placeholder="Nome Completo" required>
        <article class="coluna">
            <label for="telefone">telefone<br>
                <input type="tel" id="telefone" name="telefone" placeholder="Ex: 923 000 000" pattern="[0-9 ]{9,12}" minlength="9" maxlength="12" required>
            </label>
            
        
        <label for="numero_bi">Numero do BI:<br>
            <input type="text" maxLength="14" minLength="14" placeholder="Ex: 000123456LA041" name="nUmero_BI"  required>
        </label>
         <label for="morada">Morada:<br>
            <input type="text" value="" name="morada" placeholder="morada" required id="morada">
        </label>
        
        <label for="data_nascimento">Data de nascimento:<br>
            <input type="date" name="data_nascimento" id="data" placeholder="Data de nascimento" required>
        </label>
        
        <label for="curso">Curso:<br>
            <select name="curso" id="curso" required>
            <option value="">escolha</option>
            <option value="Tecnico de Informática">Tecnico de Informatica</option>
            <option value="Gestão de Sistemas Informaticos">Gestão de Sistemas Informaticos</option>
            <option value="Informatica de Gestão">Informatica
         de Gestão</option>
         <option value="Contabilidade">Contabilidade</option>
         <option value="Gestão empresarial">Gest_empresarial</option>
         <option value="Recursos Humanos">Recursos Humanos</option>
        </select>
        
        </label>
        <label for="sexo">Sexo:<br>
            <select name="sexo" id="sexo" required>
            <option value="">escolha</option>
            <option value="M">Masculino</option>
            <option value="F">Femenino</option>
            <option value="Outro">A definir</option>
        </select>
        
        </label>
        <label for="classe">Classe:<br>
            <select name="classe" id="classe" required>
            <option value="">Escolha</option>
            <option value="10">10ª</option>
            <option value="11">11ª</option>
            <option value="12">12ª</option>
            <option value="13">13ª</option>
        </select>
        
        </label>
        </article>
         <label for="foto">
            <i class="fa fa-file" style="font-size:14px; padding:2px;"></i>
            <p> Clique para enviar o certificado</p>
            <input type="file" name="numero_foto" acept=".jpg.jpeg.png" required hidden style="text-align:center;" id="foto">
        </label><br> 
        <article class="form_btn">
            <button type="submit"> Finalizar inscrição</button>
        </article>
    </form><br><br>  
    <footer class="foot_cadastre">
         <p class="slr">© 2026 IMPGQ-Todos os direitos reservados</p>

    </footer>
    <script src="../script/script.js"></script>
</body>
</html>
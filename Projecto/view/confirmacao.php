
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirmação de Matrícula | I.M.P.P.Q.</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
    <link rel="stylesheet" href="../materiais/estilos.css">
</head>
<body>

    <div id="confirmacao">

        <!-- Cabeçalho partilhado -->
        <?php include("../reutilizaveis/cabecalho.php"); ?>

        <!-- Conteúdo principal -->
        <main class="principal">

            <!-- Navegação -->
            <div class="caminho">
                <a href="Home.php">Início</a>
                <span>/</span>
                <span>Confirmação de matrícula</span>
            </div>

            <!-- Introdução -->
            <section class="introducao">

                <div class="icone-principal">
                    <span>🎓</span>
                </div>

                <h1>Confirmação de Matrícula</h1>

                <p>
                    Confirme os seus dados e indique a classe e o ano
                    lectivo em que pretende continuar os seus estudos.
                </p>

            </section>

            <!-- Formulário de confirmação -->
            <section class="cartao">

                <form action="#" method="post">

                    <!-- Dados do aluno -->
                    <div class="titulo-seccao">

                        <span class="icone-seccao">👤</span>

                        <div>
                            <h2>Dados do aluno</h2>
                            <p>Consulte os seus dados registados.</p>
                        </div>

                    </div>

                    <div class="campo">
                        <label for="nome">Nome completo</label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            value=""
                            placeholder="Nome Completo"
                        
                        >
                    </div>

                    <div class="campos-duplos">

                        <div class="campo">
                            <label for="curso">Curso actual</label>

                            <input
                                type="text"
                                id="curso"
                                name="curso"
                                value=""
                                placeholder="curso atual"
                        
                            >
                        </div>

                        <div class="campo">
                            <label for="classe_atual">Classe actual</label>

                            <input
                                type="text"
                                id="classe_atual"
                                name="classe"
                                value="10.ª classe"
                            
                            >
                        </div>

                    </div>

                    <div class="separador"></div>

                    <!-- Dados da confirmação -->
                    <div class="titulo-seccao">

                        <span class="icone-seccao">📅</span>

                        <div>
                            <h2>Dados da confirmação</h2>
                            <p>
                                Indique como pretende continuar os seus estudos.
                            </p>
                        </div>

                    </div>

                    <!-- Ano lectivo -->
                    <div class="campo">
                        <label for="ano_lectivo">
                            Ano lectivo pretendido
                        </label>

                        <select
                            id="ano_lectivo"
                            name="ano_lectivo"
                            required
                        >
                            <option value="">
                                Seleccione o ano lectivo
                            </option>

                            <option value="2027/2028">
                                2027/2028
                            </option>

                            <option value="2028/2029">
                                2028/2029
                            </option>
                        </select>
                    </div>

                    <!-- Classe pretendida -->
                    <div class="campo">
                        <label for="classe_pretendida">
                            Classe a frequentar
                        </label>

                        <select
                            id="classe_pretendida"
                            name="classe_pretendida"
                            required
                        >
                            <option value="">
                                Seleccione a classe
                            </option>

                            <option value="10.ª classe">
                                10.ª classe
                            </option>

                            <option value="11.ª classe">
                                11.ª classe
                            </option>

                            <option value="12.ª classe">
                                12.ª classe
                            </option>

                            <option value="13.ª classe">
                                13.ª classe
                            </option>
                        </select>
                    </div>

                    <!-- Aviso -->
                    <div class="aviso">

                        <span class="aviso-icone">ⓘ</span>

                        <div>
                            <h3>Verifique antes de confirmar</h3>

                            <p>
                                Certifique-se de que seleccionou o ano
                                lectivo e a classe correctos, de acordo
                                com a sua progressão escolar.
                            </p>
                        </div>

                    </div>

                    <!-- Botão -->
                    <button
                        type="submit"
                        class="botao-confirmar"
                    >
                        Confirmar matrícula
                    </button>

                    <p class="nota">
                        A sua confirmação será submetida para registo.
                    </p>

                </form>

            </section>

            <!-- Segurança -->
            <div class="seguranca">
                <span>✓</span>

                <p>
                    Os seus dados devem ser tratados com segurança.
                </p>
            </div>

        </main>

        <!-- Rodapé -->
        <footer class="rodape">
            <p>
                &copy; 2027 I.M.P.P.Q. — Excelência, dedicação e inovação.
            </p>
        </footer>

    </div>

</body>
</html>

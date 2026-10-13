<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        footer {
    width: 100%;
     min-height: 300px;
    background: var(--footer);
    padding: 45px 5% 20px;
    color: white;
}
   
.foot_container {
    width: 100%;
    max-width: 1200px;
    min-height: 200px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.3fr;
    gap: 40px;
    margin: 0 auto 30px;
    padding: 10px;
}
footer h3 {
    font-size: 13px;
    color: var(--fundo_principal);
    margin-bottom: 12px;
}
section[class="footer_child1"] h2 {
    font-size: 23px;
    color: #ffffff;
    margin-bottom: 3px;
}
section[class="footer_child1"] p {
    font-size: 11px;
    color: #fffcfcd2;
    margin-top: 10px;
    line-height: 1.5;
}
section[class="footer_child1"] article a {
    font-size: 19px;
    color: #fffcfcd2;
    line-height: 1.5;
    margin: 5px;
}
section[class="footer_child1"] .menu1 li {
    font-size: 9px;
    color: #fffcfcd2;
}
.footer_child2,
.footer_child3 {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 1px;
}
.footer_child2 ul,
.footer_child3 ul {
    padding: 0;
    margin: 0;
}
.footer_child2 li,
.footer_child3 li {
    list-style: none;
    margin-bottom: 7px;
}
.footer_child2 a,
.footer_child3 a {
    text-decoration: none;
    color: #fffcfcd2;
    font-size: 13px;
}
.footer_child2 a:hover,
.footer_child3 a:hover {
    color: var(--palavras_i);
}
.initial .ter::before {
    content: "•";
    display: inline-block;
    margin: 3px;
    font-size: 10px;
}
.footer_4 p {
    color: #fffcfcd2;
    font-size: 12px;
    margin-top: 5px;
    line-height: 1.6;
}
.slr {
    border-bottom: 1px solid rgba(255,255,255,.2);
    width: 90%;
    text-align: center;
    display: block !important;
    margin: 0 auto;
    padding-top: 15px;
    min-height: 30px;
    font-size: 11px;
    color: var(--fundo_sec);
}
        @media (max-width: 700px) {

    footer {
        padding: 35px 15px 20px;
    }
    .foot_container {
        width: 100%;
        grid-template-columns: 1fr 1fr;
        gap: 30px 20px;
        padding: 5px;
    }
    section[class="footer_child1"] {
        grid-column: span 2;
    }
    .footer_4 {
        grid-column: span 2;
    }
    .slr {
        width: 100%;
        font-size: 10px;
    }
}

    </style>
</head>
<body>
    <footer>
    <section class="foot_container">
        <section class="footer_child1">
            
        <h2>IMPGQ</h2>
       <ul class="menu1">
        <li>EXECELÊNCIA</li>
        <li class="ter">DEDICAÇÃO</li>
        <li class="ter">INOVAÇÃO</li>
        </ul>
        <P>Formando o futuro com Excelência,<br>dedicação e Inovação </P>
        <article>
          <a href=""> <i class="fa-brands fa-facebook"></i></a>
          <a href=""> <i class="fa-brands fa-instagram"></i></a> 
          <a href=""> <i class="fa-brands fa-whatsapp"></i></a>
                 

        </article>  
    </section>
    <section class="footer_child2">
        <h3>Links rapidos</h3>
        <ul>
         <li>
            <a href="">Inicio</a>
        </li>
        
        <li>
            <a href="">A escola</a>
        </li>
            
        <li>
            <a href="">Cursos</a>
        </li>
               
        <li>
            <a href="">Benefícios</a>
        </li>
        
        <li>
            <a href="https://wa.me/942252523">Contacto</a>
        </li>
        
    </ul>
    
</section>
    <section class="footer_child3">
        <h3>contacto</h3>
        <ul>
         <li>
            <a href="">9xx xxx xxx</a>
        </li>
        
        <li>
            <a href="">example@.com</a>
        </li>
            
        <li>
            <a href="">cacuaco, shalina</a>
        </li>
               
        
    </ul>
    </section>
    <section class="footer_4">
        <h3>Horario de atendimento</h3>
        <p>Segunda-Sexta: 7h30-17h00</p>
        <p>Sabado:8h00-11h00</p>
    </section>
    

    </section>
    <p class="slr">© 2026 IMPGQ-Todos os direitos reservados</p>
    
    
</footer>
</body>
</html>
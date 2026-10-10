<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <style>
     header {
width: min(100%, 900px);
margin: 0 auto 25px;
text-align: center;
}
/* .cadastre header > h1 {
color: var(--footer);
font-size: 32px;
margin-bottom: 8px;
}
.cadastre header > h2 {
color: var(--secoges_p);
font-size: 20px;
margin-bottom: 8px;
}
.cadastre header > p {
color: var(--text_sec);
font-size: 14px;
} */

    .header {
    width: 100%;
    min-height: 75px;
    margin: 0 auto 12px;
    background: var(--footer);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 15px;
    gap: 20px;
    color:white;
}

.t_E {
    display: flex;
    align-items: center;
    flex-direction: row;
}
.t_E img {
    /* object-fit: cover; */
}
.titulo h1 {
    font-size: var(--text-primary);
    color: var(--superficie);
}
.menu1 {
    display: flex;
    flex-direction: row;
    gap: 5px;
    list-style: none;
    font-size: 9px;
}
.navegar {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 15px;
    list-style: none;
}
.navegar a {
    text-decoration: none;
    color: white;
    font-size: 13px;
    padding: 7px;
}
.navegar a:hover {
    color: var(--destaques);
}
@media (max-width:692px){
    .header {
    width:99vw;
    min-height: 75px;
    margin:  0 auto;
    background: var(--footer);
    margin-right:30px;
    display: flex;
    flex-direction:column;
    align-items: center;
    justify-content: ;
    padding: 12px 15px;
    gap: 20px;
    color:white;
    
    border-top-left-radius:100px;
     border-bottom-right-radius:100px;
} 
.titulo{
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}
.navegar{
    display:flex;
    justify-content:center;
    width: 100%;
}
}
@media (max-width:700.5px){
    .header {
    width:99vw;
    min-height: 75px;
    margin:  0 auto;
    background: var(--footer);
    display: flex;
    flex-direction:column;
    align-items: center;
    justify-content: ;
    padding: 14px 17px;
    gap: 20px;
    color:white;
    border-top-left-radius:100px;
     border-top-right-radius:100px;
} 
.titulo{
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}
.navegar{
    display:flex;
    justify-content:center;
    width: 100%;
}
}

</style>

    <title>Document</title>
</head>
<body>
  <section class="header">
    <section class="t_E">
        <img src="../img/logo.jpeg" alt="logo" width="70px" height="50px" style="border-radius: 6px; margin-right: 16px;">
      <section class="titulo">
        <h1>IMPGQ</h1>
        <ul class="menu1">
            <li>EXECELÊNCIA</li>
            <li>DEDICAÇÃO</li>
            <li>INOVAÇÃO</li>
        </ul>
      </section>
      
      


    </section>
    <nav class="navegar">
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="">Consultas</a></li>
        <li><a href="">Contacto</a></li>
        <li><a href="Home.php" style="padding:9px; background:var(--footer); color:white; border-radius:5px;" >inicio</a></li>
    </nav>
</section>
    
</body>
</html>



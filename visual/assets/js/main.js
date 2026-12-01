let secoes = document.querySelectorAll(".inicio");

let ative = 0;

function mudarSecao() {
    secoes[ative].classList.remove("ative");

    ative++;

    if (ative >= secoes.length) {
        ative = 0;
    }

    secoes[ative].classList.add("ative");
}


let f = null;

function play() {
    if (f === null) {
        f = setInterval(mudarSecao, 5000);
    }
}

function pause() {
    clearInterval(f);
    f = null;
}


let start = document.querySelector("#play");
start.addEventListener("click", play);

let stop = document.querySelector("#pause");
stop.addEventListener("click", pause);


play();

const btn=document.querySelector("#mostrar");
const menu=document.querySelector(".navegar")

btn.addEventListener("click",()=>{
    menu.classList.toggle("visivel");
})
let data=document.querySelector("#current-year");
data.textContent=new Date().getFullYear();

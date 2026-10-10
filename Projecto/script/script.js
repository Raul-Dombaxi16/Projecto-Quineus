let foto=window.document.querySelector('#foto');
let btn=window.document.querySelector('button[type="submit"]');
console.log(foto)
foto.addEventListener("click",function() {
 btn.style.background.color="red";   
});
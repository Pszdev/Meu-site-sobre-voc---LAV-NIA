let imagens = document.querySelectorAll('.imagens')

let ImagemPrincipal = document.querySelector('#ImagemPrincipal')

imagens.forEach((imagem)=>{
    imagem.addEventListener("click", (event)=>{
        ImagemPrincipal.src = event.target.src
    })
})
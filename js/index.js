let btnsNav = document.querySelectorAll('.btns-nav');

btnsNav.forEach((ele)=>{
    ele.addEventListener('click',function(e){
        e.preventDefault();
        let alvo = e.target.getAttribute('alvo');
        alvo = document.getElementById(alvo)
        const posicao = alvo.getBoundingClientRect().top + window.scrollY;

        window.scrollTo({ top: posicao, behavior: 'smooth' });
    })
})









let perguntas = document.querySelectorAll('.pergunta-single');

perguntas.forEach((ele,index) => {
    ele.addEventListener('click',()=>{
        resposta = ele.querySelector('.resposta');
        resposta.classList.toggle('some');
    })
});



let menuBtn = document.querySelector('.menu-btn');
menuBtn.addEventListener('click',()=>{
    document.getElementById("menu-btn").classList.toggle("active");
    document.querySelector(".mobile").classList.toggle("active");
})

// modal

 // Seleciona os elementos
 const modal = document.getElementById('image-modal');
 const modalImage = document.getElementById('modal-image');
 const closeModal = document.querySelector('.close');
 const thumbnails = document.querySelectorAll('.thumbnail');
 
 // Abre o modal ao clicar na imagem
 thumbnails.forEach((thumbnail) => {
     thumbnail.addEventListener('click', () => {
         modal.style.display = 'flex'; // Mostra o modal
         modalImage.src = thumbnail.src; // Define a imagem do modal
     });
 });
 
 // Fecha o modal ao clicar no "X"
 closeModal.addEventListener('click', () => {
     modal.style.display = 'none';
 });
 
 // Fecha o modal ao clicar fora da imagem
 modal.addEventListener('click', (event) => {
     if (event.target === modal) {
         modal.style.display = 'none';
     }
 });
 



 const scrollProject = document.querySelector('#projetos-container');
 const projectSingle = document.querySelectorAll('.projeto-single')[0];
 const scrollAmountProject = projectSingle.clientWidth;
 const btnLeft = document.querySelector('.bullet-left');
 const btnRight = document.querySelector('.bullet-right');
console.log(scrollAmountProject)
 function updateButtons() {
     btnLeft.style.display = scrollProject.scrollLeft > 0 ? 'block' : 'none';
     btnRight.style.display = scrollProject.scrollLeft + scrollProject.clientWidth < scrollProject.scrollWidth ? 'block' : 'none';
 }

 btnLeft.addEventListener('click', () => {
    scrollProject.scrollBy({ left: -scrollAmountProject, behavior: 'smooth' });
 });


 btnRight.addEventListener('click', () => {
    scrollProject.scrollBy({ left: scrollAmountProject, behavior: 'smooth' });
 });

 scrollProject.addEventListener('scroll', updateButtons);

//  Inicializa os botões corretamente
//  updateButtons();


const scrollContainer = document.querySelector('.servicos-wraper');
const servicoSingle = document.querySelectorAll('.servicos-single')[0];
const scrollAmount = servicoSingle.clientWidth + 50; // Distância do scroll ao clicar

setInterval(()=>{
    scrollContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' });

    if(scrollContainer.scrollLeft + scrollContainer.clientWidth >= scrollContainer.scrollWidth - 1){
        scrollContainer.scrollBy({ left: -5000, behavior: 'smooth' });
    }
},3000)

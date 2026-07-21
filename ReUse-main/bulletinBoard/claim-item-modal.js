const openModalButtons = document.querySelectorAll('.confirm-btn');

openModalButtons.forEach(button=> {
    button.addEventListener('click',()=>{

        const modal = button.nextElementSibling;

        if (modal && modal.tagName === 'DIALOG'){
            modal.showModal();
        }
    })
})


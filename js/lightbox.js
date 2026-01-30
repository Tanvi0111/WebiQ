const portfolioItems = document.querySelectorAll('.portfolio-item img');
const lightbox = document.createElement('div');
lightbox.id = 'lightbox';
document.body.appendChild(lightbox);

portfolioItems.forEach(img => {
    img.addEventListener('click', e => {
        lightbox.style.display = 'flex';
        const lightboxImg = document.createElement('img');
        lightboxImg.src = img.src;
        lightbox.innerHTML = '';
        lightbox.appendChild(lightboxImg);
    });
});

lightbox.addEventListener('click', e => {
    if(e.target !== e.currentTarget) return;
    lightbox.style.display = 'none';
});

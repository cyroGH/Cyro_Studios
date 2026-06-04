document.querySelectorAll('.product-section').forEach(section => {
    const mainImage = section.querySelector('.main-image-img');
    const thumbnails = section.querySelectorAll('.thumb-img');

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', () => {
            mainImage.src = thumbnail.src;
        });
    });
});
// js/index.js
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length === 0) return; // Exit if no slides

    const prevButton = document.querySelector('.slider-prev');
    const nextButton = document.querySelector('.slider-next');
    let currentIndex = 0;
    let slideInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    }

    function startSlider() {
        // Clear existing interval before starting a new one
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 7000); // Change slide every 7 seconds
    }

    if (nextButton && prevButton) {
        nextButton.addEventListener('click', () => {
            nextSlide();
            startSlider(); // Reset interval on manual click
        });

        prevButton.addEventListener('click', () => {
            prevSlide();
            startSlider(); // Reset interval on manual click
        });
    }

    // Initial setup
    showSlide(currentIndex);
    startSlider();
});
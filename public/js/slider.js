document.addEventListener('DOMContentLoaded', function () {
  const slider = document.querySelector('.slider');
  const slidesTrack = document.querySelector('.slides');
  const slides = document.querySelectorAll('.slides a');
  const prevBtn = document.querySelector('.nav-btn.prev');
  const nextBtn = document.querySelector('.nav-btn.next');

  if (!slidesTrack || slides.length === 0) return;

  // Если в карусели только 1 игра, стрелки не нужны
  if (slides.length <= 1) return;

  let currentIndex = 0;
  let autoPlayInterval = null;

  function updateSlider() {
      slidesTrack.style.transform = `translateX(-${currentIndex * 100}%)`;
  }

  function nextSlide() {
      currentIndex = (currentIndex + 1) % slides.length;
      updateSlider();
  }

  function prevSlide() {
      currentIndex = (currentIndex - 1 + slides.length) % slides.length;
      updateSlider();
  }

  function startAutoPlay() {
      stopAutoPlay();
      autoPlayInterval = setInterval(nextSlide, 5000);
  }

  function stopAutoPlay() {
      if (autoPlayInterval) {
          clearInterval(autoPlayInterval);
          autoPlayInterval = null;
      }
  }

  if (nextBtn) {
      nextBtn.addEventListener('click', function () {
          nextSlide();
          startAutoPlay();
      });
  }

  if (prevBtn) {
      prevBtn.addEventListener('click', function () {
          prevSlide();
          startAutoPlay();
      });
  }

  // Ставим автопрокрутку на паузу, пока курсор на слайдере
  if (slider) {
      slider.addEventListener('mouseenter', stopAutoPlay);
      slider.addEventListener('mouseleave', startAutoPlay);
  }

  startAutoPlay();
});
document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('#review-star-picker img');
    const ratingInput = document.querySelector('#review-rating-value');
  
    if (!stars.length || !ratingInput) return;
  
    stars.forEach(star => {
        star.addEventListener('click', function () {
            const score = parseInt(this.getAttribute('data-score'), 10);
            ratingInput.value = score;
  
            stars.forEach((s, idx) => {
                s.style.opacity = (idx < score) ? '1' : '0.25';
            });
        });
    });
  });
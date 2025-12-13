document.addEventListener('DOMContentLoaded', function() {
    const ratingInputs = document.querySelectorAll('.star_rating input[type="radio"]');
    const ratingLabels = document.querySelectorAll('.star_rating label');
    const ratingValue = document.getElementById('rating-value');
    let selected = 0;

    // Actualizează la selectare (click)
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            selected = this.value;
            ratingValue.textContent = selected + '/5';
        });
    });
});
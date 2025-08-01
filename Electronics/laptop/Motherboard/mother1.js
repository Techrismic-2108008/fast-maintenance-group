let currentSlide = 0;

function showSlide(index) {
    const slides = document.querySelectorAll('.carousel-images img');
    if (index >= slides.length) {
        currentSlide = 0;
    } else if (index < 0) {
        currentSlide = slides.length - 1;
    } else {
        currentSlide = index;
    }
    const offset = -currentSlide * 100; // Move left by 100% for each slide
    document.querySelector('.carousel-images').style.transform = `translateX(${offset}%)`;
}

function changeSlide(n) {
    showSlide(currentSlide + n);
}

// Automatically change slide every 5 seconds
setInterval(() => {
    changeSlide(1);
}, 2000);








document.querySelectorAll('.qa-button').forEach(button => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        answer.style.maxHeight = answer.style.maxHeight ? null : answer.scrollHeight + 'px';
    });
});












// Select DOM elements
const stars = document.querySelectorAll('.star');
const ratingDisplay = document.querySelector('.rating-display');
const reviewForm = document.getElementById('review-form');
const reviewsContainer = document.querySelector('.reviews');

// Initialize rating
let rating = 0;

// Star click event
stars.forEach((star, index) => {
    star.addEventListener('click', () => {
        rating = index + 1;
        updateStarSelection();
    });
});

// Function to update star selection
function updateStarSelection() {
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('selected');
        } else {
            star.classList.remove('selected');
        }
    });
}

// Handle form submission
reviewForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    const reviewText = reviewForm.querySelector('textarea').value;

    if (rating > 0 && reviewText) {
        addReview(rating, reviewText);
        reviewForm.reset();
        rating = 0;
        updateStarSelection();
    } else {
        alert('Please provide a rating and a review.');
    }
});

// Function to add a review
function addReview(rating, text) {
    const review = document.createElement('div');
    review.classList.add('review');
    review.innerHTML = `
        <h4>Rating: ${rating} ★</h4>
        <p>${text}</p>
    `;
    reviewsContainer.appendChild(review);
}






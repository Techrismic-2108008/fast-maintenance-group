const button = document.getElementById('loginButton');
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const errorMessage = document.getElementById('errorMessage');

let isMoving = false; // Flag to track if the button is moving

button.addEventListener('mouseover', function() {
    // Only move the button if the fields are not filled and it's not already moving
    if ((!emailInput.value || !passwordInput.value) && !isMoving) {
        moveButton();
    }
});

button.addEventListener('click', function() {
    if (!emailInput.value || !passwordInput.value) {
        errorMessage.classList.remove('hidden');
        // Keep moving the button when trying to click
        moveButton();
    } else {
        errorMessage.classList.add('hidden');
        // Proceed with login
        alert('Logging in...');
    }
});

function moveButton() {
    isMoving = true; // Set moving flag
    const container = document.querySelector('.container');
    const maxX = container.clientWidth - button.clientWidth - 20; // Adjust for padding
    const maxY = container.clientHeight - button.clientHeight - 20; // Adjust for padding
    
    const randomX = Math.floor(Math.random() * maxX);
    const randomY = Math.floor(Math.random() * maxY);
    
    // Use a CSS transition for smooth movement
    button.style.transition = 'left 0.25s ease, top 0.25s ease'; // Faster movement
    button.style.position = 'absolute';
    button.style.left = randomX + 'px';
    button.style.top = randomY + 'px';
    
    // Disable the button temporarily
    button.disabled = true;

    // Re-enable the button after the movement is complete
    setTimeout(() => {
        button.disabled = false;
        isMoving = false; // Reset moving flag
    }, 300); // Match this duration with the transition time
}

// Ensure button is disabled on mouseover while moving
button.addEventListener('mouseover', function() {
    if (isMoving) {
        button.disabled = true;
    }
});
// Get modal element
const modal = document.getElementById("modal");

// Get open modal button
const openModal = document.getElementById("openModal");

// Get close button
const closeButton = document.getElementsByClassName("close")[0];

// Open modal event
openModal.onclick = function() {
    modal.style.display = "block";
}

// Close modal event
closeButton.onclick = function() {
    modal.style.display = "none";
}

// Close modal when clicking outside of modal content
window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// Optional: Confirm button action
document.getElementById("confirm").onclick = function() {
    alert("Confirmed!");
    modal.style.display = "none";
}














 

function toggleDropdown() {
    event.stopPropagation();
    const dropdown = document.getElementById('job-search-dropdown');
    dropdown.classList.toggle('show'); // Toggle the 'show' class
    updateDropdownItems(dropdown);
}

function updateDropdownItems(dropdown) {
    const items = dropdown.querySelectorAll('li');

    if (dropdown.classList.contains('show')) {
        dropdown.style.display = 'block';

        // Stagger the appearance of each item
        items.forEach((item, index) => {
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'scale(1)'; 
            }, index * 100); 
        });
    } else {
        // Reset styles when hiding
        items.forEach(item => {
            item.style.opacity = '0'; 
            item.style.transform = 'scale(0.5)';
        });
        // Delay hiding the dropdown to allow the animations to finish
        setTimeout(() => {
            dropdown.style.display = 'none'; 
        }, items.length * 100); 
    }
}





function toggleMenu() {
    const navLinks = document.getElementById('nav-links');
    navLinks.classList.toggle('active');
}

window.onclick = function(event) {
    if (!event.target.matches('.dropdown-arrow')) {
        const dropdowns = document.querySelectorAll('.dropdown');
        dropdowns.forEach(drop => drop.classList.remove('show'));
    }
};

// Close dropdown when clicking outside
document.addEventListener('click', (event) => {
    const dropdown = document.getElementById('job-search-dropdown');
    const arrow = document.querySelector('.dropdown-arrow');

    if (!dropdown.contains(event.target) && !arrow.contains(event.target)) {
        dropdown.classList.remove('show');
        updateDropdownItems(dropdown);
    }
});




// features section
document.querySelectorAll('.faq-title').forEach(item => {
    item.addEventListener('click', () => {
        const content = item.nextElementSibling;
        const arrow = item.querySelector('.arrow');
        
        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            content.style.marginTop = '0'; 
            arrow.style.transform = 'rotate(0deg)';
        } else {
            content.style.maxHeight = content.scrollHeight + "px"; 
            content.style.marginTop = '10px';
            arrow.style.transform = 'rotate(180deg)';
        }
    });
});





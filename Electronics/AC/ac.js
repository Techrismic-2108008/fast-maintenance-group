let next = document.querySelector('.next')
let prev = document.querySelector('.prev')

next.addEventListener('click', function(){
    let items = document.querySelectorAll('.item')
    document.querySelector('.slide').appendChild(items[0])
})

prev.addEventListener('click', function(){
    let items = document.querySelectorAll('.item')
    document.querySelector('.slide').prepend(items[items.length - 1]) // here the length of items = 6
})













// // Get elements
// const menuToggle = document.getElementById('menu-toggle');
// const navLinks = document.getElementById('nav-links');

// // Add click event to toggle button
// menuToggle.addEventListener('click', () => {
//     navLinks.classList.toggle('active');
// });








 
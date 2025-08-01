
document.addEventListener("DOMContentLoaded", function() {
    const fullText = "Pack your bags, ";       // let’s explore together
    const pageText = "The world is calling!"; 
    const typingElement = document.getElementById("headerTyping");
    let index = 0;


    function typeFirstPart() {
        if (index < fullText.length) {
            typingElement.innerHTML += fullText.charAt(index);
            index++;
            setTimeout(typeFirstPart, 150); 
        } else {

            typePageText();
        }
    }


    function typePageText() {
        const pageSpan = `<span class='page-text'>${pageText}</span>`;
        typingElement.innerHTML += pageSpan;
    }
    typeFirstPart(); 
});




// Service Items

const serviceItems = document.querySelectorAll('.service-item');

    serviceItems.forEach(item => {
        item.addEventListener('click', () => {
            const serviceName = item.querySelector('h3').textContent;
            alert(`You selected: ${serviceName}`);
        });
    });
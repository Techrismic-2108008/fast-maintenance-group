const bars = document.querySelector(".bar");
const close = document.querySelector(".close");
const menu = document.querySelector(".menu");


bars.addEventListener("click", () => {
    menu.classList.add("active");
    gsap.from(".menu", { opacity: 0, duration: 0.3 });
    gsap.from(".menu ul", { opacity: 0, x: -300 });
});


close.addEventListener("click", () => {
    menu.classList.remove("active");
});


function animateContent(selectors) {
    selectors.forEach(selector => {
        gsap.to(selector, {
            y: 30,
            duration: 0.1,
            opacity: 1,
            delay: 0.2,
            stagger: 0.2,
            ease: "power2.out",
        });
    });
}


function scrollTriggerAnimation(triggerSelector, boxSelectors) {
    const timeline = gsap.timeline({
        scrollTrigger: {
            trigger: triggerSelector,
            start: "top 50%",
            end: "top 80%",
            scrub: 1,
        },
    });

    boxSelectors.forEach(boxSelector => {
        timeline.to(boxSelector, {
            y: 0,
            duration: 1,
            opacity: 1,
        });
    });
}


function swipeAnimation(triggerSelector, boxSelectors) {
    const timeline = gsap.timeline({
        scrollTrigger: {
            trigger: triggerSelector,
            start: "top 50%",
            end: "top 100%",
            scrub: 3,
        },
    });

    boxSelectors.forEach(boxSelector => {
        timeline.to(boxSelector, {
            x: 0,
            duration: 1,
            opacity: 1,
        });
    });
}


function galleryAnimation(triggerSelector, boxSelectors) {
    const timeline = gsap.timeline({
        scrollTrigger: {
            trigger: triggerSelector,
            start: "top 100%",
            end: "bottom 100%",
            scrub: 1,
        },
    });

    boxSelectors.forEach(boxSelector => {
        timeline.to(boxSelector, {
            y: 0,
            opacity: 1,
            duration: 1,
        });
    });
}


document.addEventListener('DOMContentLoaded', function () {

    animateContent([".header .content-hum-jio-lebel-container h5", ".header .content-hum-jio-lebel-container h1", ".header .content-hum-jio-lebel-container p", ".header .content-hum-jio-lebel-container .search"]);


    scrollTriggerAnimation(".hum-jio-lebel", [".hum-jio-lebel .box1", ".hum-jio-lebel .box2", ".hum-jio-lebel .box3"]);
    scrollTriggerAnimation(".article", [".article .label", ".article .heading"]);
    swipeAnimation(".jhik-jio", [".jhik-jio .heading", ".jhik-jio .content-hum-jio-lebel-container"]);


    const destinationsGallery = Array.from({ length: 15 }, (_, i) => `.jhik-jio .lebel-services .box${i + 1}`);
    galleryAnimation(".jhik-jio .lebel-services", destinationsGallery);






    const searchInput = document.getElementById('searchInput');
    const servicesContainer = document.getElementById('servicesContainer');
    const services = servicesContainer.getElementsByClassName('box');

    searchInput.addEventListener('input', function () {
        const filter = searchInput.value.toLowerCase();
        let matchFound = false;


        Array.from(services).forEach(service => {
            const serviceText = service.getElementsByClassName('text')[0].innerText.toLowerCase();
            if (serviceText.includes(filter) && filter) {
                service.style.display = '';
                matchFound = true;
            } else {
                service.style.display = 'none';
            }
        });


        if (matchFound) {
            servicesContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

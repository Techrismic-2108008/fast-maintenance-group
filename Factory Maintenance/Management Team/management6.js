// Initialize ScrollReveal
const sr = ScrollReveal({
    origin: 'top',
    distance: '50px',
    duration: 1000,
    delay: 0,
    rotate: { x: 0, y: 0, z: 0 },
    opacity: 0,
    scale: 1,
    easing: 'cubic-bezier(0.5, 0, 0, 1)',
  });
  
//   // Animate navigation bar
//   sr.reveal('.nav-bar', {
//     delay: 0,
//     origin: 'top',
//   });
  
  // Animate sections
  sr.reveal('.sec-1', {
    delay: 200,
    origin: 'top',
  });
  
  sr.reveal('.sec-2', {
    delay: 400,
    origin: 'top',
  });
  
  // Animate section 2 content
  sr.reveal('.sec-2-cnt-1', {
    delay: 600,
    origin: 'top',
  });
  
  sr.reveal('.sec-2-cnt-2', {
    delay: 800,
    origin: 'top',
  });
  
  sr.reveal('.sec-2-cnt-3', {
    delay: 1000,
    origin: 'top',
  });
  
  sr.reveal('.sec-2-cnt-4', {
    delay: 1200,
    origin: 'top',
  });
  sr.reveal('.sec-2-cnt-5', {
    delay: 1200,
    origin: 'top',
  });
  sr.reveal('.sec-2-cnt-6', {
    delay: 1200,
    origin: 'top',
  });
  
//   // Animate footer
//   sr.reveal('.sec-foot', {
//     delay: 1400,
//     origin: 'top',
//   });
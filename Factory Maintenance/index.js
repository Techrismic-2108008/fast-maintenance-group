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
  
 
  
  // Animate sections
  sr.reveal('.sec-1', {
    delay: 200,
    origin: 'top',
  });
  
  sr.reveal('.sec-1-cnt-1', {
    delay: 400,
    origin: 'top',
  });
  
  // Animate section 2 content
  sr.reveal('.sec-1-cnt-2', {
    delay: 600,
    origin: 'top',
  });
  
  sr.reveal('.sec-1-cnt-3', {
    delay: 800,
    origin: 'top',
  });
  
  sr.reveal('.sec-1-head', {
    delay: 300,
    origin: 'top',
  });
  
  sr.reveal('.sec-2-cnt-4', {
    delay: 1200,
    origin: 'top',
  });
  
 
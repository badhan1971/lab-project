// Smooth scrolling for navigation
document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const targetId = link.getAttribute('href').substring(1);
    document.getElementById(targetId).scrollIntoView({
      behavior: 'smooth'
    });
  });
});

// Scroll reveal animations
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.2 });

document.querySelectorAll('.content-section, .portfolio-card, .banner-section').forEach(el => {
  el.classList.add('hidden');
  observer.observe(el);
});

// Mobile menu toggle
const navToggleBtn = document.createElement('button');
navToggleBtn.className = 'nav-toggle';
navToggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
document.querySelector('header nav').prepend(navToggleBtn);

navToggleBtn.addEventListener('click', () => {
  document.querySelector('.nav-links').classList.toggle('show-menu');
  navToggleBtn.classList.toggle('active');
});

// Contact form feedback
const contactForm = document.querySelector('#contact form');
contactForm.addEventListener('submit', e => {
  e.preventDefault();
  alert('Thank you for your message! I will get back to you soon.');
  contactForm.reset();
});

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
  e.preventDefault(); // keep this
  const formData = new FormData(contactForm);

  fetch('contact.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      alert('Thank you! Your message has been sent.');
      contactForm.reset();
    } else {
      alert('Error sending message: ' + (data.message || 'Try again later'));
    }
  })
  .catch(err => {
    console.error(err);
    alert('Network error. Please try later.');
  });
});


// CV java part
function generateCV() {
  const name = document.getElementById("cvName").value;
  const email = document.getElementById("cvEmail").value;
  const phone = document.getElementById("cvPhone").value;
  const skills = document.getElementById("cvSkills").value;
  const experience = document.getElementById("cvExperience").value;
  const style = document.getElementById("cvStyle").value;
  const preview = document.getElementById("cvPreview");

  if (!name || !email || !phone) {
    alert("Please fill all required fields!");
    return;
  }

  let template = `
    <div class="${style}">
      <h2>${name}</h2>
      <p><strong>Email:</strong> ${email}</p>
      <p><strong>Phone:</strong> ${phone}</p>
      <h3>Skills</h3>
      <p>${skills}</p>
      <h3>Experience</h3>
      <p>${experience}</p>
    </div>
  `;

  preview.innerHTML = template;
  preview.classList.remove("hidden");
  window.scrollTo({ top: preview.offsetTop, behavior: "smooth" });
}

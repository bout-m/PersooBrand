// menu 
const toggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

if (toggle && navLinks) {
  toggle.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });
}

// btn up
const btnUp = document.getElementById('button-up');

if (btnUp) {
  window.addEventListener('scroll', () => {
    if (window.scrollY >= 400) {
      btnUp.style.display = 'block';
    } else {
      btnUp.style.display = 'none';
    }
  });

  btnUp.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      left: 0,
      behavior: 'smooth'
    });
  });
}

// faq 
const allCross = document.querySelectorAll('.visible-pannel img');
allCross.forEach(element => {
  element.addEventListener('click', function () {
    const currentPanel = this.parentNode.nextElementSibling;
    const height = currentPanel.scrollHeight;

    if (this.src.includes('croix')) {
      this.src = 'img/minus.svg';
      gsap.to(currentPanel, { duration: 0.3, height: height , opacity: 1, padding: '20px 15px' });
    } else {
      this.src = 'img/croix.svg';
      gsap.to(currentPanel, { duration: 0.3, height: 0, opacity: 0, padding: '0 15px' });
    }
  });
});

require('./bootstrap');

import Alpine from 'alpinejs'
window.Alpine = Alpine
Alpine.start()

document.addEventListener("DOMContentLoaded", () => {
  const boxes = document.querySelectorAll(".step-box");

  boxes.forEach(box => {
    box.addEventListener("click", () => {
      box.classList.add("scale-110", "bg-yellow-100");

      setTimeout(() => {
        box.classList.remove("scale-110", "bg-yellow-100");
      }, 300);
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  const steps = document.querySelectorAll('.step-box');

  steps.forEach((step) => {
    step.addEventListener('click', () => {
      step.classList.add('animate-ping-once');

      // Hilangkan animasi setelah selesai supaya bisa di-trigger ulang
      setTimeout(() => {
        step.classList.remove('animate-ping-once');
      }, 500); // sesuaikan durasi dengan animasi Tailwind (500ms)
    });
  });
});


  document.addEventListener('DOMContentLoaded', function () {
    const loginNotice = document.getElementById('loginNotice');

    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          loginNotice.classList.remove('opacity-0', 'translate-y-4');
          loginNotice.classList.add('opacity-100', 'translate-y-0');
          observer.unobserve(loginNotice); // hanya sekali
        }
      });
    }, {
      threshold: 0.1
    });

    observer.observe(loginNotice);
  });


const slider = document.querySelector('#galeri-scroll');
let isDown = false;
let startX;
let scrollLeft;

slider?.addEventListener('mousedown', (e) => {
  isDown = true;
  slider.classList.add('cursor-grabbing');
  startX = e.pageX - slider.offsetLeft;
  scrollLeft = slider.scrollLeft;
});

slider?.addEventListener('mouseleave', () => {
  isDown = false;
  slider.classList.remove('cursor-grabbing');
});

slider?.addEventListener('mouseup', () => {
  isDown = false;
  slider.classList.remove('cursor-grabbing');
});

slider?.addEventListener('mousemove', (e) => {
  if (!isDown) return;
  e.preventDefault();
  const x = e.pageX - slider.offsetLeft;
  const walk = (x - startX) * 2;
  slider.scrollLeft = scrollLeft - walk;
});

function scrollLeft() {
  const container = document.getElementById("scroll-container");
  container.scrollBy({
    left: -300,
    behavior: "smooth"
  });
}

function scrollRight() {
  const container = document.getElementById("scroll-container");
  container.scrollBy({
    left: 300,
    behavior: "smooth"
  });
}

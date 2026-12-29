/* Elegance Salon — public-site motion only. */
document.addEventListener('DOMContentLoaded', () => {
  const items = document.querySelectorAll('.reveal-on-scroll');
  if (!items.length) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    items.forEach(el => el.classList.add('is-visible'));
    return;
  }
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  items.forEach(el => observer.observe(el));
});


// Public interaction polish
const toast=document.getElementById('publicToast');
if(toast){setTimeout(()=>{toast.style.transition='opacity .35s ease, transform .35s ease';toast.style.opacity='0';toast.style.transform='translateY(-8px)';setTimeout(()=>toast.remove(),380)},6500);}
if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
 document.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{const id=a.getAttribute('href');if(id&&id!=='#'&&document.querySelector(id)){e.preventDefault();document.querySelector(id).scrollIntoView({behavior:'smooth',block:'start'});}}));
}

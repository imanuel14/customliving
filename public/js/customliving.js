// Hero slider
(() => {
  const slides = document.querySelectorAll('.hero__slide');
  const dots = document.querySelectorAll('.hero__dots button');
  if (!slides.length) return;
  let i = 0, timer;
  const show = n => {
    i = (n + slides.length) % slides.length;
    slides.forEach((s, k) => s.classList.toggle('is-active', k === i));
    dots.forEach((d, k) => d.classList.toggle('is-active', k === i));
  };
  const auto = () => { clearInterval(timer); timer = setInterval(() => show(i + 1), 5000); };
  document.querySelector('.hero__btn--next').onclick = () => { show(i + 1); auto(); };
  document.querySelector('.hero__btn--prev').onclick = () => { show(i - 1); auto(); };
  dots.forEach((d, k) => d.onclick = () => { show(k); auto(); });
  auto();
})();

// Menu mobile
const burger = document.querySelector('.burger');
const nav = document.querySelector('.nav');
burger?.addEventListener('click', () => {
  const open = nav.classList.toggle('is-open');
  burger.setAttribute('aria-expanded', open);
});
nav?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => nav.classList.remove('is-open')));
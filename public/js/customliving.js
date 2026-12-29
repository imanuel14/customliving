/* Custom Living: skrip halaman publik. Vanilla JS, tanpa library. */

/* ---------------------------------------------------------
   1) Menu mobile
   --------------------------------------------------------- */
(() => {
  const burger = document.querySelector('.burger');
  const nav = document.querySelector('.nav');
  if (!burger || !nav) return;

  const atur = (buka) => {
    nav.classList.toggle('is-open', buka);
    burger.setAttribute('aria-expanded', String(buka));
    burger.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
  };

  burger.addEventListener('click', () => atur(!nav.classList.contains('is-open')));
  nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => atur(false)));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      atur(false);
      burger.focus();
    }
  });
})();

/* ---------------------------------------------------------
   2) Hero slider
   --------------------------------------------------------- */
(() => {
  const hero = document.querySelector('[data-hero]');
  if (!hero) return;

  const slides = [...hero.querySelectorAll('[data-hero-slide]')];
  if (slides.length < 2) return;

  const dots   = [...hero.querySelectorAll('[data-hero-dot]')];
  const prev   = hero.querySelector('[data-hero-prev]');
  const next   = hero.querySelector('[data-hero-next]');
  const kurangiGerakan = window.matchMedia('(prefers-reduced-motion: reduce)');
  const JEDA = 5000;

  let i = 0;
  let timer = null;
  let dijeda = kurangiGerakan.matches; // pengguna "kurangi gerakan": tanpa putar otomatis
  let tertahan = false;                // sementara: kursor di atas atau fokus di dalam

  const tampil = (n) => {
    i = (n + slides.length) % slides.length;
    slides.forEach((s, k) => {
      const aktif = k === i;
      s.classList.toggle('is-active', aktif);
      s.setAttribute('aria-hidden', aktif ? 'false' : 'true');
    });
    dots.forEach((d, k) => {
      d.classList.toggle('is-active', k === i);
      if (k === i) d.setAttribute('aria-current', 'true');
      else d.removeAttribute('aria-current');
    });
  };

  const berhenti = () => { clearInterval(timer); timer = null; };

  const mulai = () => {
    berhenti();
    if (!dijeda && !tertahan && !document.hidden) {
      timer = setInterval(() => tampil(i + 1), JEDA);
    }
  };

  prev.addEventListener('click', () => { tampil(i - 1); mulai(); });
  next.addEventListener('click', () => { tampil(i + 1); mulai(); });
  dots.forEach((d, k) => d.addEventListener('click', () => { tampil(k); mulai(); }));

  // Jeda sementara saat kursor di atas atau fokus keyboard di dalam hero
  hero.addEventListener('mouseenter', () => { tertahan = true; berhenti(); });
  hero.addEventListener('mouseleave', () => { tertahan = false; mulai(); });
  hero.addEventListener('focusin',    () => { tertahan = true; berhenti(); });
  hero.addEventListener('focusout',   () => { tertahan = false; mulai(); });
  document.addEventListener('visibilitychange', mulai);

  // Keyboard: panah kiri dan kanan saat fokus ada di dalam hero
  hero.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { e.preventDefault(); tampil(i + 1); mulai(); }
    if (e.key === 'ArrowLeft')  { e.preventDefault(); tampil(i - 1); mulai(); }
  });

  // Geser dengan jari (mouse memakai tombol panah)
  let awalX = null;
  hero.addEventListener('pointerdown', (e) => {
    if (e.pointerType === 'mouse') return;
    awalX = e.clientX;
  });
  hero.addEventListener('pointerup', (e) => {
    if (awalX === null) return;
    const selisih = e.clientX - awalX;
    awalX = null;
    if (Math.abs(selisih) > 50) { tampil(i + (selisih < 0 ? 1 : -1)); mulai(); }
  });
  hero.addEventListener('pointercancel', () => { awalX = null; });

  tampil(0);
  mulai();
})();

/* ---------------------------------------------------------
   Notifikasi singkat setelah logout admin
   --------------------------------------------------------- */
(() => {
  const toast = document.querySelector('[data-toast]');
  if (!toast) return;

  const dismiss = toast.querySelector('[data-toast-dismiss]');
  const hide = () => toast.remove();
  const timer = window.setTimeout(hide, 6000);

  dismiss?.addEventListener('click', () => {
    window.clearTimeout(timer);
    hide();
  });
})();

/* ---------------------------------------------------------
   3) Slider katalog: tombol, sentuhan (bawaan browser), seret mouse, keyboard
   --------------------------------------------------------- */
(() => {
  const slider = document.querySelector('[data-slider]');
  if (!slider) return;

  const track = slider.querySelector('[data-slider-track]');
  const prev  = slider.querySelector('[data-slider-prev]');
  const next  = slider.querySelector('[data-slider-next]');
  const bar   = slider.querySelector('[data-slider-bar]');
  const kurangiGerakan = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Jarak satu langkah = lebar satu kartu + jarak antar kartu
  const langkah = () => {
    const kartu = track.querySelector('.slide-card');
    if (!kartu) return track.clientWidth;
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
    return kartu.getBoundingClientRect().width + gap;
  };

  const perbarui = () => {
    const maks = track.scrollWidth - track.clientWidth;
    slider.classList.toggle('is-scrollable', maks > 1);
    prev.disabled = track.scrollLeft <= 1;
    next.disabled = track.scrollLeft >= maks - 1;

    if (maks > 1) {
      bar.style.width = (track.clientWidth / track.scrollWidth) * 100 + '%';
      bar.style.transform = `translateX(${(track.scrollLeft / track.clientWidth) * 100}%)`;
    }
  };

  const geser = (arah) => track.scrollBy({
    left: arah * langkah(),
    behavior: kurangiGerakan.matches ? 'auto' : 'smooth',
  });

  prev.addEventListener('click', () => geser(-1));
  next.addEventListener('click', () => geser(1));

  track.addEventListener('scroll', () => requestAnimationFrame(perbarui), { passive: true });
  window.addEventListener('resize', perbarui);

  // Keyboard: panah kiri dan kanan saat daftar atau kartu difokuskan
  track.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { e.preventDefault(); geser(1); }
    if (e.key === 'ArrowLeft')  { e.preventDefault(); geser(-1); }
  });

  // Seret dengan mouse (sentuhan sudah ditangani langsung oleh browser)
  let sedangSeret = false, bergeser = false, mulaiX = 0, mulaiScroll = 0;

  track.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    sedangSeret = true;
    bergeser = false;
    mulaiX = e.clientX;
    mulaiScroll = track.scrollLeft;
  });

  window.addEventListener('pointermove', (e) => {
    if (!sedangSeret) return;
    const selisih = e.clientX - mulaiX;
    if (!bergeser && Math.abs(selisih) > 5) {
      bergeser = true;
      track.classList.add('is-dragging');
    }
    if (bergeser) track.scrollLeft = mulaiScroll - selisih;
  });

  const selesai = () => {
    if (!sedangSeret) return;
    sedangSeret = false;
    track.classList.remove('is-dragging'); // snap aktif lagi dan merapat ke kartu terdekat
  };
  window.addEventListener('pointerup', selesai);
  window.addEventListener('pointercancel', selesai);

  // Kartu adalah tautan WhatsApp: klik setelah menyeret tidak boleh membuka tautan
  track.addEventListener('click', (e) => {
    if (bergeser) { e.preventDefault(); e.stopPropagation(); bergeser = false; }
  }, true);

  // Cegah seret bawaan browser pada tautan dan gambar
  track.addEventListener('dragstart', (e) => e.preventDefault());

  perbarui();
})();

/* ---------------------------------------------------------
   4) Ticker produk: gerakkan satu salinan kartu tanpa duplikasi DOM
   --------------------------------------------------------- */
(() => {
  const ticker = document.querySelector('[data-product-ticker]');
  const track = ticker?.querySelector('[data-product-ticker-track]');
  const group = track?.querySelector('.product-ticker__group');

  if (!ticker || !track || !group || group.children.length < 2) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const duration = Number.parseFloat(getComputedStyle(ticker).getPropertyValue('--product-ticker-duration')) || 30;
  let frame = null;
  let lastTime = null;
  let offset = 0;
  let paused = false;

  const stop = () => {
    if (frame !== null) cancelAnimationFrame(frame);
    frame = null;
    lastTime = null;
  };

  const tick = (time) => {
    frame = null;

    if (paused || document.hidden || reducedMotion.matches) {
      lastTime = null;
      return;
    }

    if (lastTime !== null) {
      const firstCard = group.firstElementChild;
      const secondCard = firstCard.nextElementSibling;
      const step = secondCard.getBoundingClientRect().left - firstCard.getBoundingClientRect().left;

      if (step > 0) {
        const elapsed = Math.min(time - lastTime, 50) / 1000;
        const speed = group.getBoundingClientRect().width / duration;

        offset += elapsed * speed;

        if (offset >= step) {
          group.prepend(group.lastElementChild);
          offset -= step;
        }

        track.style.transform = `translate3d(${offset}px, 0, 0)`;
      }
    }

    lastTime = time;
    frame = requestAnimationFrame(tick);
  };

  const start = () => {
    if (frame === null && !paused && !document.hidden && !reducedMotion.matches) {
      frame = requestAnimationFrame(tick);
    }
  };

  const pause = () => {
    paused = true;
    stop();
  };

  const resume = () => {
    paused = false;
    start();
  };

  ticker.addEventListener('mouseenter', pause);
  ticker.addEventListener('mouseleave', resume);
  ticker.addEventListener('focusin', pause);
  ticker.addEventListener('focusout', (event) => {
    if (!ticker.contains(event.relatedTarget)) resume();
  });
  document.addEventListener('visibilitychange', () => {
    if (document.hidden) stop();
    else start();
  });
  reducedMotion.addEventListener('change', () => {
    if (reducedMotion.matches) stop();
    else start();
  });

  start();
})();
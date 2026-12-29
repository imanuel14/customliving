import { animate, hover, inView } from 'motion';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
let disposeAnimations = () => {};
let stopCardHover = () => {};
let stopCardEntrance = () => {};
let disconnectHeroObserver = () => {};

const startAnimations = () => {
  const disposePrevious = disposeAnimations;
  disposeAnimations = () => {};
  disposePrevious();
  stopCardHover();
  stopCardHover = () => {};
  stopCardEntrance();
  stopCardEntrance = () => {};
  disconnectHeroObserver();
  disconnectHeroObserver = () => {};

  if (reducedMotion.matches) {
    return;
  }

  const lenis = new Lenis({
    anchors: true,
    autoRaf: false,
    lerp: 0.09,
    smoothWheel: true,
  });
  const updateScroll = (time) => lenis.raf(time * 1000);

  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add(updateScroll);
  gsap.ticker.lagSmoothing(0);

  const cardCleanups = [];
  const stopEntranceAnimations = () => {
    cardCleanups.forEach((cleanup) => cleanup());
    cardCleanups.length = 0;
  };
  stopCardEntrance = stopEntranceAnimations;

  const context = gsap.context(() => {
    const splitIntoWords = (heading) => {
      if (heading.dataset.wordsSplit) {
        return heading.querySelectorAll('[data-heading-word]');
      }

      const accessibleText = heading.textContent.replace(/\s+/g, ' ').trim();
      const textNodes = [];
      const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);

      while (walker.nextNode()) {
        textNodes.push(walker.currentNode);
      }

      textNodes.forEach((textNode) => {
        const fragment = document.createDocumentFragment();

        textNode.nodeValue.split(/(\s+)/).forEach((part) => {
          if (!part || /^\s+$/.test(part)) {
            fragment.append(document.createTextNode(part));
            return;
          }

          const word = document.createElement('span');
          word.dataset.headingWord = '';
          word.setAttribute('aria-hidden', 'true');
          word.style.display = 'inline-block';
          word.textContent = part;
          fragment.append(word);
        });

        textNode.replaceWith(fragment);
      });

      heading.dataset.wordsSplit = 'true';
      heading.setAttribute('aria-label', accessibleText);
      heading.querySelectorAll('br').forEach((lineBreak) => lineBreak.setAttribute('aria-hidden', 'true'));

      return heading.querySelectorAll('[data-heading-word]');
    };

    document.querySelectorAll(
      '.h2, .material-library__intro h1, .custom-projects__intro h1, .material-detail__copy h1, .project-detail__header h1, .editorial-section-heading h2',
    ).forEach((heading) => {
      const words = splitIntoWords(heading);

      gsap.fromTo(
        words,
        { autoAlpha: 0, y: 18 },
        {
          autoAlpha: 1,
          duration: 0.55,
          ease: 'power2.out',
          stagger: 0.09,
          y: 0,
          scrollTrigger: {
            end: 'bottom 52%',
            scrub: 0.5,
            start: 'top 82%',
            trigger: heading,
          },
        },
      );
    });

    const cards = document.querySelectorAll(
      '.slide-card, .news-card, .material-specimen, .project-card, .project-featured, .material-piece, .project-piece',
    );

    cards.forEach((card, index) => {
      let hasAnimated = false;
      card.style.opacity = '0';
      card.style.transform = 'translateY(24px)';

      const stopObserving = inView(
        card,
        (element) => {
          if (hasAnimated) {
            return;
          }

          hasAnimated = true;
          animate(
            element,
            { opacity: 1, y: 0 },
            { delay: Math.min(index % 3, 2) * 0.08, duration: 0.65, ease: 'easeOut' },
          );
        },
        { amount: 0.15 },
      );

      cardCleanups.push(() => {
        stopObserving();
        card.style.removeProperty('opacity');
        card.style.removeProperty('transform');
      });
    });

    const hero = document.querySelector('[data-hero]');
    const slides = hero?.querySelectorAll('[data-hero-slide]');

    if (hero && slides?.length) {
      const animateActiveSlide = () => {
        const activeImage = hero.querySelector('[data-hero-slide].is-active img');

        if (activeImage) {
          gsap.fromTo(
            activeImage,
            { scale: 1.07 },
            { duration: 1.4, ease: 'power2.out', overwrite: 'auto', scale: 1.01 },
          );
        }
      };

      const slideObserver = new MutationObserver(animateActiveSlide);

      slides.forEach((slide) => {
        slideObserver.observe(slide, { attributeFilter: ['class'], attributes: true });
      });

      animateActiveSlide();
      disconnectHeroObserver = () => slideObserver.disconnect();
    }

    stopCardHover = hover(
      '.card, .material-specimen, .project-card, .project-featured, .material-piece, .project-piece',
      (element) => {
      const image = element.querySelector(
        '.card__img img, .material-specimen__image img, .project-card__image img, .project-featured__image img, .material-piece__image img, .project-piece__image img',
      );

      if (!image) {
        return;
      }

      const animation = animate(image, { scale: 1.07, y: -3 }, { duration: 0.32, ease: 'easeOut' });

      return () => {
        animation.stop();

        if (reducedMotion.matches) {
          image.style.removeProperty('transform');
          return;
        }

        animate(image, { scale: 1, y: 0 }, { duration: 0.24, ease: 'easeOut' });
      };
    });
  });

  const refreshScrollTriggers = () => ScrollTrigger.refresh();
  window.addEventListener('load', refreshScrollTriggers, { once: true });

  disposeAnimations = () => {
    window.removeEventListener('load', refreshScrollTriggers);
    stopCardHover();
    stopCardHover = () => {};
    stopCardEntrance();
    stopCardEntrance = () => {};
    disconnectHeroObserver();
    disconnectHeroObserver = () => {};
    gsap.killTweensOf(document.querySelectorAll('[data-hero-slide] img'));
    context.revert();
    gsap.ticker.remove(updateScroll);
    lenis.destroy();
  };
};

reducedMotion.addEventListener('change', startAnimations);
startAnimations();

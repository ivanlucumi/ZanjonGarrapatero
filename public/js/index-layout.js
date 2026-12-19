(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    try {
      localStorage.removeItem('cczg-mode');
      delete body.dataset.mode;
    } catch (_) {
      // Limpieza silenciosa de modo oscuro anterior.
    }

    // Sincronización dinámica de los 3 colores principales desde theme-colors.css
    try {
      const rootStyles = getComputedStyle(document.documentElement);
      const primaryHex = rootStyles.getPropertyValue('--brand-primary').trim();
      const secondaryHex = rootStyles.getPropertyValue('--brand-secondary').trim();
      const accentHex = rootStyles.getPropertyValue('--brand-accent').trim();

      if (primaryHex) {
        document.querySelectorAll('.triad-val-primary').forEach((el) => {
          el.textContent = primaryHex.toUpperCase();
        });
      }
      if (secondaryHex) {
        document.querySelectorAll('.triad-val-secondary').forEach((el) => {
          el.textContent = secondaryHex.toUpperCase();
        });
      }
      if (accentHex) {
        document.querySelectorAll('.triad-val-accent').forEach((el) => {
          el.textContent = accentHex.toUpperCase();
        });
      }
    } catch (_) {
      // Fallback silencioso si no se computan estilos.
    }

    const mediaModalElement = document.getElementById('mediaModal');
    let mediaModal = null;
    const getMediaModal = () => {
      if (!mediaModal && mediaModalElement && window.bootstrap?.Modal) {
        mediaModal = new bootstrap.Modal(mediaModalElement);
      }
      return mediaModal;
    };

    const mediaImage = document.getElementById('mediaImage');
    const mediaVideo = document.getElementById('mediaVideo');
    const mediaEmbedWrap = document.getElementById('mediaEmbedWrap');
    const mediaIframe = document.getElementById('mediaIframe');
    const mediaFallback = document.getElementById('mediaFallback');
    const mediaExternalLink = document.getElementById('mediaExternalLink');
    const mediaTitle = document.getElementById('mediaModalLabel');

    const resolveVideoEmbedUrl = (url) => {
      if (!url) return null;
      const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
      if (ytMatch && ytMatch[1]) {
        return `https://www.youtube.com/embed/${ytMatch[1]}?autoplay=1&rel=0`;
      }
      const vimeoMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
      if (vimeoMatch && vimeoMatch[1]) {
        return `https://player.vimeo.com/video/${vimeoMatch[1]}?autoplay=1`;
      }
      return null;
    };

    const resetMediaModal = () => {
      if (mediaImage) {
        mediaImage.hidden = true;
        mediaImage.removeAttribute('src');
      }
      if (mediaVideo) {
        mediaVideo.hidden = true;
        mediaVideo.pause();
        mediaVideo.removeAttribute('src');
      }
      if (mediaEmbedWrap) mediaEmbedWrap.hidden = true;
      if (mediaIframe) mediaIframe.src = '';
      if (mediaFallback) mediaFallback.hidden = true;
    };

    const showMediaFallback = (url) => {
      resetMediaModal();
      if (mediaFallback && mediaExternalLink) {
        mediaExternalLink.href = url || '#';
        mediaFallback.hidden = false;
      }
    };

    const openMediaInModal = (type, src, title) => {
      const modal = getMediaModal();
      if (!modal || !src) return;
      resetMediaModal();
      if (mediaTitle) {
        mediaTitle.textContent = title || 'Galería del Consejo';
      }

      if (type === 'video') {
        const embedUrl = resolveVideoEmbedUrl(src);
        if (embedUrl && mediaEmbedWrap && mediaIframe) {
          mediaEmbedWrap.hidden = false;
          mediaIframe.src = embedUrl;
        } else if (mediaVideo) {
          mediaVideo.hidden = false;
          mediaVideo.muted = false;
          mediaVideo.src = src;
          mediaVideo.onerror = () => showMediaFallback(src);
          mediaVideo.load();
          mediaVideo.play().catch(() => { });
        }
      } else {
        if (mediaImage) {
          mediaImage.hidden = false;
          mediaImage.onerror = () => showMediaFallback(src);
          mediaImage.src = src;
          mediaImage.alt = title || 'Imagen del Consejo';
        }
      }
      modal.show();
    };

    document.querySelectorAll('.gallery-item img').forEach((image) => {
      image.addEventListener('click', () => {
        if (image.closest('[data-video-src]')) return;
        openMediaInModal('image', image.currentSrc || image.src, image.alt || 'Galería del Consejo');
      });
    });

    document.querySelectorAll('[data-video-src]').forEach((trigger) => {
      trigger.addEventListener('click', () => {
        openMediaInModal('video', trigger.dataset.videoSrc, trigger.dataset.mediaTitle || 'Video del Consejo');
      });
    });

    // Control del Menú Lateral para Móviles (Diseño 2 / Index2)
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar-glass');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const closeSidebar = () => {
      sidebar?.classList.remove('show');
      backdrop?.classList.remove('show');
    };

    sidebarToggle?.addEventListener('click', () => {
      sidebar?.classList.toggle('show');
      backdrop?.classList.toggle('show');
    });

    backdrop?.addEventListener('click', closeSidebar);

    // Cerrar sidebar al hacer clic en un enlace (en móvil)
    document.querySelectorAll('.sidebar-link').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992) {
          closeSidebar();
        }
      });
    });

    // Proyección de Multimedia (Imágenes, Videos MP4 y enlaces YouTube/Vimeo)
    document.querySelectorAll('.btn-projection, [data-projection-src]').forEach((btn) => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const type = btn.dataset.mediaType || 'image';
        const src = btn.dataset.mediaSrc || btn.dataset.projectionSrc || '';
        const title = btn.dataset.mediaTitle || 'Proyección Comunitaria';
        openMediaInModal(type, src, title);
      });
    });

    // ========================================================
    // Reproducción automática de videos y activación de audio al hacer clic
    // ========================================================
    const syncAudioToggleButton = (container, video) => {
      const toggleBtn = container?.querySelector('.video-audio-toggle');
      if (!toggleBtn || !video) return;
      const isUnmuted = !video.muted;
      toggleBtn.classList.toggle('is-unmuted', isUnmuted);
      toggleBtn.setAttribute('aria-pressed', isUnmuted ? 'true' : 'false');
      toggleBtn.setAttribute('aria-label', isUnmuted ? 'Silenciar audio del video' : 'Activar audio del video');
      const icon = toggleBtn.querySelector('i');
      const label = toggleBtn.querySelector('span');
      if (icon) {
        icon.className = isUnmuted ? 'fa fa-volume-up' : 'fa fa-volume-off';
        icon.setAttribute('aria-hidden', 'true');
      }
      if (label) {
        label.textContent = isUnmuted ? 'Audio activo · Clic para silenciar' : 'Silenciado · Clic para audio';
      }
    };

    const muteAllAutoplayVideosExcept = (activeVideo = null) => {
      document.querySelectorAll('video.js-autoplay-video').forEach((otherVideo) => {
        if (otherVideo !== activeVideo) {
          otherVideo.muted = true;
          syncAudioToggleButton(otherVideo.closest('.carousel-item, .media-carousel-frame, .js-autoplay-video-box'), otherVideo);
        }
      });
    };

    const toggleVideoAudio = (container) => {
      const video = container?.querySelector('video.js-autoplay-video');
      if (!video) return;
      const shouldUnmute = video.muted;
      if (shouldUnmute) {
        muteAllAutoplayVideosExcept(video);
      }
      video.muted = !shouldUnmute;
      video.play().catch(() => { });
      syncAudioToggleButton(container, video);
    };

    document.querySelectorAll('.carousel-item, .js-autoplay-video-box').forEach((videoBox) => {
      const video = videoBox.querySelector('video.js-autoplay-video');
      if (!video) return;

      syncAudioToggleButton(videoBox, video);

      const toggleBtn = videoBox.querySelector('.video-audio-toggle');
      toggleBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        toggleVideoAudio(videoBox);
      });

      videoBox.addEventListener('click', (e) => {
        if (e.target.closest('a, button, .carousel-control-glass, .carousel-indicators')) {
          return;
        }
        toggleVideoAudio(videoBox);
      });
    });

    // Coordinación de reproducción de videos de fondo y ciclo continuo suave
    ['inicioCarousel', 'videosFeaturedCarousel'].forEach((carouselId) => {
      const carouselEl = document.getElementById(carouselId);
      if (!carouselEl) return;

      if (carouselId === 'inicioCarousel' && window.bootstrap?.Carousel) {
        bootstrap.Carousel.getOrCreateInstance(carouselEl, {
          interval: 6500,
          ride: 'carousel',
          pause: 'hover',
          wrap: true,
          touch: true,
        });
      }

      const playActiveVideo = () => {
        const activeItem = carouselEl.querySelector('.carousel-item.active');
        const video = activeItem?.querySelector('video.carousel-media, video.js-autoplay-video');
        if (video) {
          video.play().catch(() => { });
        }
      };

      carouselEl.addEventListener('slide.bs.carousel', (e) => {
        const enteringVideo = e.relatedTarget?.querySelector('video.carousel-media, video.js-autoplay-video');
        if (enteringVideo) {
          try {
            enteringVideo.currentTime = 0;
          } catch (_) { }
          enteringVideo.play().catch(() => { });
        }
      });

      carouselEl.addEventListener('slid.bs.carousel', () => {
        carouselEl.querySelectorAll('.carousel-item:not(.active) video.carousel-media, .carousel-item:not(.active) video.js-autoplay-video').forEach((video) => {
          video.pause();
          video.muted = true;
          syncAudioToggleButton(video.closest('.carousel-item'), video);
        });
      });

      playActiveVideo();
    });

    mediaModalElement?.addEventListener('hidden.bs.modal', () => {
      resetMediaModal();
    });

    const parallax = document.querySelector('[data-parallax]');
    if (parallax && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      const updateParallax = () => {
        const rect = parallax.getBoundingClientRect();
        const offset = (window.innerHeight / 2 - (rect.top + rect.height / 2)) * Number(parallax.dataset.parallax || 0.12);
        parallax.style.setProperty('--parallax-y', `${offset}px`);
      };
      window.addEventListener('scroll', updateParallax, { passive: true });
      updateParallax();
    }

    // ========================================================
    // Transición y Animación Suave de Cards al Scroll (Scroll Reveal)
    // ========================================================
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
      const cardSelectors = [
        '.glass-card',
        '.territory',
        '.activity-card',
        '.news-card',
        '.pillar',
        '.gallery-item',
        '.login-hero-card',
        '.video-card',
        '.stat',
        '.timeline-card',
        '.vista2-feature-card',
        '.vista2-org-item',
        '.vista2-map-demo'
      ];

      const cards = document.querySelectorAll(cardSelectors.join(', '));

      if (cards.length > 0) {
        const cardObserver = new IntersectionObserver((entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add('scroll-card-in');
              observer.unobserve(entry.target);
            }
          });
        }, {
          threshold: 0.08,
          rootMargin: '0px 0px -40px 0px'
        });

        cards.forEach((card) => {
          card.classList.add('scroll-card-reveal');

          // Escalonamiento suave (stagger) para tarjetas dentro del mismo contenedor
          if (card.parentNode && card.parentNode.children.length > 1) {
            const index = Array.from(card.parentNode.children).indexOf(card);
            if (index > 0 && index < 8) {
              card.style.transitionDelay = `${index * 0.07}s`;
            }
          }

          // Si el elemento ya está dentro del viewport inicial, mostrarlo inmediatamente
          const rect = card.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            card.classList.add('scroll-card-in');
          } else {
            cardObserver.observe(card);
          }
        });
      }
    }

    // Efecto de separación flotante en navbar al hacer scroll
    const navbar = document.querySelector('.navbar');
    if (navbar) {
      let navbarScrollTicking = false;
      const syncNavbarScroll = () => {
        const scrollTop = window.scrollY || window.pageYOffset || 0;
        navbar.classList.toggle('navbar-scrolled', scrollTop > 16);
        navbarScrollTicking = false;
      };
      const onNavbarScroll = () => {
        if (!navbarScrollTicking) {
          navbarScrollTicking = true;
          window.requestAnimationFrame(syncNavbarScroll);
        }
      };
      window.addEventListener('scroll', onNavbarScroll, { passive: true });
      window.addEventListener('pageshow', syncNavbarScroll);
      syncNavbarScroll();
    }

    // Efecto sutil de inclinación 3D táctil en la tarjeta orbital (Desktop)
    const orbitCard = document.querySelector('.orbit-card');
    if (orbitCard && window.innerWidth >= 992 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      const orbitalWrap = orbitCard.closest('.orbital');
      orbitalWrap?.addEventListener('mousemove', (e) => {
        const rect = orbitalWrap.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        orbitCard.style.transform = `rotateY(${x * 18 - 9}deg) rotateX(${-y * 18 + 5}deg) scale(1.02)`;
      });
      orbitalWrap?.addEventListener('mouseleave', () => {
        orbitCard.style.transform = 'rotateY(-9deg) rotateX(5deg) scale(1)';
      });
    }

    // ========================================================
    // Efecto Gota en el Agua (Water Ripple) al pasar el cursor y al hacer clic
    // ========================================================
    const spawnWaterRipple = (el, e) => {
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      const rect = el.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height) * 0.72;
      const clientX = typeof e.clientX === 'number' && e.clientX > 0 ? e.clientX : rect.left + rect.width / 2;
      const clientY = typeof e.clientY === 'number' && e.clientY > 0 ? e.clientY : rect.top + rect.height / 2;
      const ripple = document.createElement('span');
      ripple.className = 'water-ripple';
      ripple.style.width = `${size}px`;
      ripple.style.height = `${size}px`;
      ripple.style.left = `${clientX - rect.left - size / 2}px`;
      ripple.style.top = `${clientY - rect.top - size / 2}px`;
      el.appendChild(ripple);
      ripple.addEventListener('animationend', () => ripple.remove());
    };

    const rippleTargets = document.querySelectorAll('.btn, .btn-main, .btn-ghost, .btn-glass, .btn-glass-light, .btn-projection, .btn-water, .nav-link, .nav-cta');
    rippleTargets.forEach((el) => {
      el.addEventListener('mouseenter', (e) => spawnWaterRipple(el, e));
      el.addEventListener('click', (e) => spawnWaterRipple(el, e));
    });
  });
})();

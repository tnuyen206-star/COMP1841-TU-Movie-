document.querySelector('.nav-toggle')?.addEventListener('click', e => {
  const nav = document.querySelector('nav');
  const open = nav.classList.toggle('open');
  e.currentTarget.setAttribute('aria-expanded', open);
});
const splash = document.querySelector('.splash');
if (splash) {
  setTimeout(() => splash.classList.add('leave'), 2600);
  setTimeout(() => splash.remove(), 3200);
}
const root = document.documentElement,
  toggle = document.querySelector('.theme-toggle');
const setTheme = theme => {
  root.dataset.theme = theme;
  localStorage.setItem('tu-theme', theme);
  document.cookie = 'tu_theme=' + encodeURIComponent(theme) + ';path=/COMP1841/cw/;max-age=' + (365*86400) + ';SameSite=Lax';
  if (toggle) {
    const next = theme === 'light' ? 'dark' : 'light';
    toggle.setAttribute('title', 'Switch to ' + next + ' theme');
    toggle.setAttribute('aria-label', 'Switch to ' + next + ' theme');
  }
};
const urlTheme = new URLSearchParams(window.location.search).get('theme');
setTheme(urlTheme || localStorage.getItem('tu-theme') || root.dataset.theme || 'dark');
toggle?.addEventListener('click', () => setTheme(root.dataset.theme === 'light' ? 'dark' : 'light'));

// Top 10 carousel smooth scrolling controls
document.querySelectorAll('.top10-scroll-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const section = btn.closest('.top10-section');
    const container = section?.querySelector('.top10-scroll-container');
    if (!container) return;
    const amount = Math.max(320, container.clientWidth * 0.75);
    container.scrollBy({
      left: btn.classList.contains('prev') ? -amount : amount,
      behavior: 'smooth'
    });
  });
});
// Video hero: mute/unmute toggle
const heroVideo = document.querySelector('.video-hero-media');
const muteBtn = document.querySelector('[data-mute-toggle]');
if (heroVideo && muteBtn) {
  muteBtn.addEventListener('click', () => {
    heroVideo.muted = !heroVideo.muted;
    muteBtn.classList.toggle('is-muted', heroVideo.muted);
    muteBtn.setAttribute('aria-pressed', String(heroVideo.muted));
  });
}
// Video hero / share buttons: copy link to clipboard
document.querySelectorAll('[data-share-url]').forEach(btn => {
  btn.addEventListener('click', async () => {
    const url = btn.getAttribute('data-share-url');
    const label = btn.querySelector('.share-label');
    const showCopied = () => {
      btn.classList.add('is-copied');
      if (label) {
        label.textContent = 'Link copied';
        setTimeout(() => {
          btn.classList.remove('is-copied');
          label.textContent = '';
        }, 2200);
      }
    };
    try {
      await navigator.clipboard.writeText(url);
      showCopied();
    }
    catch (err) {
      window.prompt('Copy this link:', url);
    }
  });
});


// ==========================================================================
// 3D Curved Orbit Trending Showcase Controller
// ==========================================================================
function initTrendingOrbit(section) {
  if (!section) return;
  const track = section.querySelector('.trending-orbit-track');
  const scene = section.querySelector('.trending-orbit-scene');
  const cards = Array.from(track ? track.querySelectorAll('.orbit-movie-card') : []);
  if (!cards.length) return;

  const N = cards.length;
  let activeIndex = 0;
  let isInteracting = false;
  let autoTimer = null;
  let interactionResumeTimer = null;

  // Active info panel elements
  const activePanel = section.querySelector('.trending-active-card');
  const rankTag = activePanel?.querySelector('[data-bind="rank"]');
  const typeTag = activePanel?.querySelector('[data-bind="type"]');
  const heading = activePanel?.querySelector('[data-bind="title"]');
  const yearEl = activePanel?.querySelector('[data-bind="year"]');
  const genreEl = activePanel?.querySelector('[data-bind="genre"]');
  const countryEl = activePanel?.querySelector('[data-bind="country"]');
  const ratingEl = activePanel?.querySelector('[data-bind="ratingVal"]');
  const descEl = activePanel?.querySelector('[data-bind="desc"]');
  const linkEl = activePanel?.querySelector('[data-bind="link"]');
  const favBtn = activePanel?.querySelector('[data-bind="favBtn"]');
  const favInput = activePanel?.querySelector('[data-bind="favInput"]');
  const favForm = activePanel?.querySelector('.orbit-fav-form');

  // Bottom scrub bar elements
  const scrubTrack = section.querySelector('.orbit-scrub-track');
  const scrubThumb = section.querySelector('.orbit-scrub-thumb');
  const scrubDots = Array.from(section.querySelectorAll('.orbit-scrub-dot'));

  // Nav arrows
  const prevBtn = section.querySelector('.orbit-arrow-btn.prev');
  const nextBtn = section.querySelector('.orbit-arrow-btn.next');

  function getCardTransform(diff, viewportWidth) {
    const isMobile = viewportWidth < 600;
    const isTablet = viewportWidth >= 600 && viewportWidth < 980;
    const xMult = isMobile ? 0.48 : (isTablet ? 0.72 : 1.0);
    const yMult = isMobile ? 0.58 : 1.0;

    if (diff === 0) {
      return {
        x: 0,
        y: 0,
        z: 70,
        rotX: 4,
        rotY: -8,
        rotZ: -2,
        scale: isMobile ? 0.95 : 1.06,
        opacity: 1,
        zIndex: 25,
        pointerEvents: 'auto',
        blur: 0
      };
    }
    if (diff === 1) {
      return {
        x: 175 * xMult,
        y: -48 * yMult,
        z: -30,
        rotX: 6,
        rotY: -22,
        rotZ: 6,
        scale: isMobile ? 0.78 : 0.90,
        opacity: 0.92,
        zIndex: 20,
        pointerEvents: 'auto',
        blur: 0
      };
    }
    if (diff === 2) {
      return {
        x: 325 * xMult,
        y: -92 * yMult,
        z: -130,
        rotX: 8,
        rotY: -30,
        rotZ: 11,
        scale: isMobile ? 0.65 : 0.78,
        opacity: 0.72,
        zIndex: 15,
        pointerEvents: 'auto',
        blur: 0
      };
    }
    if (diff === 3) {
      return {
        x: 450 * xMult,
        y: -128 * yMult,
        z: -230,
        rotX: 10,
        rotY: -36,
        rotZ: 15,
        scale: isMobile ? 0.52 : 0.66,
        opacity: 0.46,
        zIndex: 10,
        pointerEvents: 'auto',
        blur: 1
      };
    }
    if (diff === 4) {
      return {
        x: 560 * xMult,
        y: -152 * yMult,
        z: -330,
        rotX: 12,
        rotY: -40,
        rotZ: 18,
        scale: isMobile ? 0.42 : 0.54,
        opacity: 0.25,
        zIndex: 5,
        pointerEvents: 'auto',
        blur: 1.5
      };
    }
    if (diff === -1) {
      return {
        x: -165 * xMult,
        y: 52 * yMult,
        z: -30,
        rotX: 2,
        rotY: 16,
        rotZ: -7,
        scale: isMobile ? 0.78 : 0.90,
        opacity: 0.82,
        zIndex: 18,
        pointerEvents: 'auto',
        blur: 0
      };
    }
    if (diff === -2) {
      return {
        x: -290 * xMult,
        y: 105 * yMult,
        z: -130,
        rotX: 0,
        rotY: 26,
        rotZ: -12,
        scale: isMobile ? 0.62 : 0.76,
        opacity: 0.38,
        zIndex: 8,
        pointerEvents: 'auto',
        blur: 0.5
      };
    }

    // Out of view
    const side = diff > 0 ? 1 : -1;
    return {
      x: side > 0 ? (680 * xMult) : (-380 * xMult),
      y: side > 0 ? (-175 * yMult) : (150 * yMult),
      z: -450,
      rotX: 0,
      rotY: side > 0 ? -45 : 35,
      rotZ: 0,
      scale: 0.35,
      opacity: 0,
      zIndex: 1,
      pointerEvents: 'none',
      blur: 2
    };
  }

  function render(index, animate = true) {
    activeIndex = (index % N + N) % N;
    const vpWidth = scene ? scene.clientWidth : 800;

    // Position all cards along the 3D curved trajectory
    cards.forEach((card, i) => {
      let diff = ((i - activeIndex) % N + N) % N;
      if (diff > N / 2) diff -= N;

      const t = getCardTransform(diff, vpWidth);
      if (!animate) {
        card.style.transition = 'none';
      } else {
        card.style.transition = '';
      }

      card.style.transform = `translate3d(${t.x}px, ${t.y}px, ${t.z}px) rotateX(${t.rotX}deg) rotateY(${t.rotY}deg) rotateZ(${t.rotZ}deg) scale(${t.scale})`;
      card.style.opacity = String(t.opacity);
      card.style.zIndex = String(t.zIndex);
      card.style.pointerEvents = t.pointerEvents;
      card.style.filter = t.blur > 0 ? `blur(${t.blur}px)` : 'none';
      card.classList.toggle('is-active', diff === 0);
    });

    // Update active movie info panel with smooth update
    const activeCard = cards[activeIndex];
    if (activeCard && activePanel) {
      if (rankTag) rankTag.textContent = activeCard.dataset.rank || `#${activeIndex + 1} TRENDING`;
      if (typeTag) typeTag.textContent = activeCard.dataset.type || 'Movie';
      if (heading) heading.textContent = activeCard.dataset.title || '';
      if (yearEl) yearEl.textContent = activeCard.dataset.year || '';
      if (genreEl) genreEl.textContent = activeCard.dataset.genre || '';
      if (countryEl) countryEl.textContent = activeCard.dataset.country || '';
      if (ratingEl) ratingEl.textContent = activeCard.dataset.rating || '5.0';
      if (descEl) descEl.textContent = activeCard.dataset.desc || '';
      if (linkEl) linkEl.href = activeCard.dataset.url || '#';
      if (favInput) favInput.value = activeCard.dataset.id || '';
      if (favBtn) {
        const isFav = activeCard.dataset.fav === '1';
        favBtn.classList.toggle('active', isFav);
        favBtn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
        favBtn.setAttribute('title', isFav ? 'Remove from favorites' : 'Add to favorites');
      }
    }

    // Update bottom scrub indicators
    scrubDots.forEach((dot, idx) => {
      dot.classList.toggle('active', idx === activeIndex);
    });
    const activeDot = scrubDots[activeIndex];
    if (activeDot && scrubThumb && scrubTrack) {
      const left = activeDot.offsetLeft;
      const width = activeDot.offsetWidth;
      scrubThumb.style.transform = `translateX(${left}px)`;
      scrubThumb.style.width = `${width}px`;
    }
  }

  function goTo(index) {
    render(index, true);
    resetAuto();
  }

  function startAuto() {
    stopAuto();
    autoTimer = setInterval(() => {
      if (!isInteracting) {
        goTo(activeIndex + 1);
      }
    }, 4500);
  }

  function stopAuto() {
    if (autoTimer) {
      clearInterval(autoTimer);
      autoTimer = null;
    }
  }

  function resetAuto() {
    stopAuto();
    if (interactionResumeTimer) clearTimeout(interactionResumeTimer);
    interactionResumeTimer = setTimeout(startAuto, 7000);
  }

  // Card click handling
  cards.forEach((card, i) => {
    card.addEventListener('click', e => {
      if (i === activeIndex) {
        // Active card: clicking proceeds to movie details
        const url = card.dataset.url;
        if (url) window.location.href = url;
      } else {
        // Inactive card: animate to center
        e.preventDefault();
        goTo(i);
      }
    });
  });

  // Navigation controls
  prevBtn?.addEventListener('click', () => goTo(activeIndex - 1));
  nextBtn?.addEventListener('click', () => goTo(activeIndex + 1));

  scrubDots.forEach((dot, idx) => {
    dot.addEventListener('click', () => goTo(idx));
  });

  // Pause on hover
  section.addEventListener('mouseenter', () => { isInteracting = true; });
  section.addEventListener('mouseleave', () => { isInteracting = false; });

  // Swipe / Drag handling
  if (scene) {
    let startX = 0;
    let isDragging = false;
    scene.addEventListener('pointerdown', e => {
      startX = e.clientX;
      isDragging = true;
    });
    window.addEventListener('pointerup', e => {
      if (!isDragging) return;
      isDragging = false;
      const deltaX = e.clientX - startX;
      if (Math.abs(deltaX) > 40) {
        if (deltaX < 0) {
          goTo(activeIndex + 1); // Swiped left -> next
        } else {
          goTo(activeIndex - 1); // Swiped right -> prev
        }
      }
    });
  }

  // Keyboard navigation
  section.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft') {
      e.preventDefault();
      goTo(activeIndex - 1);
    } else if (e.key === 'ArrowRight') {
      e.preventDefault();
      goTo(activeIndex + 1);
    }
  });

  // Async favorite toggle (smooth without full page reload)
  favForm?.addEventListener('submit', async e => {
    e.preventDefault();
    const formData = new FormData(favForm);
    const movieId = favInput?.value;
    try {
      const resp = await fetch(favForm.action, {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (resp.ok) {
        const activeCard = cards[activeIndex];
        const nowFav = activeCard.dataset.fav !== '1';
        activeCard.dataset.fav = nowFav ? '1' : '0';
        favBtn?.classList.toggle('active', nowFav);
        favBtn?.setAttribute('aria-pressed', nowFav ? 'true' : 'false');
      } else {
        favForm.submit();
      }
    } catch (err) {
      favForm.submit();
    }
  });

  // Handle window resize
  window.addEventListener('resize', () => render(activeIndex, false));

  // Initial render & kick off auto rotation
  render(0, false);
  setTimeout(() => render(0, true), 60);
  startAuto();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.trending-orbit-section').forEach(initTrendingOrbit);
});
// Also run immediately if DOM is already parsed
if (document.readyState !== 'loading') {
  document.querySelectorAll('.trending-orbit-section').forEach(initTrendingOrbit);
}


// ==========================================================================
// Multi-Language Switcher Controller (EN / VI / DE)
// ==========================================================================
const i18nDict = {
  en: {
    nav_home: "Home",
    nav_trending: "Trending",
    nav_genres: "Genres",
    nav_countries: "Countries",
    nav_series: "Series",
    nav_login: "Login",
    nav_logout: "Logout",
    nav_contact: "Contact",
    nav_moderation: "Moderation",
    theme_switch: "Switch colour theme",
    my_favorites: "My favorites",
    top_trending: "TOP TRENDING",
    official_selection: "OFFICIAL SELECTION",
    watch_details: "Watch Details",
    save_to_favorites: "Add to favorites",
    explore_country: "Explore by Country",
    select_country_desc: "Select a country below to discover films and series from that region.",
    please_select_country: "Please select a country",
    click_country_hint: "Click on any country name above to see the films produced in that country.",
    region_selection: "Region Selection",
    deselect_country: "✕ Deselect country",
    titles_found: "titles found",
    explore_films: "Explore films",
    all_trending: "Explore all trending titles",
    tu_library: "TU movie library",
    all_titles: "All titles",
    movies_type: "Movies",
    music_videos: "Music Videos",
    no_match: "No titles match this filter.",
    view_all: "View all →",
    our_pick: "Our pick today",
    recently_added: "Recently added",
    discover: "Discover →",
    write_comment: "Write your comment",
    footer_tagline: "Exceptional stories, one place to discover them."
  },
  vi: {
    nav_home: "Trang chủ",
    nav_trending: "Thịnh hành",
    nav_genres: "Thể loại",
    nav_countries: "Quốc gia",
    nav_series: "Phim bộ",
    nav_login: "Đăng nhập",
    nav_logout: "Đăng xuất",
    nav_contact: "Liên hệ",
    nav_moderation: "Kiểm duyệt",
    theme_switch: "Đổi giao diện sáng/tối",
    my_favorites: "Phim yêu thích",
    top_trending: "TOP THỊNH HÀNH",
    official_selection: "TUYỂN CHỌN ĐẶC SẮC",
    watch_details: "Xem chi tiết",
    save_to_favorites: "Thêm vào yêu thích",
    explore_country: "Khám phá theo Quốc gia",
    select_country_desc: "Chọn một quốc gia bên dưới để khám phá các bộ phim và phim bộ từ khu vực đó.",
    please_select_country: "Vui lòng chọn một quốc gia",
    click_country_hint: "Bấm vào bất kỳ tên quốc gia nào ở trên để xem các phim được sản xuất tại quốc gia đó.",
    region_selection: "Quốc gia đang chọn",
    deselect_country: "✕ Bỏ chọn quốc gia",
    titles_found: "phim tìm thấy",
    explore_films: "Khám phá kho phim",
    all_trending: "Khám phá tất cả phim thịnh hành",
    tu_library: "Thư viện phim TU",
    all_titles: "Tất cả phim",
    movies_type: "Phim lẻ",
    music_videos: "Video âm nhạc",
    no_match: "Không có phim nào phù hợp với bộ lọc này.",
    view_all: "Xem tất cả →",
    our_pick: "Lựa chọn hôm nay",
    recently_added: "Mới cập nhật",
    discover: "Khám phá →",
    write_comment: "Viết bình luận",
    footer_tagline: "Những câu chuyện tuyệt tác hội tụ tại một nơi."
  },
  de: {
    nav_home: "Startseite",
    nav_trending: "Angesagt",
    nav_genres: "Genres",
    nav_countries: "Länder",
    nav_series: "Serien",
    nav_login: "Anmelden",
    nav_logout: "Abmelden",
    nav_contact: "Kontakt",
    nav_moderation: "Moderation",
    theme_switch: "Farbschema wechseln",
    my_favorites: "Meine Favoriten",
    top_trending: "TOP TRENDING",
    official_selection: "OFFIZIELLE AUSWAHL",
    watch_details: "Details ansehen",
    save_to_favorites: "Zu Favoriten hinzufügen",
    explore_country: "Nach Land entdecken",
    select_country_desc: "Wählen Sie unten ein Land aus, um Filme und Serien aus dieser Region zu entdecken.",
    please_select_country: "Bitte wählen Sie ein Land",
    click_country_hint: "Klicken Sie oben auf ein Land, um die dort produzierten Filme anzuzeigen.",
    region_selection: "Ausgewähltes Land",
    deselect_country: "✕ Land abwählen",
    titles_found: "Titel gefunden",
    explore_films: "Filme entdecken",
    all_trending: "Alle angesagten Titel entdecken",
    tu_library: "TU Filmbibliothek",
    all_titles: "Alle Titel",
    movies_type: "Filme",
    music_videos: "Musikvideos",
    no_match: "Keine Titel entsprechen diesem Filter.",
    view_all: "Alle ansehen →",
    our_pick: "Unsere Empfehlung heute",
    recently_added: "Kürzlich hinzugefügt",
    discover: "Entdecken →",
    write_comment: "Kommentar schreiben",
    footer_tagline: "Außergewöhnliche Geschichten an einem Ort entdecken."
  }
};

function getSavedLang() {
  const match = document.cookie.match(/(^|;)\s*tu_lang=([^;]+)/);
  if (match) return match[2];
  return localStorage.getItem('tu-lang') || 'en';
}

function applyLanguage(lang) {
  if (!i18nDict[lang]) lang = 'en';
  localStorage.setItem('tu-lang', lang);
  document.cookie = `tu_lang=${lang};path=/;max-age=31536000;SameSite=Lax`;

  const dict = i18nDict[lang];

  // Update button badge
  const codeEl = document.getElementById('langCurrentCode');
  if (codeEl) codeEl.textContent = lang.toUpperCase();

  // Update active option in dropdown
  document.querySelectorAll('.lang-option').forEach(opt => {
    opt.classList.toggle('active', opt.dataset.lang === lang);
  });

  // Translate all [data-i18n] elements
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    if (dict[key]) {
      el.textContent = dict[key];
    }
  });

  // Translate key page titles & headings dynamically
  const trendingTitle = document.querySelector('.trending-brand-title');
  if (trendingTitle) trendingTitle.textContent = dict.top_trending;

  const trendingBadge = document.querySelector('.trending-brand-badge');
  if (trendingBadge) trendingBadge.textContent = dict.official_selection;

  const watchBtnText = document.querySelector('.orbit-watch-btn span');
  if (watchBtnText) watchBtnText.textContent = dict.watch_details;

  // Countries page translations
  const countryH1 = document.querySelector('.country-section h1.page-title');
  if (countryH1) countryH1.textContent = dict.explore_country;

  const countrySub = document.querySelector('.country-section .meta');
  if (countrySub) countrySub.textContent = dict.select_country_desc;

  const countryEmptyH3 = document.querySelector('.country-empty-hint h3');
  if (countryEmptyH3) countryEmptyH3.textContent = dict.please_select_country;

  const countryEmptyP = document.querySelector('.country-empty-hint p');
  if (countryEmptyP) countryEmptyP.textContent = dict.click_country_hint;

  const deselectBtn = document.querySelector('.country-clear-link');
  if (deselectBtn) deselectBtn.textContent = dict.deselect_country;

  const regionEyebrow = document.querySelector('.country-active-banner .eyebrow');
  if (regionEyebrow) regionEyebrow.textContent = dict.region_selection;

  // Movies page filters
  const filterAll = document.querySelector('.filters a[href="movies.php"]');
  if (filterAll) filterAll.textContent = dict.all_titles;

  const filterTrending = document.querySelector('.filters a[href="movies.php?hot=1"]');
  if (filterTrending) filterTrending.textContent = dict.nav_trending;

  const filterSeries = document.querySelector('.filters a[href="movies.php?type=Series"]');
  if (filterSeries) filterSeries.textContent = dict.nav_series;

  const filterMovies = document.querySelector('.filters a[href="movies.php?type=Movie"]');
  if (filterMovies) filterMovies.textContent = dict.movies_type;

  const filterMVs = document.querySelector('.filters a[href="movies.php?type=Music+Video"]');
  if (filterMVs) filterMVs.textContent = dict.music_videos;

  const footerTagline = document.querySelector('footer > p');
  if (footerTagline) footerTagline.textContent = dict.footer_tagline;
}

// Setup Globe Button & Dropdown
function initLangSwitcher() {
  const btn = document.getElementById('langMenuBtn');
  const dropdown = document.getElementById('langDropdown');
  if (!btn || !dropdown) return;

  btn.addEventListener('click', e => {
    e.stopPropagation();
    const isOpen = dropdown.classList.toggle('open');
    btn.setAttribute('aria-expanded', String(isOpen));
  });

  document.querySelectorAll('.lang-option').forEach(opt => {
    opt.addEventListener('click', e => {
      e.stopPropagation();
      const lang = opt.dataset.lang;
      applyLanguage(lang);
      dropdown.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    });
  });

  document.addEventListener('click', e => {
    if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
      dropdown.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    }
  });

  // Apply saved language on startup
  const initialLang = getSavedLang();
  applyLanguage(initialLang);
}

document.addEventListener('DOMContentLoaded', initLangSwitcher);
if (document.readyState !== 'loading') initLangSwitcher();

// ==========================================================================
// NAVIGATION PREVIEW DROPDOWNS (Genres, Countries, Series)
// ==========================================================================
function initNavDropdowns() {
  const wraps = document.querySelectorAll('.nav-drop-wrap');
  const buttons = document.querySelectorAll('.nav-drop-btn[data-nav-drop]');
  if (!wraps.length || !buttons.length) return;

  const panels = document.querySelectorAll('.nav-drop-panel');
  const timers = new WeakMap();

  const closeAllNavDrops = (exceptWrap = null) => {
    wraps.forEach(w => {
      if (w === exceptWrap) return;
      const t = timers.get(w);
      if (t) clearTimeout(t);
      w.querySelector('.nav-drop-panel')?.classList.remove('open');
      w.querySelector('.nav-drop-btn')?.setAttribute('aria-expanded', 'false');
    });
  };

  const openWrap = wrap => {
    const t = timers.get(wrap);
    if (t) clearTimeout(t);
    closeAllNavDrops(wrap);
    document.getElementById('langDropdown')?.classList.remove('open');
    document.getElementById('langMenuBtn')?.setAttribute('aria-expanded', 'false');
    wrap.querySelector('.nav-drop-panel')?.classList.add('open');
    wrap.querySelector('.nav-drop-btn')?.setAttribute('aria-expanded', 'true');
  };

  const scheduleCloseWrap = wrap => {
    const prev = timers.get(wrap);
    if (prev) clearTimeout(prev);
    const id = setTimeout(() => {
      wrap.querySelector('.nav-drop-panel')?.classList.remove('open');
      wrap.querySelector('.nav-drop-btn')?.setAttribute('aria-expanded', 'false');
    }, 140);
    timers.set(wrap, id);
  };

  wraps.forEach(wrap => {
    // Open preview menu on mouse hover; clicking the <a> link still navigates straight to the target page
    wrap.addEventListener('mouseenter', () => openWrap(wrap));
    wrap.addEventListener('mouseleave', () => scheduleCloseWrap(wrap));
    wrap.addEventListener('focusin', () => openWrap(wrap));
    wrap.addEventListener('focusout', e => {
      if (!wrap.contains(e.relatedTarget)) {
        scheduleCloseWrap(wrap);
      }
    });
  });

  document.addEventListener('click', e => {
    if (!e.target.closest('.nav-drop-wrap')) {
      closeAllNavDrops();
    }
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      closeAllNavDrops();
    }
  });

  // Dynamic hover/focus preview inside Genres & Countries dropdowns
  const rawJson = document.getElementById('tuNavPreviewData')?.textContent || '[]';
  let moviesData = [];
  try {
    moviesData = JSON.parse(rawJson);
  } catch (err) {
    moviesData = [];
  }

  const escHtml = str => String(str || '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[ch]));

  document.querySelectorAll('.nav-drop-list[data-preview-target]').forEach(listEl => {
    const targetId = listEl.getAttribute('data-preview-target');
    const filterType = listEl.getAttribute('data-filter-type');
    const previewContainer = targetId ? document.getElementById(targetId) : null;
    if (!previewContainer || !moviesData.length) return;

    const cats = listEl.querySelectorAll('.nav-drop-cat[data-filter-id]');
    cats.forEach(cat => {
      const updatePreview = () => {
        const fid = Number(cat.getAttribute('data-filter-id'));
        cats.forEach(c => c.classList.remove('is-hovered'));
        cat.classList.add('is-hovered');

        const matches = moviesData
          .filter(m => (filterType === 'genre' ? m.genre_id === fid : m.country_id === fid))
          .slice(0, 4);

        if (!matches.length) return;
        previewContainer.innerHTML = matches.map(m => {
          const sub = filterType === 'genre' ? m.genre_name : m.country_name;
          return `<a class="nav-preview-card" href="${escHtml(m.url)}">
            <img src="${escHtml(m.image_url)}" alt="${escHtml(m.title)}" loading="lazy">
            <div class="nav-preview-info">
              <strong>${escHtml(m.title)}</strong>
              <span>${escHtml(sub)} · ${escHtml(m.release_year)}</span>
              <em>★ ${escHtml(m.score_10)}</em>
            </div>
          </a>`;
        }).join('');
      };

      cat.addEventListener('mouseenter', updatePreview);
      cat.addEventListener('focus', updatePreview);
    });
  });
}

if (document.readyState !== 'loading') {
  initNavDropdowns();
} else {
  document.addEventListener('DOMContentLoaded', initNavDropdowns);
}

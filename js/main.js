document.addEventListener("DOMContentLoaded", () => {
  // ---- Active nav link (auto-detect current page) ----
  const currentPage = window.location.pathname.split("/").pop() || "index.php";
  document.querySelectorAll(".nav-links a").forEach((link) => {
    const href = link.getAttribute("href");
    if (!href || href === "#") return;
    
    const linkPage = href.split("/").pop().split("#")[0];
    const currentBase = currentPage.split("#")[0];
    
    if (linkPage === currentBase) {
      link.classList.add("active");
      // If inside a dropdown, highlight parent toggle too
      const parentDrop = link.closest(".dropdown");
      if (parentDrop) {
        const parentToggle = parentDrop.querySelector("a");
        if (parentToggle) parentToggle.classList.add("active");
      }
    }
  });
  document.querySelectorAll(".mobile-nav a").forEach((link) => {
    const href = link.getAttribute("href");
    if (!href || href === "#") return;

    const linkPage = href.split("/").pop().split("#")[0];
    const currentBase = currentPage.split("#")[0];

    if (linkPage === currentBase) {
      link.classList.add("active");
      // Keep parent active state for submenus on page load
      const parentDrop = link.closest(".mobile-dropdown");
      if (parentDrop) {
        const parentToggle = parentDrop.querySelector("a");
        if (parentToggle) parentToggle.classList.add("active");
      }
    }
  });

  // Detect clicks on submenu links to retain active state immediately
  document.querySelectorAll(".mobile-sub a").forEach((subLink) => {
    subLink.addEventListener("click", () => {
      const parentDrop = subLink.closest(".mobile-dropdown");
      if (parentDrop) {
        const parentToggle = parentDrop.querySelector("a");
        if (parentToggle) parentToggle.classList.add("active");
      }
    });
  });

  // ---- Scroll direction tracker ----
  let lastScrollY = window.scrollY;
  let scrollDir = "down";
  window.addEventListener(
    "scroll",
    () => {
      const y = window.scrollY;
      scrollDir = y > lastScrollY ? "down" : "up";
      lastScrollY = y;
    },
    { passive: true },
  );

  // ---- Navbar scroll ----
  const navbar = document.getElementById("navbar");
  const btt = document.getElementById("btt");
  const onScroll = () => {
    const y = window.scrollY;
    if (navbar) navbar.classList.toggle("scrolled", y > 60);
    if (btt) btt.classList.toggle("show", y > 400);
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  // ---- Back to top ----
  if (btt)
    btt.addEventListener("click", () =>
      window.scrollTo({ top: 0, behavior: "smooth" }),
    );

  // ---- Mobile menu ----
  const hamburger = document.getElementById("hamburger");
  const mobileMenu = document.getElementById("mobileMenu");
  const mobileOverlay = document.getElementById("mobileOverlay");
  const mobileClose = document.getElementById("mobileClose");

  const openMenu = () => {
    hamburger && hamburger.classList.add("open");
    mobileMenu && mobileMenu.classList.add("open");
    mobileOverlay && mobileOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
  };
  const closeMenu = () => {
    hamburger && hamburger.classList.remove("open");
    mobileMenu && mobileMenu.classList.remove("open");
    mobileOverlay && mobileOverlay.classList.remove("open");
    document.body.style.overflow = "";
  };
  hamburger &&
    hamburger.addEventListener("click", () => {
      mobileMenu && mobileMenu.classList.contains("open")
        ? closeMenu()
        : openMenu();
    });
  mobileClose && mobileClose.addEventListener("click", closeMenu);
  mobileOverlay && mobileOverlay.addEventListener("click", closeMenu);

  // ---- Mobile dropdowns ----
  document.querySelectorAll(".mobile-dropdown > a").forEach((toggle) => {
    toggle.addEventListener("click", (e) => {
      e.preventDefault();
      const parent = toggle.parentElement;
      document.querySelectorAll(".mobile-dropdown").forEach((d) => {
        if (d !== parent) d.classList.remove("open");
      });
      parent.classList.toggle("open");
    });
  });

  // ---- Hero slideshow ----
  const slides = document.querySelectorAll(".hero-slides img");
  if (slides.length > 1) {
    let cur = 0;
    setInterval(() => {
      slides[cur].classList.remove("active");
      cur = (cur + 1) % slides.length;
      slides[cur].classList.add("active");
    }, 5000);
  }

  // ---- Stat counters ----
  const runCounter = (el) => {
    const target = +el.dataset.count;
    const duration = 2000;
    const start = performance.now();
    const tick = (now) => {
      const p = Math.min((now - start) / duration, 1);
      el.textContent = Math.floor(p * target).toLocaleString();
      if (p < 1) requestAnimationFrame(tick);
      else el.textContent = target.toLocaleString();
    };
    requestAnimationFrame(tick);
  };

  document.querySelectorAll("[data-count]").forEach((el) => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runCounter(el);
          } else {
            // Reset to 0 when out of view so it counts up again next time
            el.textContent = "0";
          }
        });
      },
      { threshold: 0.3 },
    );

    observer.observe(el);
  });

  // ---- Package filter ----
  const filterBtns = document.querySelectorAll(".filter-btn");
  const pkgCards = document.querySelectorAll(".pkg-card[data-cat]");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      // Mark active button
      filterBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      // Show only matching cards
      const cat = btn.dataset.filter;
      pkgCards.forEach((card) => {
        if (cat === "all") {
            card.style.display = "";
        } else {
            card.style.display = card.dataset.cat === cat ? "" : "none";
        }
      });
    });
  });

  // Default: apply the currently active filter on load
  const activeFilterBtn = document.querySelector(".filter-btn.active");
  if (activeFilterBtn) {
    const defaultCat = activeFilterBtn.dataset.filter;
    pkgCards.forEach((card) => {
      if (defaultCat === "all") {
        card.style.display = "";
      } else {
        card.style.display = card.dataset.cat === defaultCat ? "" : "none";
      }
    });
  } else {
    // Fallback if no filter is explicitly active
    pkgCards.forEach((card) => {
      card.style.display = card.dataset.cat === "safari" ? "" : "none";
    });
  }

  // ---- Clickable package cards (data-href) ----
  document.querySelectorAll(".pkg-card[data-href]").forEach((card) => {
    card.addEventListener("click", (e) => {
      // Don't navigate if the user clicked the wishlist button or its child
      if (e.target.closest(".pkg-wishlist")) return;
      window.location.href = card.dataset.href;
    });
  });

  // ---- Wishlist ----
  document.querySelectorAll(".pkg-wishlist").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      btn.classList.toggle("liked");
      const i = btn.querySelector("i");
      if (i) {
        i.classList.toggle("far");
        i.classList.toggle("fas");
      }
    });
  });

  // ---- Side quote ----
  const sq = document.querySelector(".side-quote");
  if (sq)
    sq.addEventListener("click", () => {
      const t =
        document.getElementById("quote") ||
        document.getElementById("contact-form");
      if (t) t.scrollIntoView({ behavior: "smooth" });
      else window.location.href = "contact.php";
    });

  // ---- Newsletter ----
  const nlForm = document.getElementById("nlForm");
  if (nlForm)
    nlForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Thanks for subscribing! We'll send you the best deals.");
      nlForm.reset();
    });

  // ---- Contact form ----
  const cForm = document.getElementById("contactForm");
  if (cForm)
    cForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Thank you! Our team will respond within 2 hours.");
      cForm.reset();
    });

  // ---- Fade in on scroll ----
  const fadeEls = document.querySelectorAll(".fade-in");
  if (fadeEls.length) {
    const fObs = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            fObs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15 },
    );
    fadeEls.forEach((el) => fObs.observe(el));
  }

  // =============================================
  //  LANGUAGE TRANSLATION SYSTEM
  // =============================================
  const translations = {
    en: {
      home: "Home",
      safaris: "Safaris",
      beach: "Beach Holidays",
      international: "International",
      deals: "Featured Deals",
      about: "About",
      contact: "Contact",
      blog: "Blog",
      quote: "Request Quote",
      getQuote: "GET QUOTE",
      allSafaris: "All Safaris",
      allBeaches: "All Beaches",
      allTours: "All Tours",
      readMore: "Read More",
      subscribe: "Subscribe",
      yourEmail: "Your email",
      stayUpdated: "📬 Stay Updated",
      subscribeText: "Subscribe for travel stories and deals.",
      links: "Links",
      destinations: "Destinations",
      contactUs: "Contact",
      privacy: "Privacy",
      terms: "Terms",
      copyright: "© 2025 Wilder Africa.",
      heroTitle: "Discover Africa. Experience the Wild. Travel Without Limits.",
      heroDesc:
        "Private safaris, luxury beach holidays, and curated adventures across Kenya and beyond.",
      bookSafari: "Book Your Safari",
      explorePackages: "Explore Packages",
      yearsExp: "Years Experience",
      happyTravelers: "Happy Travelers",
      destinationsCount: "Destinations",
      search: "Search",
      whereTo: "Where to?",
      guests: "Guests",
      featured: "Featured Packages",
      featuredDesc: "Curated adventures for the discerning traveler",
      all: "All",
      combo: "Combo",
      whyUs: "Why Travel With Us",
      expertGuides: "Expert Guides",
      customTrips: "Custom Trips",
      bestPrice: "Best Price",
      support247: "24/7 Support",
      ecoTourism: "Eco Tourism",
      premiumFleet: "Premium Fleet",
      exploreDestinations: "Explore Our Destinations",
      reviews: "What Travelers Say",
      specialOffer: "Special Offer",
      readyAdventure: "Ready for Your Next Adventure?",
      bookNow15: "Book now and get 15% off your first safari.",
      freeCancellation: "Free Cancellation",
      freeQuote: "Get Free Quote",
      whatsappUs: "WhatsApp Us",
      responseTime: "Response within 2 hours",
      fromBlog: "From Our Blog",
      allArticles: "All Articles",
      viewAll: "View All Packages",
      getDeals: "🌍 Get Exclusive Deals",
      getDealsText: "Subscribe for special offers and travel tips.",
      travelBlog: "Travel Blog",
      blogSubtitle: "Stories, tips, and inspiration.",
      details: "Details",
      enquire: "Enquire",
      bookNow: "Book Now",
    },
    es: {
      home: "Inicio",
      safaris: "Safaris",
      beach: "Vacaciones de Playa",
      international: "Internacional",
      deals: "Ofertas Destacadas",
      about: "Nosotros",
      contact: "Contacto",
      blog: "Blog",
      quote: "Solicitar Cotización",
      getQuote: "COTIZACIÓN",
      allSafaris: "Todos los Safaris",
      allBeaches: "Todas las Playas",
      allTours: "Todos los Tours",
      readMore: "Leer Más",
      subscribe: "Suscribirse",
      yourEmail: "Tu correo electrónico",
      stayUpdated: "📬 Mantente Actualizado",
      subscribeText: "Suscríbete para historias de viaje y ofertas.",
      links: "Enlaces",
      destinations: "Destinos",
      contactUs: "Contacto",
      privacy: "Privacidad",
      terms: "Términos",
      copyright: "© 2025 Wilder Africa.",
      heroTitle: "Descubre África. Vive lo Salvaje. Viaja Sin Límites.",
      heroDesc:
        "Safaris privados, vacaciones de playa de lujo y aventuras curadas en Kenia y más allá.",
      bookSafari: "Reserva Tu Safari",
      explorePackages: "Explorar Paquetes",
      yearsExp: "Años de Experiencia",
      happyTravelers: "Viajeros Felices",
      destinationsCount: "Destinos",
      search: "Buscar",
      whereTo: "¿A dónde?",
      guests: "Huéspedes",
      featured: "Paquetes Destacados",
      featuredDesc: "Aventuras curadas para el viajero exigente",
      all: "Todos",
      combo: "Combo",
      whyUs: "¿Por Qué Viajar Con Nosotros?",
      expertGuides: "Guías Expertos",
      customTrips: "Viajes Personalizados",
      bestPrice: "Mejor Precio",
      support247: "Soporte 24/7",
      ecoTourism: "Ecoturismo",
      premiumFleet: "Flota Premium",
      exploreDestinations: "Explora Nuestros Destinos",
      reviews: "Lo Que Dicen los Viajeros",
      specialOffer: "Oferta Especial",
      readyAdventure: "¿Listo Para Tu Próxima Aventura?",
      bookNow15: "Reserva ahora y obtén 15% de descuento.",
      freeCancellation: "Cancelación Gratuita",
      freeQuote: "Cotización Gratis",
      whatsappUs: "WhatsApp",
      responseTime: "Respuesta en 2 horas",
      fromBlog: "Desde Nuestro Blog",
      allArticles: "Todos los Artículos",
      viewAll: "Ver Todos los Paquetes",
      getDeals: "🌍 Ofertas Exclusivas",
      getDealsText: "Suscríbete para ofertas y consejos de viaje.",
      travelBlog: "Blog de Viajes",
      blogSubtitle: "Historias, consejos e inspiración.",
      details: "Detalles",
      enquire: "Consultar",
      bookNow: "Reservar",
    },
    fr: {
      home: "Accueil",
      safaris: "Safaris",
      beach: "Vacances à la Plage",
      international: "International",
      deals: "Offres en Vedette",
      about: "À Propos",
      contact: "Contact",
      blog: "Blog",
      quote: "Demander un Devis",
      getQuote: "DEVIS",
      allSafaris: "Tous les Safaris",
      allBeaches: "Toutes les Plages",
      allTours: "Tous les Tours",
      readMore: "Lire la Suite",
      subscribe: "S'abonner",
      yourEmail: "Votre email",
      stayUpdated: "📬 Restez Informé",
      subscribeText: "Abonnez-vous pour des histoires de voyage et des offres.",
      links: "Liens",
      destinations: "Destinations",
      contactUs: "Contact",
      privacy: "Confidentialité",
      terms: "Conditions",
      copyright: "© 2025 Wilder Africa.",
      heroTitle: "Découvrez l'Afrique. Vivez le Sauvage. Voyagez Sans Limites.",
      heroDesc:
        "Safaris privés, vacances balnéaires de luxe et aventures organisées au Kenya et au-delà.",
      bookSafari: "Réservez Votre Safari",
      explorePackages: "Explorer les Forfaits",
      yearsExp: "Ans d'Expérience",
      happyTravelers: "Voyageurs Heureux",
      destinationsCount: "Destinations",
      search: "Rechercher",
      whereTo: "Où aller?",
      guests: "Invités",
      featured: "Forfaits en Vedette",
      featuredDesc: "Aventures organisées pour le voyageur exigeant",
      all: "Tous",
      combo: "Combo",
      whyUs: "Pourquoi Voyager Avec Nous",
      expertGuides: "Guides Experts",
      customTrips: "Voyages Sur Mesure",
      bestPrice: "Meilleur Prix",
      support247: "Support 24/7",
      ecoTourism: "Écotourisme",
      premiumFleet: "Flotte Premium",
      exploreDestinations: "Explorez Nos Destinations",
      reviews: "Ce Que Disent les Voyageurs",
      specialOffer: "Offre Spéciale",
      readyAdventure: "Prêt Pour Votre Prochaine Aventure?",
      bookNow15: "Réservez maintenant et obtenez 15% de réduction.",
      freeCancellation: "Annulation Gratuite",
      freeQuote: "Devis Gratuit",
      whatsappUs: "WhatsApp",
      responseTime: "Réponse en 2 heures",
      fromBlog: "De Notre Blog",
      allArticles: "Tous les Articles",
      viewAll: "Voir Tous les Forfaits",
      getDeals: "🌍 Offres Exclusives",
      getDealsText: "Abonnez-vous pour des offres spéciales.",
      travelBlog: "Blog de Voyage",
      blogSubtitle: "Histoires, conseils et inspiration.",
      details: "Détails",
      enquire: "Renseigner",
      bookNow: "Réserver",
    },
    de: {
      home: "Startseite",
      safaris: "Safaris",
      beach: "Strandurlaub",
      international: "International",
      deals: "Top-Angebote",
      about: "Über Uns",
      contact: "Kontakt",
      blog: "Blog",
      quote: "Angebot Anfordern",
      getQuote: "ANGEBOT",
      allSafaris: "Alle Safaris",
      allBeaches: "Alle Strände",
      allTours: "Alle Touren",
      readMore: "Weiterlesen",
      subscribe: "Abonnieren",
      yourEmail: "Ihre E-Mail",
      stayUpdated: "📬 Bleiben Sie Informiert",
      subscribeText: "Abonnieren Sie Reisegeschichten und Angebote.",
      links: "Links",
      destinations: "Reiseziele",
      contactUs: "Kontakt",
      privacy: "Datenschutz",
      terms: "AGB",
      copyright: "© 2025 Wilder Africa.",
      heroTitle: "Entdecke Afrika. Erlebe die Wildnis. Reise Ohne Grenzen.",
      heroDesc:
        "Private Safaris, Luxus-Strandurlaub und kuratierte Abenteuer in Kenia und darüber hinaus.",
      bookSafari: "Safari Buchen",
      explorePackages: "Pakete Entdecken",
      yearsExp: "Jahre Erfahrung",
      happyTravelers: "Zufriedene Reisende",
      destinationsCount: "Reiseziele",
      search: "Suchen",
      whereTo: "Wohin?",
      guests: "Gäste",
      featured: "Ausgewählte Pakete",
      featuredDesc: "Kuratierte Abenteuer für anspruchsvolle Reisende",
      all: "Alle",
      combo: "Kombi",
      whyUs: "Warum Mit Uns Reisen",
      expertGuides: "Erfahrene Guides",
      customTrips: "Individuelle Reisen",
      bestPrice: "Bester Preis",
      support247: "24/7 Support",
      ecoTourism: "Ökotourismus",
      premiumFleet: "Premium-Flotte",
      exploreDestinations: "Unsere Reiseziele Entdecken",
      reviews: "Was Reisende Sagen",
      specialOffer: "Sonderangebot",
      readyAdventure: "Bereit Für Ihr Nächstes Abenteuer?",
      bookNow15: "Jetzt buchen und 15% Rabatt erhalten.",
      freeCancellation: "Kostenlose Stornierung",
      freeQuote: "Kostenloses Angebot",
      whatsappUs: "WhatsApp",
      responseTime: "Antwort in 2 Stunden",
      fromBlog: "Aus Unserem Blog",
      allArticles: "Alle Artikel",
      viewAll: "Alle Pakete Ansehen",
      getDeals: "🌍 Exklusive Angebote",
      getDealsText: "Abonnieren Sie für Sonderangebote und Reisetipps.",
      travelBlog: "Reiseblog",
      blogSubtitle: "Geschichten, Tipps und Inspiration.",
      details: "Details",
      enquire: "Anfragen",
      bookNow: "Jetzt Buchen",
    },
    zh: {
      home: "首页",
      safaris: "野生动物之旅",
      beach: "海滩度假",
      international: "国际旅游",
      deals: "精选优惠",
      about: "关于我们",
      contact: "联系我们",
      blog: "博客",
      quote: "获取报价",
      getQuote: "获取报价",
      allSafaris: "所有Safari",
      allBeaches: "所有海滩",
      allTours: "所有行程",
      readMore: "阅读更多",
      subscribe: "订阅",
      yourEmail: "您的电子邮箱",
      stayUpdated: "📬 获取最新资讯",
      subscribeText: "订阅以获得旅行故事和优惠。",
      links: "快速链接",
      destinations: "目的地",
      contactUs: "联系方式",
      privacy: "隐私政策",
      terms: "服务条款",
      copyright: "© 2025 Wilder Africa.",
      heroTitle: "探索非洲。体验野性。无限旅行。",
      heroDesc:
        "私人Safari、豪华海滩度假以及精心策划的肯尼亚及其他地区探险之旅。",
      bookSafari: "预订Safari",
      explorePackages: "探索套餐",
      yearsExp: "年经验",
      happyTravelers: "满意旅客",
      destinationsCount: "目的地",
      search: "搜索",
      whereTo: "去哪里？",
      guests: "人数",
      featured: "精选套餐",
      featuredDesc: "为挑剔旅行者精心策划的冒险之旅",
      all: "全部",
      combo: "组合",
      whyUs: "为什么选择我们",
      expertGuides: "专业向导",
      customTrips: "定制行程",
      bestPrice: "最优价格",
      support247: "全天候服务",
      ecoTourism: "生态旅游",
      premiumFleet: "豪华车队",
      exploreDestinations: "探索我们的目的地",
      reviews: "旅客评价",
      specialOffer: "特别优惠",
      readyAdventure: "准备好你的下一次冒险了吗？",
      bookNow15: "现在预订可享85折优惠。",
      freeCancellation: "免费取消",
      freeQuote: "免费报价",
      whatsappUs: "WhatsApp联系",
      responseTime: "2小时内回复",
      fromBlog: "博客精选",
      allArticles: "所有文章",
      viewAll: "查看所有套餐",
      getDeals: "🌍 独家优惠",
      getDealsText: "订阅获取特惠和旅行建议。",
      travelBlog: "旅行博客",
      blogSubtitle: "故事、建议与灵感。",
      details: "详情",
      enquire: "咨询",
      bookNow: "立即预订",
    },
  };

  let currentLang = localStorage.getItem("wa_lang") || "en";

  // Apply translation to elements with data-i18n attribute
  function applyTranslation(lang) {
    currentLang = lang;
    localStorage.setItem("wa_lang", lang);

    const t = translations[lang];
    if (!t) return;

    document.querySelectorAll("[data-i18n]").forEach((el) => {
      const key = el.dataset.i18n;
      if (t[key]) {
        if (el.tagName === "INPUT" && el.type !== "submit") {
          el.placeholder = t[key];
        } else {
          // preserve icons inside the element
          const icon = el.querySelector("i, .fas, .far, .fab");
          if (icon) {
            const iconHTML = icon.outerHTML;
            // check if icon is before or after text
            if (el.firstElementChild === icon) {
              el.innerHTML = iconHTML + " " + t[key];
            } else {
              el.innerHTML = t[key] + " " + iconHTML;
            }
          } else {
            el.textContent = t[key];
          }
        }
      }
    });

    // Update active state on language buttons
    document
      .querySelectorAll(".lang-option, .mobile-lang-btn")
      .forEach((btn) => {
        btn.classList.toggle("active", btn.dataset.lang === lang);
      });

    // Update lang button text
    const langFlags = {
      en: "🇬🇧 EN",
      es: "🇪🇸 ES",
      fr: "🇫🇷 FR",
      de: "🇩🇪 DE",
      zh: "🇨🇳 中文",
    };
    document.querySelectorAll(".lang-current").forEach((el) => {
      el.textContent = langFlags[lang] || langFlags.en;
    });
  }

  // Desktop language buttons
  document.querySelectorAll(".lang-option").forEach((btn) => {
    btn.addEventListener("click", () => {
      applyTranslation(btn.dataset.lang);
    });
  });

  // Mobile language buttons
  document.querySelectorAll(".mobile-lang-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      applyTranslation(btn.dataset.lang);
    });
  });

  // Apply saved language on load
  if (currentLang !== "en") {
    applyTranslation(currentLang);
  } else {
    // still mark active
    document
      .querySelectorAll(
        '.lang-option[data-lang="en"], .mobile-lang-btn[data-lang="en"]',
      )
      .forEach((b) => b.classList.add("active"));
  }
});

// Inject fade-in styles
const s = document.createElement("style");
s.textContent =
  ".fade-in{opacity:0;transform:translateY(30px);transition:opacity .7s cubic-bezier(.4,0,.2,1),transform .7s cubic-bezier(.4,0,.2,1)}.fade-in.visible{opacity:1;transform:translateY(0)}" +
  ".pkg-card{transition:opacity .3s ease,transform .3s ease}";
document.head.appendChild(s);

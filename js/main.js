document.addEventListener("DOMContentLoaded", function () {
  try {
    initPreloader();
    initScrollReveal();
    initSmoothScroll();
    initActiveNav();
    initMobileNav();
    initDesktopNavLayout();
    initNavScrollEffect();
    initSiteLinks();
    initHoraForm();
    initTestimonialCarousel();
    initPlanFlipCards();
    initMapEmbeds();
    initInstagramEmbeds();
    initHomeYoutubeFilters();
    initSpecialtyYoutubePanel();
    initSpecialtyTopicPills();
  } catch (err) {
    console.error("Ichtus site init:", err);
    document.querySelectorAll(".reveal").forEach(function (el) {
      el.classList.add("revealed");
    });
    var preloader = document.getElementById("preloader");
    if (preloader) {
      preloader.remove();
    }
    document.body.classList.remove("preloader-active");
  }
});

function getBookingUrl() {
  var cfg = window.IchtusConfig;
  return (cfg && cfg.booking && cfg.booking.url) || "https://ff.healthatom.io/gHGMm0";
}

function getFloatWhatsApp() {
  var cfg = window.IchtusConfig;
  if (cfg && cfg.whatsapp && cfg.whatsapp.float) {
    return cfg.whatsapp.float;
  }
  if (cfg && cfg.phones && cfg.phones.casaMatriz && cfg.phones.casaMatriz.primary) {
    return cfg.phones.casaMatriz.primary.wa;
  }
  return "56983749487";
}

function initSiteLinks() {
  var bookingUrl = getBookingUrl();
  document.querySelectorAll(".btn-reserva").forEach(function (link) {
    link.setAttribute("href", bookingUrl);
    link.setAttribute("target", "_blank");
    link.setAttribute("rel", "noopener");
  });

  document.querySelectorAll('a.btn-primary-custom[href="contacto.html"]').forEach(function (link) {
    if (/reserva/i.test(link.textContent)) {
      link.setAttribute("href", bookingUrl);
      link.setAttribute("target", "_blank");
      link.setAttribute("rel", "noopener");
    }
  });

  var wa = getFloatWhatsApp();
  document.querySelectorAll(".whatsapp-float").forEach(function (link) {
    link.setAttribute("href", "https://wa.me/" + wa);
  });

  var siteEmail = (window.IchtusConfig && window.IchtusConfig.site && window.IchtusConfig.site.email) || "contacto@clinicaichtus.cl";
  document.querySelectorAll('a[href^="mailto:contacto@"], a.contact-mailto-btn').forEach(function (link) {
    link.setAttribute("href", "mailto:" + siteEmail);
    if (link.classList.contains("contact-mailto-btn")) {
      var icon = link.querySelector("i");
      link.textContent = "";
      if (icon) {
        link.appendChild(icon);
        link.appendChild(document.createTextNode(" " + siteEmail));
      } else {
        link.textContent = siteEmail;
      }
    }
  });
  document.querySelectorAll('.contact-card a[href^="mailto:"]').forEach(function (link) {
    link.setAttribute("href", "mailto:" + siteEmail);
    link.textContent = siteEmail;
  });
}

function initPreloader() {
  var preloader = document.getElementById("preloader");
  if (!preloader) return;

  var page = window.location.pathname.split("/").pop() || "index.html";
  var isHome =
    page === "index.html" ||
    page === "index.php" ||
    page === "" ||
    document.body.classList.contains("page-home");

  if (!isHome) {
    preloader.remove();
    return;
  }

  document.body.classList.add("preloader-active");
  var minDuration =
    (window.IchtusConfig && window.IchtusConfig.preloader.minDuration) || 1800;
  var start = Date.now();
  var forceHideMs = 6500;

  function hidePreloader() {
    var elapsed = Date.now() - start;
    var delay = Math.max(0, minDuration - elapsed);
    setTimeout(function () {
      preloader.classList.add("preloader-hidden");
      document.body.classList.remove("preloader-active");
      setTimeout(function () {
        preloader.remove();
      }, 600);
    }, delay);
  }

  var forceTimer = setTimeout(function () {
    preloader.classList.add("preloader-hidden");
    document.body.classList.remove("preloader-active");
    preloader.remove();
  }, forceHideMs);

  function onReadyHide() {
    clearTimeout(forceTimer);
    hidePreloader();
  }

  if (document.readyState === "complete") {
    onReadyHide();
  } else {
    window.addEventListener("load", onReadyHide);
  }
}

function initScrollReveal() {
  var items = document.querySelectorAll(".reveal");
  if (!items.length) return;

  if (typeof IntersectionObserver === "undefined") {
    items.forEach(function (el) {
      el.classList.add("revealed");
    });
    return;
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("revealed");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
  );

  items.forEach(function (el) {
    observer.observe(el);
  });

  window.setTimeout(function () {
    items.forEach(function (el) {
      el.classList.add("revealed");
    });
  }, 4000);
}

function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      if (this.closest(".specialty-subnav--topics")) return;
      var href = this.getAttribute("href");
      if (href.length <= 1) return;
      var target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });
}

function navPageKey(path) {
  var name = path || "index.php";
  if (name === "" || name === "/") {
    return "index.php";
  }
  return name.replace(/\.html$/i, ".php");
}

function initActiveNav() {
  var current = navPageKey(window.location.pathname.split("/").pop());
  document.querySelectorAll(".main-nav .nav-link[data-page]").forEach(function (link) {
    var page = navPageKey(link.getAttribute("data-page"));
    var isSpecialty =
      page === "especialidades.php" && current.indexOf("especialidades") === 0;
    var isClinicSection =
      page === "nuestra-clinica.php" &&
      (current === "nuestra-clinica.php" ||
        current === "profesionales.php" ||
        current === "testimonios.php");
    if (
      page === current ||
      (current === "index.php" && page === "index.php") ||
      isSpecialty ||
      isClinicSection
    ) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });

  document.querySelectorAll(".main-nav .dropdown-item[data-page]").forEach(function (link) {
    var page = navPageKey(link.getAttribute("data-page"));
    if (page === current) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
}

function initMobileNav() {
  var collapse = document.getElementById("mainNavCollapse");
  if (!collapse || typeof bootstrap === "undefined") return;

  document.querySelectorAll(".main-nav .nav-link").forEach(function (link) {
    link.addEventListener("click", function (e) {
      if (link.classList.contains("dropdown-toggle") && window.innerWidth >= 992) {
        return;
      }
      if (window.innerWidth < 992 && collapse.classList.contains("show")) {
        bootstrap.Collapse.getOrCreateInstance(collapse).hide();
      }
    });
  });

  document.querySelectorAll(".main-nav .dropdown-item").forEach(function (link) {
    link.addEventListener("click", function () {
      if (window.innerWidth < 992 && collapse.classList.contains("show")) {
        bootstrap.Collapse.getOrCreateInstance(collapse).hide();
      }
    });
  });
}

function initDesktopNavLayout() {
  var collapse = document.getElementById("mainNavCollapse");
  if (!collapse) return;

  function sync() {
    if (window.innerWidth >= 992) {
      collapse.classList.add("show");
    }
  }

  sync();
  window.addEventListener("resize", sync, { passive: true });
}

function initNavScrollEffect() {
  var nav = document.querySelector(".main-nav");
  if (!nav) return;

  function updateNav() {
    if (window.scrollY > 12) {
      nav.classList.add("is-scrolled");
    } else {
      nav.classList.remove("is-scrolled");
    }
  }

  updateNav();
  window.addEventListener("scroll", updateNav, { passive: true });
}

function getAconcaguaWhatsApp() {
  var cfg = window.IchtusConfig;
  if (cfg && cfg.phones && cfg.phones.aconcagua && cfg.phones.aconcagua.wa) {
    return cfg.phones.aconcagua.wa;
  }
  if (cfg && cfg.whatsapp) {
    return cfg.whatsapp.booking || cfg.whatsapp.aconcagua;
  }
  return "56934005411";
}

function initHoraForm() {
  var horaForm = document.getElementById("horaForm");
  if (!horaForm) return;

  horaForm.addEventListener("submit", function (e) {
    e.preventDefault();
    var rut = document.getElementById("rutPaciente").value.trim();
    if (!rut) {
      alert("Por favor ingrese el RUT del paciente.");
      return;
    }
    var wa = horaForm.getAttribute("data-wa") || getAconcaguaWhatsApp();
    var msg =
      "hola este es mi rut " + rut + " y quiero consultar por una hora";
    window.open(
      "https://wa.me/" + wa + "?text=" + encodeURIComponent(msg),
      "_blank",
      "noopener"
    );
  });
}

function initTestimonialCarousel() {
  var carousel = document.getElementById("testimonialCarousel");
  if (!carousel) return;

  var stripImgs = document.querySelectorAll(".testimonial-strip-img");

  function syncStrip(index) {
    stripImgs.forEach(function (img, i) {
      img.classList.toggle("is-active", i === index);
    });
  }

  carousel.addEventListener("slid.bs.carousel", function (e) {
    syncStrip(e.to);
  });

  syncStrip(0);
}

function initPlanFlipCards() {
  document.querySelectorAll(".plan-flip-card").forEach(function (card) {
    card.addEventListener("click", function (e) {
      if (e.target.closest("a, button")) return;
      card.classList.toggle("is-flipped");
    });
  });
}

function initInstagramEmbeds() {
  if (!document.querySelector(".instagram-media")) {
    return;
  }
  if (window.instgrm && window.instgrm.Embeds && typeof window.instgrm.Embeds.process === "function") {
    window.instgrm.Embeds.process();
    return;
  }
  var existing = document.getElementById("instagram-embed-js");
  if (existing) {
    return;
  }
  var script = document.createElement("script");
  script.id = "instagram-embed-js";
  script.async = true;
  script.src = "https://www.instagram.com/embed.js";
  document.body.appendChild(script);
}

function initMapEmbeds() {
  var maps = window.IchtusConfig && window.IchtusConfig.maps;
  if (!maps) return;

  var casa = maps.casaMatriz || maps.laCopa;
  if (casa && casa.embed) {
    document.querySelectorAll(".map-embed--la-copa").forEach(function (iframe) {
      if (!iframe.getAttribute("src")) {
        iframe.setAttribute("src", casa.embed);
      }
    });
  }

  if (maps.aconcagua && maps.aconcagua.embed) {
    document.querySelectorAll(".map-embed--aconcagua").forEach(function (iframe) {
      if (!iframe.getAttribute("src")) {
        iframe.setAttribute("src", maps.aconcagua.embed);
      }
    });
  }
}

function initSpecialtyTopicPills() {
  var nav = document.querySelector(".specialty-subnav--topics");
  var summaryEl = document.getElementById("specialty-intro-summary");
  if (!nav || !summaryEl) return;

  var pills = nav.querySelectorAll(".specialty-topic-pill");
  if (!pills.length) return;

  function setSummary(text) {
    if (!text) return;
    summaryEl.classList.add("is-updating");
    window.setTimeout(function () {
      summaryEl.textContent = text;
      summaryEl.classList.remove("is-updating");
    }, 120);
  }

  function openTopicPanel(anchorId) {
    if (!anchorId) return;
    var panel = document.getElementById(anchorId);
    if (!panel) return;
    var btn = document.querySelector('.accordion-button[data-bs-target="#' + anchorId + '"]');
    if (btn) btn.click();
    window.setTimeout(function () {
      panel.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }, 200);
  }

  function highlightSpecialtyYoutube(anchorId) {
    if (typeof window.highlightSpecialtyYoutubeCards === "function") {
      window.highlightSpecialtyYoutubeCards(anchorId);
    }
  }

  pills.forEach(function (pill) {
    pill.addEventListener("click", function () {
      pills.forEach(function (p) {
        p.classList.remove("active");
      });
      pill.classList.add("active");
      setSummary(pill.getAttribute("data-topic-summary") || "");
      openTopicPanel(pill.getAttribute("data-topic-target") || "");
      highlightSpecialtyYoutube(pill.getAttribute("data-topic-target") || "");
    });
  });

  var active = nav.querySelector(".specialty-topic-pill.active") || pills[0];
  if (active) {
    setSummary(active.getAttribute("data-topic-summary") || "");
    highlightSpecialtyYoutube(active.getAttribute("data-topic-target") || "");
  }
}

function initHomeYoutubeFilters() {
  var panel = document.getElementById("homeYoutubePanel");
  if (!panel) return;

  var pills = panel.querySelectorAll("[data-youtube-area-filter]");
  var cards = panel.querySelectorAll(".specialty-youtube-card");
  if (!pills.length || !cards.length) return;

  pills.forEach(function (pill) {
    pill.addEventListener("click", function () {
      var area = pill.getAttribute("data-youtube-area-filter") || "all";
      pills.forEach(function (p) {
        p.classList.remove("active");
        p.setAttribute("aria-pressed", "false");
      });
      pill.classList.add("active");
      pill.setAttribute("aria-pressed", "true");

      cards.forEach(function (card) {
        var cardArea = card.getAttribute("data-area-slug") || "";
        var show = area === "all" || cardArea === area;
        card.hidden = !show;
      });
    });
  });
}

function initSpecialtyYoutubePanel() {
  var list = document.getElementById("specialtyYoutubeList");
  if (!list) return;

  window.highlightSpecialtyYoutubeCards = function (anchorId) {
    var cards = list.querySelectorAll(".specialty-youtube-card");
    cards.forEach(function (card) {
      var match = anchorId && card.getAttribute("data-topic-anchor") === anchorId;
      card.classList.toggle("is-highlight", !!match);
    });
  };

  var accordion = document.querySelector(".specialty-accordion");
  if (accordion) {
    accordion.addEventListener("shown.bs.collapse", function (ev) {
      if (ev.target && ev.target.id) {
        window.highlightSpecialtyYoutubeCards(ev.target.id);
      }
    });
  }

  var firstPill = document.querySelector(".specialty-topic-pill.active");
  if (firstPill) {
    window.highlightSpecialtyYoutubeCards(firstPill.getAttribute("data-topic-target") || "");
  }
}

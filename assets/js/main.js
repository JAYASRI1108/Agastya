const carousel = document.querySelector("[data-carousel]");

if (carousel) {
  const slides = Array.from(carousel.querySelectorAll("[data-slide]"));
  const dots = Array.from(carousel.querySelectorAll("[data-carousel-dot]"));
  const prevButton = carousel.querySelector("[data-carousel-prev]");
  const nextButton = carousel.querySelector("[data-carousel-next]");
  let activeIndex = 0;
  let autoplayId;

  const showSlide = (index) => {
    activeIndex = (index + slides.length) % slides.length;

    slides.forEach((slide, slideIndex) => {
      slide.classList.toggle("is-active", slideIndex === activeIndex);
    });

    dots.forEach((dot, dotIndex) => {
      dot.classList.toggle("is-active", dotIndex === activeIndex);
    });
  };

  const startAutoplay = () => {
    autoplayId = window.setInterval(() => {
      showSlide(activeIndex + 1);
    }, 5000);
  };

  const resetAutoplay = () => {
    window.clearInterval(autoplayId);
    startAutoplay();
  };

  prevButton.addEventListener("click", () => {
    showSlide(activeIndex - 1);
    resetAutoplay();
  });

  nextButton.addEventListener("click", () => {
    showSlide(activeIndex + 1);
    resetAutoplay();
  });

  dots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
      showSlide(index);
      resetAutoplay();
    });
  });

  startAutoplay();
}

const heroSwiper = document.querySelector(".hero-swiper");

if (heroSwiper && window.Swiper) {
  new Swiper(heroSwiper, {
    loop: true,
    speed: 900,
    effect: "fade",
    fadeEffect: {
      crossFade: true,
    },
    autoplay: {
      delay: 5200,
      disableOnInteraction: false,
    },
    navigation: {
      prevEl: ".hero-swiper-prev",
      nextEl: ".hero-swiper-next",
    },
    pagination: {
      el: ".hero-swiper-pagination",
      clickable: true,
      bulletClass: "carousel-dot",
      bulletActiveClass: "is-active",
      renderBullet: (index, className) => (
        `<button class="${className}" type="button" aria-label="Show slide ${index + 1}"></button>`
      ),
    },
  });
}

if (window.jQuery && jQuery.fn.slick) {
  jQuery("[data-slick-cards]").each(function () {
    const slider = jQuery(this);

    if (!slider.hasClass("slick-initialized")) {
      slider.slick({
        arrows: false,
        dots: true,
        infinite: true,
        speed: 520,
        autoplay: true,
        autoplaySpeed: 3600,
        slidesToShow: 4,
        slidesToScroll: 1,
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 2,
            },
          },
          {
            breakpoint: 640,
            settings: {
              slidesToShow: 1,
            },
          },
        ],
      });
    }
  });
}

const revealItems = document.querySelectorAll("[data-reveal]");

if (revealItems.length) {
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-visible", "animate__animated", "animate__fadeInUp");
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.16 });

  revealItems.forEach((item) => revealObserver.observe(item));
}

const siteAudio = document.createElement("audio");
siteAudio.src = "assets/song.mp3";
siteAudio.loop = true;
siteAudio.preload = "none";

const savedAudioTime = Number(window.localStorage.getItem("agastya_audio_time") || "0");
const shouldResumeAudio = window.localStorage.getItem("agastya_audio_playing") === "true";

if (Number.isFinite(savedAudioTime) && savedAudioTime > 0) {
  siteAudio.currentTime = savedAudioTime;
}

const siteAudioButton = document.createElement("button");
siteAudioButton.className = "site-audio-toggle";
siteAudioButton.type = "button";
siteAudioButton.setAttribute("aria-label", "Play background music");
siteAudioButton.setAttribute("aria-pressed", "false");
siteAudioButton.textContent = "Music";

document.body.append(siteAudio, siteAudioButton);

const setAudioButtonPlaying = (isPlaying) => {
  siteAudioButton.classList.toggle("is-playing", isPlaying);
  siteAudioButton.setAttribute("aria-label", isPlaying ? "Pause background music" : "Play background music");
  siteAudioButton.setAttribute("aria-pressed", String(isPlaying));
  siteAudioButton.textContent = isPlaying ? "Pause" : "Music";
};

const saveAudioState = () => {
  window.localStorage.setItem("agastya_audio_time", String(siteAudio.currentTime || 0));
  window.localStorage.setItem("agastya_audio_playing", String(!siteAudio.paused));
};

siteAudioButton.addEventListener("click", async () => {
  if (siteAudio.paused) {
    try {
      await siteAudio.play();
      setAudioButtonPlaying(true);
      saveAudioState();
    } catch (error) {
      setAudioButtonPlaying(false);
    }
  } else {
    siteAudio.pause();
    setAudioButtonPlaying(false);
    saveAudioState();
  }
});

siteAudio.addEventListener("timeupdate", saveAudioState);
siteAudio.addEventListener("pause", saveAudioState);
siteAudio.addEventListener("play", saveAudioState);
window.addEventListener("pagehide", saveAudioState);

if (shouldResumeAudio) {
  window.setTimeout(async () => {
    try {
      await siteAudio.play();
      setAudioButtonPlaying(true);
    } catch (error) {
      setAudioButtonPlaying(false);
      window.localStorage.setItem("agastya_audio_playing", "false");
    }
  }, 250);
}

const floatingContact = document.createElement("div");
floatingContact.className = "floating-contact-actions";
floatingContact.innerHTML = `
  <a class="floating-contact-button is-instagram" href="https://www.instagram.com/agathiyarnadijothidam?utm_source=qr&igsh=aHphNDg3MmxrMTdv" target="_blank" rel="noopener" aria-label="Follow us on Instagram">
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M8 3.2h8A4.8 4.8 0 0 1 20.8 8v8a4.8 4.8 0 0 1-4.8 4.8H8A4.8 4.8 0 0 1 3.2 16V8A4.8 4.8 0 0 1 8 3.2Zm0 1.8A3 3 0 0 0 5 8v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm4 3.5a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm0 1.8a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4Zm4-2.7a.9.9 0 1 1 0 1.8.9.9 0 0 1 0-1.8Z"/>
    </svg>
  </a>
  <a class="floating-contact-button is-whatsapp" href="https://wa.me/919384734359" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M12 2.8a9.1 9.1 0 0 0-7.8 13.8l-1 4 4.1-1a9.1 9.1 0 1 0 4.7-16.8Zm0 1.8a7.3 7.3 0 0 1 6.2 11.2 7.3 7.3 0 0 1-9.9 2.5l-.3-.2-2.4.6.6-2.3-.2-.4A7.3 7.3 0 0 1 12 4.6Zm-3 3.9c-.2 0-.5.1-.7.4-.3.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.9 4.5 3.9 2.2.9 2.7.7 3.2.7.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.2-.2-.5-.4l-1.7-.8c-.2-.1-.4-.1-.6.1-.2.3-.7.9-.9 1.1-.1.2-.3.2-.6.1a6 6 0 0 1-1.8-1.1 6.8 6.8 0 0 1-1.3-1.6c-.1-.3 0-.4.1-.6l.4-.4c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.8-1.8c-.2-.5-.4-.5-.6-.5H9Z"/>
    </svg>
  </a>
  <a class="floating-contact-button is-phone" href="tel:+919384734359" aria-label="Call Shri Agastya">
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M6.6 3.3c.5-.2 1.1 0 1.4.5l1.7 3.1c.3.5.2 1.1-.2 1.5l-1.2 1.1c.8 1.7 2.5 3.4 4.2 4.2l1.1-1.2c.4-.4 1-.5 1.5-.2l3.1 1.7c.5.3.7.9.5 1.4l-.8 2.7c-.2.6-.7 1-1.3 1A11.7 11.7 0 0 1 5 7.4c0-.6.4-1.1 1-1.3l.6-2.8Zm10.1 1.3a.9.9 0 0 1 1.1-.7 4.1 4.1 0 0 1 2.3 2.3.9.9 0 1 1-1.7.5 2.3 2.3 0 0 0-1.2-1.2.9.9 0 0 1-.5-.9Zm-1 3.4a.9.9 0 0 1 1.1-.6c.4.1.7.4.8.8a.9.9 0 0 1-1.7.5.6.6 0 0 0-.3-.3.9.9 0 0 1 .1-1.4Z"/>
    </svg>
  </a>
`;
document.body.append(floatingContact);

const languageSwitcher = document.createElement("div");
languageSwitcher.className = "site-language-switcher notranslate";
languageSwitcher.setAttribute("translate", "no");
languageSwitcher.innerHTML = `
  <label class="notranslate" translate="no">
    <span>Language</span>
    <select class="notranslate" translate="no" aria-label="Choose website language">
      <option value="en">English</option>
      <option value="ta">Tamil</option>
      <option value="te">Telugu</option>
      <option value="hi">Hindi</option>
    </select>
  </label>
`;
const navLinks = document.querySelector(".nav-links");
const navCta = document.querySelector(".nav-cta");
const navbar = document.querySelector(".navbar");

if (navbar && navLinks) {
  const menuToggle = document.createElement("button");
  menuToggle.className = "menu-toggle";
  menuToggle.type = "button";
  menuToggle.setAttribute("aria-label", "Open navigation menu");
  menuToggle.setAttribute("aria-expanded", "false");
  menuToggle.setAttribute("aria-controls", "primary-navigation-menu");
  menuToggle.innerHTML = "<span></span><span></span><span></span>";

  const navBackdrop = document.createElement("button");
  navBackdrop.className = "nav-backdrop";
  navBackdrop.type = "button";
  navBackdrop.setAttribute("aria-label", "Close navigation menu");

  const navClose = document.createElement("button");
  navClose.className = "nav-drawer-close";
  navClose.type = "button";
  navClose.setAttribute("aria-label", "Close navigation menu");
  navClose.innerHTML = "&times;";

  navLinks.id = "primary-navigation-menu";
  navLinks.prepend(navClose);
  navbar.append(menuToggle);
  document.body.append(navBackdrop);
  let navCloseTimer;

  const setMenuOpen = (isOpen) => {
    window.clearTimeout(navCloseTimer);

    if (isOpen) {
      navLinks.classList.add("is-ready", "is-open");
    } else {
      navLinks.classList.remove("is-open");
      navCloseTimer = window.setTimeout(() => {
        navLinks.classList.remove("is-ready");
      }, 260);
    }

    menuToggle.classList.toggle("is-open", isOpen);
    navBackdrop.classList.toggle("is-open", isOpen);
    document.body.classList.toggle("nav-open", isOpen);
    menuToggle.setAttribute("aria-expanded", String(isOpen));
    menuToggle.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");
  };

  navLinks.addEventListener("click", (event) => {
    const dropdownTrigger = event.target.closest(".nav-dropdown-trigger");

    if (!dropdownTrigger || window.innerWidth > 820) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();

    const dropdown = dropdownTrigger.closest(".nav-dropdown");

    if (!dropdown) {
      return;
    }

    navLinks.querySelectorAll(".nav-dropdown.is-open").forEach((openDropdown) => {
      if (openDropdown !== dropdown) {
        openDropdown.classList.remove("is-open");
      }
    });

    dropdown.classList.toggle("is-open");
  }, true);

  menuToggle.addEventListener("click", () => {
    setMenuOpen(!navLinks.classList.contains("is-open"));
  });

  navBackdrop.addEventListener("click", () => setMenuOpen(false));
  navClose.addEventListener("click", () => setMenuOpen(false));

  navLinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
      if (window.innerWidth <= 820 && link.classList.contains("nav-dropdown-trigger")) {
        return;
      }

      setMenuOpen(false);
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
      setMenuOpen(false);
    }
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 820) {
      setMenuOpen(false);
    }
  });
}

if (navLinks) {
  if (navCta) {
    navLinks.insertBefore(languageSwitcher, navCta);
  } else {
    navLinks.append(languageSwitcher);
  }
} else {
  document.body.append(languageSwitcher);
}

const googleTranslateElement = document.createElement("div");
googleTranslateElement.id = "google_translate_element";
googleTranslateElement.hidden = true;
document.body.append(googleTranslateElement);

window.googleTranslateElementInit = () => {
  if (!window.google || !window.google.translate) {
    return;
  }

  new window.google.translate.TranslateElement({
    pageLanguage: "en",
    includedLanguages: "en,ta,te,hi",
    autoDisplay: false,
  }, "google_translate_element");
};

const languageSelect = languageSwitcher.querySelector("select");
const savedLanguage = window.localStorage.getItem("agastya_language") || "en";
const languageLabels = {
  en: "English",
  ta: "Tamil",
  te: "Telugu",
  hi: "Hindi",
};

const restoreLanguageLabels = () => {
  if (!languageSelect) {
    return;
  }

  Array.from(languageSelect.options).forEach((option) => {
    const label = languageLabels[option.value];

    if (label) {
      option.textContent = label;
    }
  });
};

if (languageSelect) {
  restoreLanguageLabels();
  languageSelect.value = savedLanguage;
  languageSelect.addEventListener("pointerdown", restoreLanguageLabels);
  languageSelect.addEventListener("focus", restoreLanguageLabels);
}

const applyLanguage = (languageCode) => {
  const googleCombo = document.querySelector(".goog-te-combo");

  if (!googleCombo) {
    window.setTimeout(() => applyLanguage(languageCode), 300);
    return;
  }

  googleCombo.value = languageCode;
  googleCombo.dispatchEvent(new Event("change"));
};

if (languageSelect) {
  languageSelect.addEventListener("change", () => {
    restoreLanguageLabels();
    const selectedLanguage = languageSelect.value;
    window.localStorage.setItem("agastya_language", selectedLanguage);
    applyLanguage(selectedLanguage);
    window.setTimeout(restoreLanguageLabels, 600);
  });
}

const translateScript = document.createElement("script");
translateScript.src = "https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
translateScript.async = true;
document.head.append(translateScript);

if (savedLanguage !== "en") {
  applyLanguage(savedLanguage);
}

window.setInterval(restoreLanguageLabels, 1500);

const tiltCards = document.querySelectorAll("[data-tilt-card]");

if (tiltCards.length) {
  tiltCards.forEach((card) => {
    card.addEventListener("pointermove", (event) => {
      const bounds = card.getBoundingClientRect();
      const x = (event.clientX - bounds.left) / bounds.width - 0.5;
      const y = (event.clientY - bounds.top) / bounds.height - 0.5;

      card.style.setProperty("--tilt-x", `${x * 5}deg`);
      card.style.setProperty("--tilt-y", `${y * -5}deg`);
    });

    card.addEventListener("pointerleave", () => {
      card.style.setProperty("--tilt-x", "0deg");
      card.style.setProperty("--tilt-y", "0deg");
    });
  });
}

const previewModal = document.querySelector("[data-preview-modal]");
const previewImage = document.querySelector("[data-preview-img]");
const previewTitle = document.querySelector("[data-preview-title]");
const previewCards = document.querySelectorAll("[data-preview-card]");
const previewPrev = document.querySelector("[data-preview-prev]");
const previewNext = document.querySelector("[data-preview-next]");

if (previewModal && previewImage && previewTitle && previewCards.length) {
  const previewItems = Array.from(previewCards);
  let lastFocusedCard = null;
  let activePreviewIndex = 0;

  const setPreview = (index) => {
    activePreviewIndex = (index + previewItems.length) % previewItems.length;
    const activeCard = previewItems[activePreviewIndex];
    const image = activeCard.dataset.previewImage;
    const title = activeCard.dataset.previewTitle || "";

    if (!image) {
      return;
    }

    previewImage.src = image;
    previewImage.alt = title;
    previewTitle.textContent = title;
  };

  const movePreview = (direction) => {
    setPreview(activePreviewIndex + direction);
  };

  const openPreview = (card) => {
    const image = card.dataset.previewImage;
    const title = card.dataset.previewTitle || "";
    const startIndex = Math.max(previewItems.indexOf(card), 0);

    if (!image) {
      return;
    }

    if (window.jQuery && jQuery.magnificPopup) {
      jQuery.magnificPopup.open({
        items: previewItems.map((previewCard) => ({
          src: previewCard.dataset.previewImage,
          title: previewCard.dataset.previewTitle || "",
        })),
        gallery: {
          enabled: true,
          navigateByImgClick: true,
          preload: [1, 1],
        },
        index: startIndex,
        type: "image",
        closeOnContentClick: false,
        closeBtnInside: false,
        fixedContentPos: true,
        image: {
          titleSrc: "title",
        },
        mainClass: "mfp-fade chapter-mfp",
        removalDelay: 180,
      });
      return;
    }

    lastFocusedCard = card;
    setPreview(startIndex);
    previewModal.classList.add("is-open");
    previewModal.setAttribute("aria-hidden", "false");
    document.body.classList.add("preview-lock");

    const closeButton = previewModal.querySelector("[data-preview-close]");
    if (closeButton) {
      closeButton.focus();
    }
  };

  const closePreview = () => {
    previewModal.classList.remove("is-open");
    previewModal.setAttribute("aria-hidden", "true");
    document.body.classList.remove("preview-lock");
    previewImage.src = "";

    if (lastFocusedCard) {
      lastFocusedCard.focus();
    }
  };

  previewCards.forEach((card) => {
    card.addEventListener("click", () => openPreview(card));

    card.addEventListener("keydown", (event) => {
      if (event.key === "Enter" || event.key === " ") {
        event.preventDefault();
        openPreview(card);
      }
    });
  });

  previewModal.querySelectorAll("[data-preview-close]").forEach((control) => {
    control.addEventListener("click", closePreview);
  });

  if (previewPrev) {
    previewPrev.addEventListener("click", () => movePreview(-1));
  }

  if (previewNext) {
    previewNext.addEventListener("click", () => movePreview(1));
  }

  document.addEventListener("keydown", (event) => {
    if (!previewModal.classList.contains("is-open")) {
      return;
    }

    if (event.key === "Escape") {
      closePreview();
    }

    if (event.key === "ArrowLeft") {
      movePreview(-1);
    }

    if (event.key === "ArrowRight") {
      movePreview(1);
    }
  });
}

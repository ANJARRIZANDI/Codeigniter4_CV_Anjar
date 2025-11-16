/*==================================
 * NEW_SCRIPT.JS - INTERACTIVITY (IMPROVED)
 *==================================*/

document.addEventListener("DOMContentLoaded", () => {
  // ====================================================
  // I. CORE UTILITIES & INITIAL SETUP
  // ====================================================
  const body = document.body;
  const header = document.getElementById("main-header");

  /**
   * Mengambil elemen, memastikan keberadaan, dan menjalankan fungsi.
   * @param {string} selector - CSS Selector.
   * @param {function} callback - Fungsi yang akan dijalankan.
   */
  const runIfElementExists = (selector, callback) => {
    const element = document.querySelector(selector);
    if (element) {
      callback(element);
    }
  };

  // ====================================================
  // II. 1. Theme Toggle (Dark/Light Mode) 🌙
  // ====================================================
  const initThemeToggle = (toggleElement) => {
    const savedTheme = localStorage.getItem("theme") || "light";
    body.setAttribute("data-theme", savedTheme);
    updateToggleIcon(savedTheme);

    toggleElement.addEventListener("click", () => {
      const currentTheme = body.getAttribute("data-theme");
      const newTheme = currentTheme === "light" ? "dark" : "light";
      body.setAttribute("data-theme", newTheme);
      localStorage.setItem("theme", newTheme);
      updateToggleIcon(newTheme);
    });
  };

  const updateToggleIcon = (theme) => {
    const icon = document.querySelector("#theme-toggle i");
    if (icon) {
      const isDark = theme === "dark";
      icon.classList.toggle("fa-sun", isDark);
      icon.classList.toggle("fa-moon", !isDark);
    }
  };

  runIfElementExists("#theme-toggle", initThemeToggle);

  // ====================================================
  // III. 2. Active Navigation on Click
  // ====================================================
  const initNavOnClick = () => {
    document.querySelectorAll(".navbar-nav .nav-link").forEach((link) => {
      link.addEventListener("click", function (e) {
        // Hapus 'active' dari semua item
        document.querySelectorAll(".nav-item.active").forEach((item) => {
          item.classList.remove("active");
        });

        // Tambahkan 'active' ke elemen <li> induk
        const parentItem = this.closest(".nav-item");
        if (parentItem) {
          parentItem.classList.add("active");
        }

        // Opsional: Tutup menu collapse Bootstrap di mobile setelah klik
        // const toggler = document.querySelector('.navbar-toggler[aria-expanded="true"]');
        // if (toggler) { toggler.click(); }
      });
    });
  };

  initNavOnClick();

  // ====================================================
  // IV. 3. Scroll Reveal Animation & PROGRESS BAR ANIMATION ✨
  // ====================================================
  const initScrollReveal = () => {
    const revealElements = document.querySelectorAll(".reveal-element");
    const observerOptions = {
      root: null, // viewport
      rootMargin: "0px",
      threshold: 0.1, // Trigger when 10% of element is visible
    };

    const handleIntersection = (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const target = entry.target;
          target.classList.add("visible");

          // --- ANIMASI PROGRESS BAR (Horizontal & Circular) ---
          // Logika ditarik keluar ke fungsi terpisah agar lebih bersih
          animateProgressBars(target);

          // Stop observing once element is visible
          observer.unobserve(target);
        }
      });
    };

    const animateProgressBars = (container) => {
      // Horizontal Bar
      const progressBar = container.querySelector(
        ".custom-progress-bar .progress-bar"
      );
      if (progressBar) {
        const finalWidth = progressBar.getAttribute("data-final-width");
        if (finalWidth) {
          progressBar.style.width = finalWidth;
        }
      }

      // Circular Bar
      const circleBar = container.querySelector(".circle-progress-bar");
      if (circleBar) {
        const finalOffset = circleBar.getAttribute("data-final-offset");
        if (finalOffset !== null) {
          circleBar.style.strokeDashoffset = finalOffset;
        }
      }
    };

    const observer = new IntersectionObserver(
      handleIntersection,
      observerOptions
    );

    revealElements.forEach((element) => {
      element.classList.remove("visible");
      observer.observe(element);
    });
  };

  initScrollReveal();

  // ====================================================
  // V. 4. Smart Scroll Header (Hiding Navbar & Shadow) 🧭
  // ====================================================
  const initSmartHeader = (headerElement) => {
    let lastScrollY = window.scrollY;
    const scrollThreshold = 75; // Ambang batas scroll agar tidak berkedip di bagian atas

    const handleScroll = () => {
      const currentScrollY = window.scrollY;

      // Logika Header Hidden/Shown
      if (currentScrollY > lastScrollY && currentScrollY > scrollThreshold) {
        headerElement.classList.add("header-hidden");
      } else if (currentScrollY < lastScrollY) {
        headerElement.classList.remove("header-hidden");
      }

      // Logika Shadow
      headerElement.classList.toggle("scrolled", currentScrollY > 10);

      lastScrollY = currentScrollY;
    };

    // PENTING: Menggunakan Throttle/Debounce jika logika scroll berat.
    // Untuk saat ini, kita akan menggunakan listeners biasa
    window.addEventListener("scroll", handleScroll);
    // Panggil saat load untuk mengatur shadow awal
    handleScroll();
  };

  if (header) {
    initSmartHeader(header);
  }

  // ====================================================
  // VI. 5. Simple Form Submission Handling (Cleaned up) 📧
  // ====================================================
  const initContactForm = (contactForm) => {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();

      const messageContainer = document.createElement("div");
      messageContainer.className =
        "fixed bottom-5 right-5 bg-green-500 text-white p-4 rounded-lg shadow-xl transition-opacity duration-300 z-50";
      messageContainer.textContent =
        "Pesan terkirim! Terima kasih telah menghubungi.";

      document.body.appendChild(messageContainer);

      // Hapus pesan dan reset form setelah 3 detik
      setTimeout(() => {
        messageContainer.remove();
      }, 3000);

      contactForm.reset();
    });
  };

  runIfElementExists("#contact-form", initContactForm);

  // ====================================================
  // VII. Tambahan: ScrollSpy (Navigasi Aktif Otomatis Berdasarkan Scroll) 📍
  // ====================================================
  const initScrollSpy = () => {
    const sections = document.querySelectorAll("section[id]");
    const navLinks = document.querySelectorAll(".navbar-nav .nav-link");

    const updateActiveLink = (id) => {
      navLinks.forEach((link) => {
        const parentItem = link.closest(".nav-item");
        parentItem.classList.remove("active");
        if (link.getAttribute("href").substring(1) === id) {
          parentItem.classList.add("active");
        }
      });
    };

    const spyOptions = {
      rootMargin: `${-header.offsetHeight}px 0px -50% 0px`,
      threshold: 0.2,
    };

    const spyObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          updateActiveLink(entry.target.id);
        }
      });
    }, spyOptions);

    sections.forEach((section) => {
      spyObserver.observe(section);
    });
  };

  // Jalankan ScrollSpy hanya jika header ada dan ada navlink
  if (header && document.querySelector(".navbar-nav .nav-link")) {
    initScrollSpy();
  }
});

document.addEventListener("DOMContentLoaded", function () {
  const navbarCollapse = document.querySelector(".navbar-collapse");
  const navbarToggler = document.querySelector(".navbar-toggler");

  let lastScrollY = window.scrollY;

  window.addEventListener("scroll", function () {
    const currentScrollY = window.scrollY;

    // Jika scroll ke bawah DAN menu sedang terbuka → tutup
    if (currentScrollY > lastScrollY) {
      if (navbarCollapse.classList.contains("show")) {
        navbarToggler.click();
      }
    }

    lastScrollY = currentScrollY;
  });
});





document.addEventListener("DOMContentLoaded", function () {
  const typingTextElement = document.getElementById("typing-text");

  if (typingTextElement && typingTextElement.hasAttribute("data-text")) {
    const textToType = typingTextElement.getAttribute("data-text");

    const typingSpeed = 130;
    const erasingSpeed = 5;
    const newTextDelay = 1200;

    let charIndex = 0;
    let isDeleting = false;

    function type() {
      if (!isDeleting) {
        typingTextElement.textContent = textToType.substring(0, charIndex + 1);
        charIndex++;

        if (charIndex === textToType.length) {
          isDeleting = true;
          setTimeout(type, newTextDelay);
          return;
        }
      } else {
        typingTextElement.textContent = textToType.substring(0, charIndex - 1);
        charIndex--;

        if (charIndex === 0) {
          isDeleting = false;
          setTimeout(type, newTextDelay);
          return;
        }
      }

      const currentSpeed = isDeleting ? erasingSpeed : typingSpeed;
      setTimeout(type, currentSpeed);
    }

    setTimeout(type, 500);
  }
});
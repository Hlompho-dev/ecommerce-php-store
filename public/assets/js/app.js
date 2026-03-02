// ---------- Preloader ----------
(() => {
  const preloader = document.getElementById("preloader");
  const line = preloader ? preloader.querySelector(".preloader-line") : null;
  if (!preloader || !line) return;

  let p = 0;
  const tick = () => {
    p = Math.min(100, p + (p < 70 ? 2.2 : 1.1));
    line.style.width = p + "%";
    if (p < 100) requestAnimationFrame(tick);
  };
  requestAnimationFrame(tick);

  window.addEventListener("load", () => {
    line.style.width = "100%";
    setTimeout(() => preloader.classList.add("is-hidden"), 350);
  });
})();

// ---------- Reveal on scroll ----------
(() => {
  const items = document.querySelectorAll(".reveal");
  if (!items.length) return;
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("is-in");
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.14, rootMargin: "0px 0px -12% 0px" }
  );
  items.forEach((el) => io.observe(el));
})();

// ---------- Parallax ----------
(() => {
  const nodes = document.querySelectorAll("[data-parallax]");
  if (!nodes.length) return;

  let latestY = 0;
  const onScroll = () => (latestY = window.scrollY || 0);

  const raf = () => {
    nodes.forEach((el) => {
      const strength = parseFloat(el.getAttribute("data-parallax") || "0.15");
      const y = latestY * strength;
      el.style.transform = `translate3d(0, ${-y}px, 0) scale(1.06)`;
    });
    requestAnimationFrame(raf);
  };

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
  requestAnimationFrame(raf);
})();

// ---------- Cursor (optional; only if you added cursor divs earlier) ----------
(() => {
  const c = document.getElementById("cursor");
  const d = document.getElementById("cursorDot");
  if (!c || !d) return;

  let x = window.innerWidth / 2, y = window.innerHeight / 2;
  let cx = x, cy = y;

  window.addEventListener("mousemove", (e) => {
    x = e.clientX;
    y = e.clientY;
    d.style.left = x + "px";
    d.style.top = y + "px";
  });

  const loop = () => {
    cx += (x - cx) * 0.12;
    cy += (y - cy) * 0.12;
    c.style.left = cx + "px";
    c.style.top = cy + "px";
    requestAnimationFrame(loop);
  };
  requestAnimationFrame(loop);

  const hoverables = "a, button, .pcard, .cat-card, .btn, .menu-link";
  document.addEventListener("mouseover", (e) => {
    if (e.target.closest(hoverables)) c.classList.add("is-hover");
  });
  document.addEventListener("mouseout", (e) => {
    if (e.target.closest(hoverables)) c.classList.remove("is-hover");
  });
})();

// ---------- (3) Scroll Progress Bar ----------
(() => {
  const bar = document.getElementById("progressBar");
  if (!bar) return;

  const update = () => {
    const doc = document.documentElement;
    const scrollTop = doc.scrollTop || document.body.scrollTop;
    const height = doc.scrollHeight - doc.clientHeight;
    const pct = height > 0 ? (scrollTop / height) * 100 : 0;
    bar.style.width = pct + "%";
  };

  window.addEventListener("scroll", update, { passive: true });
  window.addEventListener("resize", update);
  update();
})();

// ---------- (2) Fullscreen Menu ----------
(() => {
  const menu = document.getElementById("menu");
  const btn = document.getElementById("menuBtn");
  const close = document.getElementById("menuClose");
  if (!menu || !btn || !close) return;

  const openMenu = () => {
    menu.classList.add("is-open");
    document.documentElement.style.overflow = "hidden";
  };

  const closeMenu = () => {
    menu.classList.remove("is-open");
    document.documentElement.style.overflow = "";
  };

  btn.addEventListener("click", openMenu);
  close.addEventListener("click", closeMenu);

  // Close when clicking background
  menu.addEventListener("click", (e) => {
    if (e.target === menu) closeMenu();
  });

  // Esc
  window.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeMenu();
  });

  // If user clicks a menu link, close + transition
  menu.querySelectorAll("a").forEach((a) => {
    a.addEventListener("click", () => closeMenu());
  });
})();

// ---------- (1) Page Transitions ----------
(() => {
  const layer = document.getElementById("transition");
  if (!layer) return;

  // Animate in on load (quick flash)
  layer.classList.add("is-on");
  setTimeout(() => layer.classList.remove("is-on"), 220);

  const isInternalLink = (a) => {
    if (!a || !a.getAttribute) return false;
    const href = a.getAttribute("href");
    if (!href) return false;

    // don't intercept anchors or new tabs
    if (href.startsWith("#")) return false;
    if (a.target && a.target !== "_self") return false;

    // don't intercept external links
    const url = new URL(href, window.location.href);
    if (url.origin !== window.location.origin) return false;

    // only intercept GET navigations
    return true;
  };

  document.addEventListener("click", (e) => {
    const a = e.target.closest("a");
    if (!isInternalLink(a)) return;

    // allow downloads
    if (a.hasAttribute("download")) return;

    const href = a.getAttribute("href");
    // IMPORTANT: don't block cart add forms (they are POST anyway, not links)

    e.preventDefault();

    // animate out then navigate
    layer.classList.add("is-on");
    setTimeout(() => {
      window.location.href = href;
    }, 420);
  });
})();
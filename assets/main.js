/* Maarsen Media – Animationen & Interaktionen */
(function () {
  "use strict";
  var d = document, reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* Einblenden beim Scrollen */
  var io = "IntersectionObserver" in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: "0px 0px -45px" }) : null;
  d.querySelectorAll("[data-reveal],.mark").forEach(function (el) { io ? io.observe(el) : el.classList.add("in"); });

  /* Header: runter = weg, hoch = da */
  var hdr = d.getElementById("hdr"), last = 0, tick = false;
  window.addEventListener("scroll", function () {
    if (tick || !hdr) return; tick = true;
    requestAnimationFrame(function () {
      var y = Math.max(window.scrollY, 0), dl = y - last;
      if (y < 40) hdr.classList.remove("hide"); else if (dl > 7) hdr.classList.add("hide"); else if (dl < -5) hdr.classList.remove("hide");
      last = y; tick = false;
    });
  }, { passive: true });

  /* Burger-Menü */
  var mb = d.getElementById("menuBtn");
  if (mb) mb.addEventListener("click", function () {
    var o = d.body.classList.toggle("menu-open");
    mb.setAttribute("aria-expanded", o); d.documentElement.style.overflow = o ? "hidden" : "";
  });

  /* FAQ: immer nur eine Antwort offen */
  d.querySelectorAll(".faq").forEach(function (f) {
    f.addEventListener("click", function (ev) {
      var b = ev.target.closest("button"); if (!b) return;
      var q = b.parentNode, open = !q.classList.contains("open");
      f.querySelectorAll(".q").forEach(function (x) { x.classList.remove("open"); x.querySelector("button").setAttribute("aria-expanded", "false"); });
      if (open) { q.classList.add("open"); b.setAttribute("aria-expanded", "true"); }
    });
  });

  /* Taschenlampe */
  d.querySelectorAll(".tick").forEach(function (band) {
    var words = band.querySelectorAll("span"); if (!words.length) return;
    var k = -1;
    function go() {
      band.style.setProperty("--r", "0px");
      setTimeout(function () {
        var n; do { n = Math.floor(Math.random() * words.length); } while (n === k && words.length > 1); k = n;
        var e = words[k].getBoundingClientRect(), bb = band.getBoundingClientRect();
        band.style.setProperty("--x", (e.left - bb.left + e.width / 2) + "px");
        band.style.setProperty("--y", (e.top - bb.top + e.height / 2) + "px");
        band.classList.remove("flick"); void band.offsetWidth; band.classList.add("flick");
        band.style.setProperty("--r", Math.max(95, e.width * 0.72) + "px");
      }, 520);
    }
    go(); setInterval(go, 2600);
  });

  /* Demo-Tabs (Überblenden, kein seitliches Scrollen) */
  d.querySelectorAll("[data-tabs]").forEach(function (w) {
    var bs = w.querySelectorAll(".tabs button"), ps = w.querySelectorAll(".slider > *");
    bs.forEach(function (b, i) {
      b.addEventListener("click", function () {
        bs.forEach(function (x) { x.classList.remove("on"); }); b.classList.add("on");
        ps.forEach(function (p, j) { p.classList.toggle("on", i === j); });
      });
    });
  });

  /* Regionen-Suche (ü → u, é → e) */
  var rs = d.getElementById("rsearch");
  if (rs) {
    var norm = function (t) { return t.normalize("NFD").replace(/[̀-ͯ]/g, "").toLowerCase(); };
    rs.addEventListener("input", function () {
      d.querySelectorAll("#rlist a").forEach(function (a) { a.style.display = norm(a.dataset.n).indexOf(norm(rs.value)) > -1 ? "" : "none"; });
    });
  }

  /* Sichtbarkeits-Check (Anzeige zählt hoch) */
  d.querySelectorAll("[data-gauge-btn]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var g = d.getElementById(btn.getAttribute("data-gauge-btn")); if (!g) return;
      var target = parseInt(g.dataset.value || "0", 10), n = 0, v = g.querySelector("strong");
      var t = setInterval(function () { n += 2; if (n >= target) { n = target; clearInterval(t); } g.style.setProperty("--v", n); v.textContent = n; }, reduce ? 0 : 30);
    });
  });

  /* Videos in Handys: nur abspielen, wenn sichtbar */
  if (io) {
    var vio = new IntersectionObserver(function (es) { es.forEach(function (e) { e.isIntersecting ? e.target.play().catch(function () {}) : e.target.pause(); }); });
    d.querySelectorAll("video[data-autoplay]").forEach(function (v) { if (!reduce) vio.observe(v); });
  }
})();

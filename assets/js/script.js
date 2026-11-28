/* শুধু আচরণ (অ্যানিমেশন, ফিল্টার, লাইটবক্স)। কোনো কনটেন্ট বা তথ্য এখানে নেই —
   সব লেখা, নম্বর ও লিংক HTML-এই আছে। */
(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var toBn = function (n) { return String(n).replace(/\d/g, function (d) { return '০১২৩৪৫৬৭৮৯'[d]; }); };

  /* হেডার, স্ক্রল প্রোগ্রেস, উপরে যান */
  var header = $('.site-header'), toTop = $('.to-top'), sp = $('.scroll-progress i');
  function onScroll() {
    var y = window.scrollY, h = document.documentElement.scrollHeight - window.innerHeight;
    if (header) header.classList.toggle('scrolled', y > 40);
    if (toTop) toTop.classList.toggle('show', y > 500);
    if (sp) sp.style.width = (h > 0 ? (y / h) * 100 : 0) + '%';
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  if (toTop) toTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

  /* মোবাইল মেনু: একই পেজের লিংকে ক্লিক করলে মেনু বন্ধ */
  var menu = $('#mainMenu');
  if (menu) $$('a:not(.dropdown-toggle)', menu).forEach(function (a) {
    a.addEventListener('click', function () {
      var inst = bootstrap.Offcanvas.getInstance(menu);
      if (inst && menu.classList.contains('show')) inst.hide();
    });
  });

  /* স্ক্রলে ধীরে ফুটে ওঠা */
  if ('IntersectionObserver' in window) {
    var rio = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); rio.unobserve(e.target); } });
    }, { threshold: .12 });
    $$('.reveal').forEach(function (el) {
      if (el.dataset.delay) el.style.transitionDelay = el.dataset.delay + 'ms';
      rio.observe(el);
    });

    /* সংখ্যা গোনা */
    var cio = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (!e.isIntersecting) return;
        var el = e.target, to = parseFloat(el.dataset.to) || 0, t0 = performance.now(), dur = 2200;
        (function tick(t) {
          var p = Math.min((t - t0) / dur, 1), k = 1 - Math.pow(1 - p, 3);
          el.textContent = toBn(Math.round(to * k));
          if (p < 1) requestAnimationFrame(tick);
        })(t0);
        cio.unobserve(el);
      });
    }, { threshold: .4 });
    $$('.count').forEach(function (el) { cio.observe(el); });
  } else {
    $$('.reveal').forEach(function (el) { el.classList.add('in'); });
    $$('.count').forEach(function (el) { el.textContent = toBn(el.dataset.to); });
  }

  /* ফিল্টার: বাটনে data-filter, আইটেমে data-tags */
  var fbtns = $$('.filter-btns button'), fitems = $$('[data-tags]');
  function applyFilter(f) {
    fbtns.forEach(function (b) { b.classList.toggle('active', b.dataset.filter === f); });
    fitems.forEach(function (el) {
      el.classList.toggle('d-none', !(f === 'all' || el.dataset.tags.split(' ').indexOf(f) > -1));
    });
  }
  if (fbtns.length) {
    fbtns.forEach(function (b) { b.addEventListener('click', function () { applyFilter(b.dataset.filter); }); });
    var qf = new URLSearchParams(location.search).get('f');
    applyFilter(qf && fbtns.some(function (b) { return b.dataset.filter === qf; }) ? qf : 'all');
  }

  /* লাইটবক্স: ছবিতে data-lightbox, গ্রুপে data-lightbox-group */
  var lb = $('#lightbox');
  if (lb && window.bootstrap) {
    var modal = new bootstrap.Modal(lb), img = $('img', lb), tt = $('.lb-title', lb), mm = $('.lb-meta', lb);
    var list = [], idx = 0;
    var show = function (i) {
      idx = (i + list.length) % list.length;
      var a = list[idx];
      img.src = a.getAttribute('href'); img.alt = a.dataset.title || '';
      tt.textContent = a.dataset.title || '';
      mm.textContent = (a.dataset.meta || '') + '  •  ' + toBn(idx + 1) + ' / ' + toBn(list.length);
    };
    $$('[data-lightbox]').forEach(function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        var grp = a.closest('[data-lightbox-group]') || document;
        list = $$('[data-lightbox]', grp).filter(function (x) { return !x.closest('.d-none'); });
        show(list.indexOf(a)); modal.show();
      });
    });
    $('.lb-nav.p', lb).addEventListener('click', function () { show(idx - 1); });
    $('.lb-nav.n', lb).addEventListener('click', function () { show(idx + 1); });
    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('show')) return;
      if (e.key === 'ArrowLeft') show(idx - 1);
      if (e.key === 'ArrowRight') show(idx + 1);
    });
  }

  /* পাসওয়ার্ড দেখান/লুকান */
  $$('[data-toggle-password]').forEach(function (b) {
    b.addEventListener('click', function () {
      var inp = document.getElementById(b.dataset.togglePassword), ic = $('i', b);
      var open = inp.type === 'password';
      inp.type = open ? 'text' : 'password';
      ic.className = open ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  });

  /* ফর্ম → WhatsApp / ইমেইল (শুধু form-এ data-wa থাকলে চালু হয়)।
     ব্যাকএন্ডে পাঠাতে চাইলে form থেকে data-wa সরিয়ে action ও method বসান। */
  $$('form[data-wa]').forEach(function (f) {
    var build = function () {
      var lines = [f.dataset.title || 'নতুন বার্তা'];
      $$('[name]', f).forEach(function (el) {
        if (el.value) lines.push((el.dataset.label || el.name) + ': ' + el.value);
      });
      return lines.join('\n');
    };
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      window.open('https://wa.me/' + f.dataset.wa + '?text=' + encodeURIComponent(build()), '_blank');
    });
    var m = $('[data-mail]', f);
    if (m) m.addEventListener('click', function () {
      if (!f.reportValidity()) return;
      location.href = 'mailto:' + m.dataset.mail + '?subject=' + encodeURIComponent(f.dataset.title || '') + '&body=' + encodeURIComponent(build());
    });
  });
})();

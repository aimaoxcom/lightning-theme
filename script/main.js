/* Lightning · 前台交互
   v1.1.0 · 作者 無訫 */
(function () {
  'use strict';

  /* ---------- 头图轮播 ---------- */
  function initSlider() {
    let box = document.querySelector('[data-slider]');
    if (!box) return;
    let slides = box.querySelectorAll('.np-slide');
    if (!slides.length) return;

    let idx = 0;
    let dots = null;
    let interval = Math.max(2, parseInt(box.getAttribute('data-interval') || '5', 10)) * 1000;

    if (slides.length > 1) {
      let nav = document.createElement('div');
      nav.className = 'np-slider-nav';
      nav.innerHTML =
        '<button type="button" class="np-slider-arrow prev" aria-label="上一张">‹</button>' +
        '<button type="button" class="np-slider-arrow next" aria-label="下一张">›</button>';
      box.appendChild(nav);

      let dotWrap = document.createElement('div');
      dotWrap.className = 'np-slider-dots';
      for (let i = 0; i < slides.length; i++) {
        let d = document.createElement('button');
        d.type = 'button';
        d.className = 'np-slider-dot' + (i === 0 ? ' is-active' : '');
        d.setAttribute('aria-label', '第 ' + (i + 1) + ' 张');
        d.dataset.to = i;
        dotWrap.appendChild(d);
      }
      box.appendChild(dotWrap);
      dots = dotWrap.querySelectorAll('.np-slider-dot');

      dotWrap.addEventListener('click', function (e) {
        let t = e.target.closest('.np-slider-dot');
        if (!t) return;
        go(parseInt(t.dataset.to, 10));
        restart();
      });

      nav.addEventListener('click', function (e) {
        let t = e.target.closest('.np-slider-arrow');
        if (!t) return;
        go(idx + (t.classList.contains('prev') ? -1 : 1));
        restart();
      });
    }

    function go(n) {
      n = (n + slides.length) % slides.length;
      slides[idx].classList.remove('is-active');
      if (dots) {
        dots[idx].classList.remove('is-active');
        dots[n].classList.add('is-active');
      }
      idx = n;
      slides[idx].classList.add('is-active');
    }

    let timer = null;
    function start() {
      if (slides.length < 2) return;
      stop();
      timer = setInterval(function () { go(idx + 1); }, interval);
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function restart() { start(); }

    box.addEventListener('mouseenter', stop);
    box.addEventListener('mouseleave', start);
    start();

    /* 手机滑动 */
    let sx = null;
    box.addEventListener('touchstart', function (e) {
      sx = e.touches[0].clientX;
      stop();
    }, { passive: true });
    box.addEventListener('touchend', function (e) {
      if (sx === null) return;
      let dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 40 && slides.length > 1) go(idx + (dx < 0 ? 1 : -1));
      sx = null;
      start();
    }, { passive: true });
  }

  /* ---------- 正文图片点击看大图 ---------- */
  function initImgZoom() {
    let art = document.querySelector('.np-img-zoom');
    if (!art) return;
    let imgs = art.querySelectorAll('.np-article-cover img, .np-article-body img, .np-inf-body img');
    let list = [];
    for (let i = 0; i < imgs.length; i++) {
      let im = imgs[i];
      if (im.hasAttribute('data-np-nozoom')) continue;
      if (im.naturalWidth && im.naturalWidth < 120) continue;
      list.push(im);
    }
    if (!list.length) return;

    let box = null, big = null, cnt = null, idx = 0, locked = false;

    function orig(el) {
      return el.getAttribute('data-orig') || el.getAttribute('data-original') ||
             el.getAttribute('data-src') || el.currentSrc || el.src;
    }

    function build() {
      box = document.createElement('div');
      box.className = 'np-lb';
      box.innerHTML =
        '<img class="np-lb-img" alt="">' +
        '<button type="button" class="np-lb-btn np-lb-close" aria-label="关闭">×</button>' +
        '<button type="button" class="np-lb-btn np-lb-prev" aria-label="上一张">‹</button>' +
        '<button type="button" class="np-lb-btn np-lb-next" aria-label="下一张">›</button>' +
        '<div class="np-lb-count"></div>';
      document.body.appendChild(box);
      big = box.querySelector('.np-lb-img');
      cnt = box.querySelector('.np-lb-count');
      big.addEventListener('load', fit);

      box.addEventListener('click', function (e) {
        if (e.target === big) return;
        if (e.target.closest('.np-lb-close')) { close(); return; }
        if (e.target.closest('.np-lb-prev')) { show(idx - 1); return; }
        if (e.target.closest('.np-lb-next')) { show(idx + 1); return; }
        close();
      });

      big.addEventListener('click', function () { close(); });

      box.addEventListener('touchstart', function (e) {
        if (e.touches.length !== 1) return;
        touchX = e.touches[0].clientX;
      }, { passive: true });
      box.addEventListener('touchend', function (e) {
        if (touchX === null) return;
        let dx = e.changedTouches[0].clientX - touchX;
        if (Math.abs(dx) > 46) show(idx + (dx < 0 ? 1 : -1));
        touchX = null;
      }, { passive: true });
    }

    let touchX = null;

    function show(n) {
      if (!list.length) return;
      idx = (n + list.length) % list.length;
      big.setAttribute('src', orig(list[idx]));
      big.setAttribute('alt', list[idx].getAttribute('alt') || '');
      cnt.textContent = list.length > 1 ? (idx + 1) + ' / ' + list.length : '';
      box.querySelector('.np-lb-prev').style.display = box.querySelector('.np-lb-next').style.display = list.length > 1 ? '' : 'none';
    }

    /* 原图偏小时最多放大两倍，避免整屏看不清；大图按屏幕等比适配 */
    function fit() {
      let nw = big.naturalWidth, nh = big.naturalHeight;
      if (!nw || !nh) return;
      let vw = window.innerWidth * 0.92, vh = window.innerHeight * 0.84;
      let s = Math.min(vw / nw, vh / nh);
      s = Math.min(s, 2);
      big.style.width = Math.round(nw * s) + 'px';
      big.style.height = Math.round(nh * s) + 'px';
    }

    function open(n) {
      if (!box) build();
      show(n);
      box.classList.add('is-open');
      document.body.style.overflow = 'hidden';
      locked = true;
      /* 预加载相邻图 */
      [1, -1].forEach(function (d) {
        let nx = list[(idx + d + list.length) % list.length];
        if (nx && nx !== list[idx]) { let pre = new Image(); pre.src = orig(nx); }
      });
      box.querySelector('.np-lb-close').focus();
    }

    function close() {
      if (!box) return;
      box.classList.remove('is-open');
      document.body.style.overflow = '';
      locked = false;
    }

    for (let k = 0; k < list.length; k++) {
      (function (el, i) {
        el.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          open(i);
        });
      })(list[k], k);
    }

    document.addEventListener('keydown', function (e) {
      if (!locked) return;
      if (e.key === 'Escape') { close(); return; }
      if (e.key === 'ArrowLeft') { show(idx - 1); return; }
      if (e.key === 'ArrowRight') { show(idx + 1); }
    });
  }

  /* ---------- 悬浮按钮：上 / 下两个箭头常驻（2.0.8） ---------- */
  function initBackTop() {
    let btn = document.querySelector('[data-backtop]');
    let down = document.querySelector('[data-backtop-down]');
    if (!btn && !down) return;
    let t = null;
    function maxY() {
      let h = document.documentElement.scrollHeight || document.body.scrollHeight;
      return Math.max(0, h - window.innerHeight);
    }
    function check() {
      let y = window.scrollY || window.pageYOffset || 0;
      let m = maxY();
      if (btn) btn.classList.toggle('is-dim', y < 80);
      if (down) down.classList.toggle('is-dim', y + 80 >= m);
    }
    window.addEventListener('scroll', function () {
      if (t) return;
      t = setTimeout(function () { t = null; check(); }, 120);
    }, { passive: true });
    window.addEventListener('resize', check);
    check();
    if (btn) {
      btn.addEventListener('click', function () {
        if (btn.classList.contains('is-dim')) return;
        btn.classList.add('is-launch');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(function () { btn.classList.remove('is-launch'); }, 700);
      });
    }
    if (down) {
      down.addEventListener('click', function () {
        if (down.classList.contains('is-dim')) return;
        window.scrollTo({ top: maxY(), behavior: 'smooth' });
      });
    }
  }

  /* ---------- 评论「我不是机器人」（2.0.7） ---------- */
  function initRobot() {
    let btn = document.querySelector('[data-np-robot]');
    if (!btn) return;
    btn.addEventListener('click', function () {
      if (btn.classList.contains('is-ok') || btn.classList.contains('is-check')) return;
      btn.classList.add('is-check');
      setTimeout(function () {
        btn.classList.remove('is-check');
        btn.classList.add('is-ok');
      }, 650);
    });
  }

  /* ---------- 白天 / 黑夜切换 ---------- */
  function initDarkToggle() {
    let btn = document.querySelector('[data-dark-toggle]');
    if (!btn) return;
    btn.addEventListener('click', function () {
      let dark = !document.documentElement.classList.contains('np-dark');
      document.documentElement.classList.toggle('np-dark', dark);
      try { localStorage.setItem('np-theme', dark ? 'dark' : 'light'); } catch (e) { /* 隐私模式下忽略 */ }
    });
  }

  /* ---------- 搜索页自动聚焦 ---------- */
  function initSearchFocus() {
    if (!/search\.php/.test(location.pathname)) return;
    let input = document.querySelector('.np-search input');
    if (!input || location.search.indexOf('q=') !== -1) return;
    input.focus();
  }

  /* ---------- 手机端二级导航展开 ---------- */
  function initNavSub() {
    let items = document.querySelectorAll('.np-nav-list > li');
    let openLi = null;
    function closeOne(li) {
      if (!li) return;
      li.classList.remove('is-open');
      let b = li.querySelector('.np-nav-toggle');
      if (b) b.setAttribute('aria-expanded', 'false');
    }
    function closeAll() {
      if (openLi) closeOne(openLi);
      openLi = null;
    }
    function place(li, ul) {
      let r = li.getBoundingClientRect();
      ul.style.top = Math.round(r.bottom + 2) + 'px';
      let w = ul.offsetWidth || 150;
      let left = Math.round(r.left);
      if (left + w > window.innerWidth - 8) left = window.innerWidth - 8 - w;
      if (left < 8) left = 8;
      ul.style.left = left + 'px';
    }
    Array.prototype.forEach.call(items, function (li) {
      let ul = li.querySelector(':scope > ul');
      if (!ul) return;
      li.classList.add('np-nav-sub');
      let btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'np-nav-toggle';
      btn.setAttribute('aria-expanded', 'false');
      btn.setAttribute('aria-label', '展开子栏目');
      li.insertBefore(btn, ul);
      /* 当前所在子栏目高亮 */
      let here = location.pathname.replace(/\/+$/, '');
      Array.prototype.forEach.call(ul.querySelectorAll('a'), function (a) {
        let p;
        try { p = new URL(a.getAttribute('href'), location.href).pathname.replace(/\/+$/, ''); } catch (err) { p = ''; }
        if (p && p === here) a.classList.add('is-current');
      });
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        if (li.classList.contains('is-open')) { closeOne(li); openLi = null; return; }
        closeAll();
        li.classList.add('is-open');
        btn.setAttribute('aria-expanded', 'true');
        place(li, ul);
        openLi = li;
      });
    });
    document.addEventListener('click', function (e) {
      if (!openLi) return;
      if (!openLi.contains(e.target)) closeAll();
    });
    window.addEventListener('resize', closeAll);
    window.addEventListener('orientationchange', closeAll);
    window.addEventListener('scroll', closeAll, { passive: true });
    let nav = document.querySelector('.np-nav-list');
    if (nav) nav.addEventListener('scroll', closeAll, { passive: true });
  }

  function boot() {
    initSlider();
    initBackTop();
    initRobot();
    initDarkToggle();
    initSearchFocus();
    initImgZoom();
    initNavSub();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();

/* ---------- 2.1.0 列表页视图切换 + 文章页目录 ---------- */
(function () {
  'use strict';
  let KEY = 'npViewMode';

  function applyView(mode) {
    let body = document.body;
    if (!body) return;
    if (mode === 'list') body.classList.add('np-vlist');
    else body.classList.remove('np-vlist');
    let btns = document.querySelectorAll('.np-view-btn');
    for (let i = 0; i < btns.length; i++) {
      btns[i].classList.toggle('is-on', btns[i].getAttribute('data-view') === mode);
    }
  }

  function initView() {
    let btns = document.querySelectorAll('.np-view-btn');
    if (!btns.length) return;
    let saved = '';
    try { saved = localStorage.getItem(KEY) || ''; } catch (e) { /* 隐私模式下忽略 */ }
    applyView(saved === 'list' ? 'list' : 'grid');
    for (let i = 0; i < btns.length; i++) {
      btns[i].addEventListener('click', function () {
        let m = this.getAttribute('data-view') === 'list' ? 'list' : 'grid';
        applyView(m);
        try { localStorage.setItem(KEY, m); } catch (e) { /* 隐私模式下忽略 */ }
      });
    }
  }

  function initToc() {
    let toc = document.getElementById('npToc');
    let body = document.querySelector('.np-article-body');
    if (!toc || !body) return;
    let hs = body.querySelectorAll('h2, h3');
    if (!hs.length) return;
    toc.innerHTML = '';
    let links = [];
    for (let i = 0; i < hs.length; i++) {
      let h = hs[i];
      if (!h.id) h.id = 'sec-' + (i + 1);
      let li = document.createElement('li');
      li.className = h.tagName === 'H3' ? 'np-toc-h3' : 'np-toc-h2';
      let a = document.createElement('a');
      a.href = '#' + h.id;
      a.textContent = h.textContent.replace(/\s+/g, ' ').trim();
      li.appendChild(a);
      toc.appendChild(li);
      links.push({ a: a, h: h });
    }
    if (!('IntersectionObserver' in window)) return;
    let io = new IntersectionObserver(function (entries) {
      for (let k = 0; k < entries.length; k++) {
        let e = entries[k];
        if (!e.isIntersecting) continue;
        for (let j = 0; j < links.length; j++) {
          links[j].a.classList.toggle('is-on', links[j].h === e.target);
        }
      }
    }, { rootMargin: '-80px 0px -70% 0px', threshold: 0 });
    for (let m = 0; m < links.length; m++) io.observe(links[m].h);
  }

  function run() { initView(); initToc(); }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', run);
  } else {
    run();
  }
})();

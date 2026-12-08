/* Lightning · 前台交互
   v2.2.1 · 作者 無訫 */
(function() {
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

      dotWrap.addEventListener('click', function(e) {
        let t = e.target.closest('.np-slider-dot');
        if (!t) return;
        go(parseInt(t.dataset.to, 10));
        restart();
      });

      nav.addEventListener('click', function(e) {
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
      timer = setInterval(function() { go(idx + 1); }, interval);
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function restart() { start(); }

    box.addEventListener('mouseenter', stop);
    box.addEventListener('mouseleave', start);
    start();

    /* 手机滑动 */
    let sx = null;
    box.addEventListener('touchstart', function(e) {
      sx = e.touches[0].clientX;
      stop();
    }, { passive: true });
    box.addEventListener('touchend', function(e) {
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

      box.addEventListener('click', function(e) {
        if (e.target === big) return;
        if (e.target.closest('.np-lb-close')) { close(); return; }
        if (e.target.closest('.np-lb-prev')) { show(idx - 1); return; }
        if (e.target.closest('.np-lb-next')) { show(idx + 1); return; }
        close();
      });

      big.addEventListener('click', function() { close(); });

      box.addEventListener('touchstart', function(e) {
        if (e.touches.length !== 1) return;
        touchX = e.touches[0].clientX;
      }, { passive: true });
      box.addEventListener('touchend', function(e) {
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
      [1, -1].forEach(function(d) {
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
      (function(el, i) {
        el.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          open(i);
        });
      })(list[k], k);
    }

    document.addEventListener('keydown', function(e) {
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
    window.addEventListener('scroll', function() {
      if (t) return;
      t = setTimeout(function() { t = null; check(); }, 120);
    }, { passive: true });
    window.addEventListener('resize', check);
    check();
    if (btn) {
      btn.addEventListener('click', function() {
        if (btn.classList.contains('is-dim')) return;
        btn.classList.add('is-launch');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        setTimeout(function() { btn.classList.remove('is-launch'); }, 700);
      });
    }
    if (down) {
      down.addEventListener('click', function() {
        if (down.classList.contains('is-dim')) return;
        window.scrollTo({ top: maxY(), behavior: 'smooth' });
      });
    }
  }

  /* ---------- 评论「我不是机器人」（2.0.7） ---------- */
  function initRobot() {
    let btn = document.querySelector('[data-np-robot]');
    if (!btn) return;
    btn.addEventListener('click', function() {
      if (btn.classList.contains('is-ok') || btn.classList.contains('is-check')) return;
      btn.classList.add('is-check');
      setTimeout(function() {
        btn.classList.remove('is-check');
        btn.classList.add('is-ok');
      }, 650);
    });
  }

  /* ---------- 白天 / 黑夜切换 ---------- */
  function initDarkToggle() {
    let btn = document.querySelector('[data-dark-toggle]');
    if (!btn) return;
    btn.addEventListener('click', function() {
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
    Array.prototype.forEach.call(items, function(li) {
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
      Array.prototype.forEach.call(ul.querySelectorAll('a'), function(a) {
        let p;
        try { p = new URL(a.getAttribute('href'), location.href).pathname.replace(/\/+$/, ''); } catch (err) { p = ''; }
        if (p && p === here) a.classList.add('is-current');
      });
      btn.addEventListener('click', function(e) {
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
    document.addEventListener('click', function(e) {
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
(function() {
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
      btns[i].addEventListener('click', function() {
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
    let io = new IntersectionObserver(function(entries) {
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

/* ---------- 导航当前项高亮（模块导航不输出 current 类，前端按路径补齐） ---------- */
(function() {
  'use strict';

  /* 取路径，兼容带不带 index.php、带不带子目录 */
  function toPath(url) {
    let p;
    try {
      p = new URL(url, location.href).pathname;
    } catch (e) {
      return '';
    }
    p = p.replace(/\/index\.php$/i, '/');
    if (p.length > 1) p = p.replace(/\/+$/, '');
    return p;
  }

  function initNavCurrent() {
    let nav = document.querySelector('.np-nav-list');
    if (!nav) return;

    /* 优先用面包屑里的分类链接定位，文章页/分类页都能命中所属栏目；
       面包屑里有分类时不再拿「首页」当线索，避免文章页首页也跟着高亮 */
    let catClues = [];
    let crumbs = document.querySelectorAll('.np-crumb a[href]');
    for (let i = 0; i < crumbs.length; i++) {
      let cp = toPath(crumbs[i].href);
      if (cp && cp !== '/') catClues.push(cp);
    }
    let clues = catClues.length ? catClues : [toPath(location.href)];

    let lis = nav.querySelectorAll('li');
    for (let j = 0; j < lis.length; j++) {
      let li = lis[j];
      let a = li.firstElementChild;
      if (!a || a.tagName !== 'A') continue;
      let hit = false;
      for (let k = 0; k < clues.length; k++) {
        if (clues[k] && clues[k] === toPath(a.href)) { hit = true; break; }
      }
      if (!hit) continue;
      li.classList.add('current');
      /* 命中的是二级项时，顺带给父项加高亮 */
      let parent = li.parentElement && li.parentElement.parentElement;
      if (parent && parent.tagName === 'LI') parent.classList.add('current');
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNavCurrent);
  } else {
    initNavCurrent();
  }
})();

/* ---------- 文章页：代码复制 / 长文折叠 / 文末分享 ---------- */
(function() {
  /* 脚本在 head 中同步执行，此时正文尚未解析，容器要等到调用时再取 */
  function getBody() {
    return document.querySelector('.np-article-body');
  }

  /* 统一复制入口：安全上下文用 Clipboard API，http 环境降级到 textarea */
  function copyText(text, done) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(done, function() {
        fallbackCopy(text, done);
      });
      return;
    }
    fallbackCopy(text, done);
  }

  function fallbackCopy(text, done) {
    let ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', 'readonly');
    ta.style.position = 'fixed';
    ta.style.top = '0';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    let ok;
    try {
      ok = document.execCommand('copy');
    } catch (e) {
      ok = false;
    }
    document.body.removeChild(ta);
    if (ok && done) done();
  }

  /* 1. 代码块复制按钮：套一层定位容器，按钮不进 pre，避免被一起复制 */
  function initCodeCopy() {
    let body = getBody();
    if (!body) return;
    let blocks = body.querySelectorAll('pre');
    for (let i = 0; i < blocks.length; i++) {
      (function(pre) {
        if (pre.parentNode && pre.parentNode.classList && pre.parentNode.classList.contains('np-code-wrap')) return;
        let wrap = document.createElement('div');
        wrap.className = 'np-code-wrap';
        pre.parentNode.insertBefore(wrap, pre);
        wrap.appendChild(pre);

        let btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'np-code-copy';
        btn.textContent = '复制';
        btn.addEventListener('click', function() {
          let node = pre.querySelector('code') || pre;
          let text = node.textContent.replace(/\s+$/, '');
          copyText(text, function() {
            btn.textContent = '已复制';
            btn.classList.add('is-done');
            setTimeout(function() {
              btn.textContent = '复制';
              btn.classList.remove('is-done');
            }, 1600);
          });
        });
        wrap.appendChild(btn);
      })(blocks[i]);
    }
  }

  /* 2. 长文折叠：先渲染全文，再由脚本折起，无 JS 时内容完整可见 */
  function initReadmore() {
    let body = getBody();
    if (!body) return;
    let screens = parseInt(body.getAttribute('data-readmore'), 10);
    if (!screens || screens <= 0) return;
    if (location.hash && location.hash.length > 1) return; /* 带锚点进来直接给全文 */

    let limit = Math.round(window.innerHeight * screens);
    if (body.scrollHeight <= limit + 40) return;

    let wrap = null;
    function collapse() {
      body.style.maxHeight = limit + 'px';
      body.classList.add('np-collapsed');
      if (wrap) return;
      wrap = document.createElement('div');
      wrap.className = 'np-readmore-wrap';
      let btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'np-readmore-btn';
      btn.textContent = '展开全文';
      wrap.appendChild(btn);
      body.parentNode.insertBefore(wrap, body.nextSibling);
      btn.addEventListener('click', function() {
        body.classList.remove('np-collapsed');
        body.style.maxHeight = '';
        if (wrap && wrap.parentNode) wrap.parentNode.removeChild(wrap);
        wrap = null;
      });
    }
    collapse();

    let timer = null;
    window.addEventListener('resize', function() {
      if (timer) clearTimeout(timer);
      timer = setTimeout(function() {
        if (!body.classList.contains('np-collapsed')) return;
        limit = Math.round(window.innerHeight * screens);
        body.style.maxHeight = limit + 'px';
      }, 160);
    });
  }

  /* ---------- 微信分享：本地生成二维码（byte 模式 / 纠错 L / 版本 1-10） ---------- */
  const buildQR = (function() {
    let EXP = new Array(512), LOG = new Array(256);
    (function() {
      let x = 1;
      for (let i = 0; i < 255; i++) { EXP[i] = x; LOG[x] = i; x <<= 1; if (x & 0x100) x ^= 0x11d; }
      for (let j = 255; j < 512; j++) EXP[j] = EXP[j - 255];
    })();
    function mul(a, b) { return (a === 0 || b === 0) ? 0 : EXP[LOG[a] + LOG[b]]; }

    /* [ecPerBlock, g1Blocks, g1Data, g2Blocks, g2Data] */
    let RS = [null,
      [7, 1, 19, 0, 0], [10, 1, 34, 0, 0], [15, 1, 55, 0, 0], [20, 1, 80, 0, 0], [26, 1, 108, 0, 0],
      [18, 2, 68, 0, 0], [20, 2, 78, 0, 0], [24, 2, 97, 0, 0], [30, 2, 116, 0, 0], [18, 2, 68, 2, 69],
    ];
    let ALIGN = [null, [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34], [6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50]];

    function genPoly(n) {
      let g = [1];
      for (let i = 0; i < n; i++) {
        let ng = new Array(g.length + 1);
        for (let k = 0; k < ng.length; k++) ng[k] = 0;
        for (let j = 0; j < g.length; j++) { ng[j] ^= g[j]; ng[j + 1] ^= mul(g[j], EXP[i]); }
        g = ng;
      }
      return g;
    }
    function rsEncode(data, ecLen) {
      let g = genPoly(ecLen);
      let res = data.concat(new Array(ecLen).fill(0));
      for (let i = 0; i < data.length; i++) {
        let c = res[i];
        if (c !== 0) for (let j = 0; j < g.length; j++) res[i + j] ^= mul(g[j], c);
      }
      return res.slice(data.length);
    }

    function utf8(str) {
      let out = [];
      for (let i = 0; i < str.length; i++) {
        let c = str.charCodeAt(i);
        if (c < 0x80) out.push(c);
        else if (c < 0x800) out.push(0xc0 | (c >> 6), 0x80 | (c & 63));
        else if (c >= 0xd800 && c < 0xdc00) {
          let c2 = str.charCodeAt(++i);
          c = 0x10000 + ((c & 0x3ff) << 10) + (c2 & 0x3ff);
          out.push(0xf0 | (c >> 18), 0x80 | ((c >> 12) & 63), 0x80 | ((c >> 6) & 63), 0x80 | (c & 63));
        } else out.push(0xe0 | (c >> 12), 0x80 | ((c >> 6) & 63), 0x80 | (c & 63));
      }
      return out;
    }

    function getBit(x, i) { return ((x >>> i) & 1) !== 0; }

    function build(text) {
      let bytes = utf8(text);
      let ver = 1, spec = null;
      for (; ver <= 10; ver++) {
        spec = RS[ver];
        let cap = spec[1] * spec[2] + spec[3] * spec[4];
        let cci = ver <= 9 ? 8 : 16;
        let need = Math.ceil((4 + cci + bytes.length * 8) / 8);
        if (need <= cap) break;
      }
      if (ver > 10) throw new Error('too long');

      let totalData = spec[1] * spec[2] + spec[3] * spec[4];
      let cciBits = ver <= 9 ? 8 : 16;
      let bits = [];
      function push(val, len) { for (let i = len - 1; i >= 0; i--) bits.push((val >>> i) & 1); }
      push(4, 4);
      push(bytes.length, cciBits);
      for (let i = 0; i < bytes.length; i++) push(bytes[i], 8);
      let capBits = totalData * 8;
      for (let t = 0; t < 4 && bits.length < capBits; t++) bits.push(0);
      while (bits.length % 8 !== 0) bits.push(0);
      let dataCw = [];
      for (let b = 0; b < bits.length; b += 8) {
        let v = 0;
        for (let k = 0; k < 8; k++) v = (v << 1) | bits[b + k];
        dataCw.push(v);
      }
      let padSeq = [0xec, 0x11], pi = 0;
      while (dataCw.length < totalData) { dataCw.push(padSeq[pi]); pi ^= 1; }

      /* 分块 + EC + 交织 */
      let blocks = [], off = 0, ecLen = spec[0];
      let g1 = spec[1], g2 = spec[3];
      for (let bi = 0; bi < g1 + g2; bi++) {
        let dlen = bi < g1 ? spec[2] : spec[4];
        let d = dataCw.slice(off, off + dlen); off += dlen;
        blocks.push({ d: d, e: rsEncode(d, ecLen) });
      }
      let finalCw = [];
      let maxD = Math.max(spec[2], spec[4]);
      for (let ci = 0; ci < maxD; ci++) for (let bj = 0; bj < blocks.length; bj++) if (ci < blocks[bj].d.length) finalCw.push(blocks[bj].d[ci]);
      for (let ei = 0; ei < ecLen; ei++) for (let bk = 0; bk < blocks.length; bk++) finalCw.push(blocks[bk].e[ei]);

      let size = ver * 4 + 17;
      let mod = [], fn = [];
      for (let r = 0; r < size; r++) {
        mod.push(new Array(size).fill(false));
        fn.push(new Array(size).fill(false));
      }
      function setFn(x, y, dark) { mod[y][x] = dark; fn[y][x] = true; }

      /* finder + separator */
      function finder(cx, cy) {
        for (let dy = -4; dy <= 4; dy++) for (let dx = -4; dx <= 4; dx++) {
          let x = cx + dx, y = cy + dy;
          if (x < 0 || x >= size || y < 0 || y >= size) continue;
          let dist = Math.max(Math.abs(dx), Math.abs(dy));
          setFn(x, y, dist !== 2 && dist !== 4);
        }
      }
      finder(3, 3); finder(size - 4, 3); finder(3, size - 4);

      /* timing */
      for (let ti = 8; ti < size - 8; ti++) {
        if (!fn[6][ti]) setFn(ti, 6, ti % 2 === 0);
        if (!fn[ti][6]) setFn(6, ti, ti % 2 === 0);
      }

      /* alignment */
      let pos = ALIGN[ver];
      for (let a = 0; a < pos.length; a++) for (let c = 0; c < pos.length; c++) {
        let ax = pos[a], ay = pos[c];
        /* 只跳过与三个定位图案重叠的三处 */
        if ((ax === 6 && ay === 6) || (ax === 6 && ay === size - 7) || (ax === size - 7 && ay === 6)) continue;
        for (let sy = -2; sy <= 2; sy++) for (let sx = -2; sx <= 2; sx++) {
          let d2 = Math.max(Math.abs(sx), Math.abs(sy));
          setFn(ax + sx, ay + sy, d2 !== 1);
        }
      }

      /* reserve format areas */
      for (let f = 0; f <= 8; f++) { if (!fn[f][8]) setFn(8, f, false); if (!fn[8][f]) setFn(f, 8, false); }
      for (let f2 = 0; f2 < 8; f2++) { setFn(8, size - 1 - f2, false); setFn(size - 1 - f2, 8, false); }
      setFn(8, size - 8, true);

      /* version info (>=7) */
      if (ver >= 7) {
        let remv = ver;
        for (let q = 0; q < 12; q++) remv = (remv << 1) ^ ((remv >>> 11) * 0x1f25);
        let vbits = (ver << 12) | remv;
        for (let vi = 0; vi < 18; vi++) {
          let bit = getBit(vbits, vi);
          let aa = size - 11 + (vi % 3), bb = Math.floor(vi / 3);
          setFn(aa, bb, bit); setFn(bb, aa, bit);
        }
      }

      /* data placement */
      let bitIdx = 0, totalBits = finalCw.length * 8;
      for (let right = size - 1; right >= 1; right -= 2) {
        if (right === 6) right = 5;
        for (let vert = 0; vert < size; vert++) {
          for (let jj = 0; jj < 2; jj++) {
            let xx = right - jj;
            let upward = ((right + 1) & 2) === 0;
            let yy = upward ? size - 1 - vert : vert;
            if (!fn[yy][xx] && bitIdx < totalBits) {
              mod[yy][xx] = getBit(finalCw[bitIdx >>> 3], 7 - (bitIdx & 7));
              bitIdx++;
            }
          }
        }
      }

      function maskFn(m, x, y) {
        switch (m) {
          case 0: return (x + y) % 2 === 0;
          case 1: return y % 2 === 0;
          case 2: return x % 3 === 0;
          case 3: return (x + y) % 3 === 0;
          case 4: return (Math.floor(y / 2) + Math.floor(x / 3)) % 2 === 0;
          case 5: return ((x * y) % 2) + ((x * y) % 3) === 0;
          case 6: return (((x * y) % 2) + ((x * y) % 3)) % 2 === 0;
          default: return (((x + y) % 2) + ((x * y) % 3)) % 2 === 0;
        }
      }
      function applyMask(m) {
        let out = [];
        for (let y = 0; y < size; y++) {
          out.push(mod[y].slice());
          for (let x = 0; x < size; x++) if (!fn[y][x] && maskFn(m, x, y)) out[y][x] = !out[y][x];
        }
        return out;
      }
      function drawFormat(mtx, m) {
        let data = (1 << 3) | m; /* EC level L = 01 → 2 bit 01 */
        let rem = data;
        for (let i = 0; i < 10; i++) rem = (rem << 1) ^ ((rem >>> 9) * 0x537);
        let fbits = ((data << 10) | rem) ^ 0x5412;
        for (let p = 0; p <= 5; p++) mtx[p][8] = getBit(fbits, p);
        mtx[7][8] = getBit(fbits, 6);
        mtx[8][8] = getBit(fbits, 7);
        mtx[8][7] = getBit(fbits, 8);
        for (let p2 = 9; p2 < 15; p2++) mtx[8][14 - p2] = getBit(fbits, p2);
        for (let p3 = 0; p3 < 8; p3++) mtx[8][size - 1 - p3] = getBit(fbits, p3);
        for (let p4 = 8; p4 < 15; p4++) mtx[size - 15 + p4][8] = getBit(fbits, p4);
        mtx[size - 8][8] = true;
      }
      function penalty(mtx) {
        let score = 0, x, y, run, dark = 0;
        for (y = 0; y < size; y++) {
          run = 1;
          for (x = 1; x < size; x++) {
            if (mtx[y][x] === mtx[y][x - 1]) { run++; if (run === 5) score += 3; else if (run > 5) score++; }
            else run = 1;
          }
        }
        for (x = 0; x < size; x++) {
          run = 1;
          for (y = 1; y < size; y++) {
            if (mtx[y][x] === mtx[y - 1][x]) { run++; if (run === 5) score += 3; else if (run > 5) score++; }
            else run = 1;
          }
        }
        for (y = 0; y < size - 1; y++) for (x = 0; x < size - 1; x++) {
          let c = mtx[y][x];
          if (c === mtx[y][x + 1] && c === mtx[y + 1][x] && c === mtx[y + 1][x + 1]) score += 3;
        }
        let pat = [true, false, true, true, true, false, true];
        function hit(get) {
          let s = 0;
          for (let i = 0; i + 6 < size; i++) {
            let ok = true;
            for (let k = 0; k < 7; k++) if (get(i + k) !== pat[k]) { ok = false; break; }
            if (ok) {
              let before = true, after = true;
              for (let b1 = i - 1; b1 >= i - 4 && b1 >= 0; b1--) if (get(b1)) { before = false; break; }
              for (let b2 = i + 7; b2 <= i + 10 && b2 < size; b2++) if (get(b2)) { after = false; break; }
              if (before || after) s += 40;
            }
          }
          return s;
        }
        for (y = 0; y < size; y++) score += hit(function(i) { return mtx[y][i]; });
        for (x = 0; x < size; x++) score += hit(function(i) { return mtx[i][x]; });
        for (y = 0; y < size; y++) for (x = 0; x < size; x++) if (mtx[y][x]) dark++;
        let ratio = dark * 100 / (size * size);
        score += Math.floor(Math.abs(ratio - 50) / 5) * 10;
        return score;
      }

      let best = null, bestScore = Infinity;
      for (let mm = 0; mm < 8; mm++) {
        let cand = applyMask(mm);
        drawFormat(cand, mm);
        let sc = penalty(cand);
        if (sc < bestScore) { bestScore = sc; best = cand; }
      }
      return { size: size, version: ver, modules: best };
    }
    return build;
  })();

  function qrSvg(text) {
    let q = buildQR(text);
    let size = q.size, mod = q.modules, d = '';
    for (let y = 0; y < size; y++) {
      for (let x = 0; x < size; x++) {
        if (mod[y][x]) d += 'M' + x + ' ' + y + 'h1v1h-1z';
      }
    }
    let svg = '<svg viewBox="-1 -1 ' + (size + 2) + ' ' + (size + 2) + '" shape-rendering="crispEdges" aria-hidden="true"><rect x="-1" y="-1" width="' + (size + 2) + '" height="' + (size + 2) + '" fill="#fff"></rect><path d="' + d + '" fill="#000"></path></svg>';
    return svg;
  }

  let qrPop = null;
  function closeQr() {
    if (qrPop && qrPop.parentNode) qrPop.parentNode.removeChild(qrPop);
    qrPop = null;
  }
  function openQr(btn, url, tip) {
    if (qrPop) { closeQr(); return true; }
    let svg;
    try { svg = qrSvg(url); } catch (e) { return false; }
    showPop(btn, '<div class="np-qr-box">' + svg + '</div><p class="np-qr-tip">' + (tip || '微信扫一扫，在手机上打开') + '</p>');
    return true;
  }
  /* 在按钮上方弹出小卡片：二维码、打赏码共用 */
  function showPop(btn, html, extraCls) {
    let pop = document.createElement('div');
    pop.className = 'np-qr-pop' + (extraCls ? ' ' + extraCls : '');
    pop.innerHTML = html;
    document.body.appendChild(pop);
    let r = btn.getBoundingClientRect();
    let left = r.left + window.pageXOffset + r.width / 2 - pop.offsetWidth / 2;
    let top = r.top + window.pageYOffset - pop.offsetHeight - 12;
    if (left < 8) left = 8;
    let maxLeft = document.documentElement.clientWidth + window.pageXOffset - pop.offsetWidth - 8;
    if (left > maxLeft) left = maxLeft;
    if (top < window.pageYOffset + 8) top = r.top + window.pageYOffset + r.height + 12;
    pop.style.left = Math.round(left) + 'px';
    pop.style.top = Math.round(top) + 'px';
    qrPop = pop;
    setTimeout(function() {
      document.addEventListener('click', onDocClick, true);
      window.addEventListener('scroll', closeQr, { passive: true });
      document.addEventListener('keydown', onKey, false);
    }, 0);
    return pop;
  }
  function onDocClick(e) {
    if (!qrPop) return;
    if (qrPop.contains(e.target)) return;
    if (e.target.closest && (e.target.closest('.np-share-btn[data-net="wechat"]') || e.target.closest('.np-act-btn.is-reward'))) return;
    unbindQr(); closeQr();
  }
  function onKey(e) {
    if (e.key === 'Escape') { unbindQr(); closeQr(); }
  }
  function unbindQr() {
    document.removeEventListener('click', onDocClick, true);
    window.removeEventListener('scroll', closeQr);
    document.removeEventListener('keydown', onKey, false);
  }
  /* 3. 文末分享 */
  function initShare() {
    let box = document.querySelector('.np-share');
    if (!box) return;
    let url = box.getAttribute('data-url') || location.href;
    let title = box.getAttribute('data-title') || document.title;
    let btns = box.querySelectorAll('[data-net]');

    function flash(btn, mark) {
      let old = btn.innerHTML;
      btn.classList.add('is-done');
      btn.innerHTML = mark;
      setTimeout(function() {
        btn.classList.remove('is-done');
        btn.innerHTML = old;
      }, 1600);
    }

    const ICON_DONE = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.6 16.8L5.2 12.4l1.6-1.6 2.8 2.8 7-7 1.6 1.6z"/></svg>';

    /* 桌面鼠标 + 宽屏才弹二维码；触屏或窄屏直接复制链接 */
    function canScan() {
      let touch = ('ontouchstart' in window) || navigator.maxTouchPoints > 0;
      return !touch && window.innerWidth > 760;
    }

    for (let i = 0; i < btns.length; i++) {
      btns[i].addEventListener('click', function() {
        let net = this.getAttribute('data-net');
        let self = this;
        if (net === 'wechat') {
          if (canScan() && openQr(self, url)) return;
          copyText(url, function() { flash(self, ICON_DONE); });
          return;
        }
        /* QQ 与微博：桌面弹二维码，扫了在对应 App 里打开再转发；触屏仍走网页分享 */
        if (net === 'qzone') {
          if (canScan() && openQr(self, url, 'QQ 扫一扫，发给好友或群')) return;
        }
        if (net === 'weibo') {
          if (canScan() && openQr(self, url, '微博扫一扫，在微博里打开')) return;
        }
        let target = '';
        if (net === 'weibo') {
          target = 'https://service.weibo.com/share/share.php?url=' + encodeURIComponent(url) +
            '&title=' + encodeURIComponent(title);
        } else if (net === 'qzone') {
          target = 'https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?url=' +
            encodeURIComponent(url) + '&title=' + encodeURIComponent(title);
        }
        if (target) window.open(target, '_blank', 'noopener');
      });
    }
  }

  /* 4. 文末点赞 / 打赏 */
  const PAY_CHANNELS = [['wx', '微信'], ['ali', '支付宝'], ['qq', 'QQ钱包']];

  function initActs() {
    let like = document.querySelector('.np-act-btn.is-like');
    if (like) {
      let id = like.getAttribute('data-id') || '0';
      let key = 'np_post_like_' + id;
      let txt = like.querySelector('.np-act-txt');
      let cnt = like.querySelector('.np-like-cnt');
      let api = like.getAttribute('data-api') || '';
      let num = parseInt(like.getAttribute('data-n') || '0', 10) || 0;
      let on = false;
      let busy = false;
      try { on = localStorage.getItem(key) === '1'; } catch (e) { /* 无痕模式等场景下读不到，按未点赞处理 */ }
      const fmtN = function(v) {
        if (v >= 10000) {
          return (Math.round(v / 1000) / 10).toFixed(1).replace(/\.0$/, '') + '万';
        }
        return String(v);
      };
      const paint = function() {
        like.classList.toggle('is-on', on);
        like.classList.toggle('has-n', num > 0);
        if (txt) txt.textContent = on ? '已赞' : '点赞';
        if (cnt) cnt.textContent = fmtN(num);
      };
      paint();
      like.addEventListener('click', function() {
        if (busy) return;
        on = !on;
        try {
          if (on) { localStorage.setItem(key, '1'); } else { localStorage.removeItem(key); }
        } catch (e) { /* 写入失败不影响本次计数 */ }
        paint();
        if (on) {
          like.classList.remove('is-pulse');
          void like.offsetWidth;
          like.classList.add('is-pulse');
        }
        if (!api) return;
        busy = true;
        let xhr = new XMLHttpRequest();
        xhr.open('POST', api, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
          busy = false;
          let r = null;
          try { r = JSON.parse(xhr.responseText); } catch (e) { /* 返回非 JSON 时按请求失败处理 */ }
          if (!r || r.code !== 0) return;
          num = parseInt(r.n, 10) || 0;
          paint();
        };
        xhr.onerror = function() { busy = false; };
        xhr.send('id=' + encodeURIComponent(id) + '&act=' + (on ? 'like' : 'cancel'));
      });
    }
    let rew = document.querySelector('.np-act-btn.is-reward');
    if (rew) {
      rew.addEventListener('click', function() {
        if (qrPop) { closeQr(); return; }
        let base = rew.getAttribute('data-logo') || '';
        let tip = rew.getAttribute('data-tip') || '感谢您的支持';
        let list = [];
        for (let i = 0; i < PAY_CHANNELS.length; i++) {
          let code = rew.getAttribute('data-' + PAY_CHANNELS[i][0]) || '';
          if (code) {
            list.push({ k: PAY_CHANNELS[i][0], name: PAY_CHANNELS[i][1], code: code });
          }
        }
        if (!list.length) return;
        /* 只传一个码时不出现切换条，直接出码 */
        let tabs = '';
        if (list.length > 1) {
          tabs = '<div class="np-rw-tabs">';
          for (let j = 0; j < list.length; j++) {
            tabs += '<button type="button" class="np-rw-tab' + (j === 0 ? ' is-on' : '') +
              '" data-i="' + j + '"><img src="' + base + 'pay-' + list[j].k + '.svg" alt="" /><span>' +
              list[j].name + '</span></button>';
          }
          tabs += '</div>';
        }
        let html = '<div class="np-reward-panel">' + tabs +
          '<div class="np-rw-body"><img class="np-rw-logo" src="' + base + 'pay-' + list[0].k + '.svg" alt="" />' +
          '<img class="np-rw-code" src="' + list[0].code + '" alt="收款码" /></div>' +
          '<p class="np-rw-tip">' + tip + '</p></div>';
        let pop = showPop(rew, html, 'np-reward-pop');
        if (!pop || list.length < 2) return;
        let tabBtns = pop.querySelectorAll('.np-rw-tab');
        for (let t = 0; t < tabBtns.length; t++) {
          tabBtns[t].addEventListener('click', function() {
            let idx = parseInt(this.getAttribute('data-i'), 10);
            for (let m = 0; m < tabBtns.length; m++) {
              tabBtns[m].classList.toggle('is-on', m === idx);
            }
            let logoEl = pop.querySelector('.np-rw-logo');
            let codeEl = pop.querySelector('.np-rw-code');
            if (logoEl) logoEl.src = base + 'pay-' + list[idx].k + '.svg';
            if (codeEl) codeEl.src = list[idx].code;
          });
        }
      });
    }
  }

  function boot() {
    initCodeCopy();
    initShare();
    initActs();
    /* 折叠要等图片加载完再算高度，否则正文高度偏小、判断失效 */
    if (document.readyState === 'complete') {
      initReadmore();
    } else {
      window.addEventListener('load', initReadmore);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();


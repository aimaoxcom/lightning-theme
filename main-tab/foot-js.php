<script>
let NP_AD_DEMO = <?php echo json_encode($np_ad_demo_code, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
(function () {
  let form = document.getElementById('npForm');
  let csrf = form.querySelector('input[name=csrfToken]').value;
  let ajaxUrl = location.href.split('#')[0];

  function post(data) {
    let fd = new FormData();
    fd.append('csrfToken', csrf);
    for (let k in data) { if (k !== 'file') fd.append(k, data[k]); }
    if (data.file) fd.append('file', data.file);
    return fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.text(); })
      .then(function (t) {
        try { return JSON.parse(t); } catch (e) { throw new Error('服务器返回异常：' + t.replace(/\s+/g, ' ').slice(0, 90)); }
      });
  }
  function fail(e) { alert((e && e.message) ? e.message : '上传失败，请稍后重试'); }
  function fmtSize(b) {
    b = Number(b) || 0;
    if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
    if (b >= 1024) return (b / 1024).toFixed(1) + ' KB';
    return Math.round(b) + ' B';
  }
  function applyCacheStat(st) {
    if (!st) return;
    let map = { cover: ['npCsCoverN', 'npCsCoverS'], thumb: ['npCsThumbN', 'npCsThumbS'], compiled: ['npCsTplN', 'npCsTplS'] };
    for (let k in map) {
      if (!st[k]) continue;
      let n = document.getElementById(map[k][0]), s = document.getElementById(map[k][1]);
      if (n) n.textContent = st[k].n;
      if (s) s.textContent = fmtSize(st[k].size);
    }
  }
  function setThumb(field, url) {
    let t = document.querySelector('[data-np-thumb="' + field + '"]');
    if (t) t.style.backgroundImage = url ? 'url(' + url + ')' : '';
  }
  /* 页签 */
  let tabs = document.querySelectorAll('.np-tab');
  let panes = document.querySelectorAll('.np-pane');
  let curTab = 'overview';
  function showTab(name) {
    curTab = name;
    tabs.forEach(function (b) { b.classList.toggle('is-on', b.getAttribute('data-tab') === name); });
    panes.forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-pane') === name); });
    try { localStorage.setItem('np-set-tab', name); } catch (e) {}
  }
  tabs.forEach(function (b) { b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); try { window.scrollTo(0, 0); } catch (e) {} }); });

  /* 页内二级分栏（如 SEO 的基础设置 / 栏目页 / 内容页 …） */
  document.querySelectorAll('.np-sub').forEach(function (b) {
    b.addEventListener('click', function () {
      let pane = b.closest('.np-pane');
      if (!pane) return;
      pane.querySelectorAll('.np-sub').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      let key = b.getAttribute('data-sub');
      pane.querySelectorAll('.np-subpane').forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-sub') === key); });
    });
  });
  let saved = null;
  try { saved = localStorage.getItem('np-set-tab'); } catch (e) {}
  if (saved) showTab(saved);

  /* 设置搜索：跨页签统计命中数，当前页没命中就跳到第一个有命中的页签 */
  let searchBox = document.getElementById('npSetSearch');
  let searchEmpty = document.getElementById('npSearchEmpty');
  function lightningScan(q) {
    let counts = {}, order = [], total = 0;
    panes.forEach(function (p) {
      let name = p.getAttribute('data-pane'), n = 0;
      p.querySelectorAll('.np-r').forEach(function (r) {
        let hit = !q || r.textContent.toLowerCase().indexOf(q) >= 0;
        r.style.display = hit ? '' : 'none';
        if (q && hit) n++;
      });
      if (q && n) { counts[name] = n; order.push(name); total += n; }
      else if (q) counts[name] = 0;
    });
    tabs.forEach(function (b) {
      let k = b.getAttribute('data-tab'), badge = b.querySelector('.np-tb-n');
      if (badge) {
        if (q && counts[k]) { badge.textContent = counts[k]; badge.hidden = false; }
        else { badge.hidden = true; }
      }
      b.classList.toggle('is-dim', !!q && !counts[k]);
    });
    return { counts: counts, order: order, total: total };
  }
  if (searchBox) {
    searchBox.addEventListener('input', function () {
      let q = searchBox.value.trim().toLowerCase();
      document.querySelectorAll('.np-adv').forEach(function (d) { d.open = !!q; });
      document.querySelectorAll('.np-pane').forEach(function (p) { p.classList.toggle('is-search', !!q); });
      let r = lightningScan(q);
      if (searchEmpty) searchEmpty.style.display = (q && !r.total) ? '' : 'none';
      if (q && !r.counts[curTab] && r.order.length) showTab(r.order[0]);
    });
  }

  /* 首次使用引导：关掉后记住 */
  let setup = document.getElementById('npSetup');
  try { if (setup && localStorage.getItem('np-setup-hide') === '1') setup.style.display = 'none'; } catch (e) {}
  let setupClose = document.getElementById('npSetupClose');
  if (setupClose) setupClose.addEventListener('click', function () {
    if (setup) setup.style.display = 'none';
    try { localStorage.setItem('np-setup-hide', '1'); } catch (e) {}
  });

  /* 图片上传 */
  document.addEventListener('click', function (e) {
    let st = e.target.closest('.np-step');
    if (st) {
      showTab(st.getAttribute('data-tab'));
      try { window.scrollTo(0, 0); } catch (er) {}
      return;
    }
    let cc = e.target.closest('[data-np-cache]');
    if (cc) {
      let ct = cc.getAttribute('data-np-cache');
      let cname = { cover: '封面缓存', thumb: '缩略图缓存', compiled: '模板编译缓存', all: '全部缓存' }[ct] || '缓存';
      if (ct === 'all' && !confirm('清空全部缓存？原图和文章内容不受影响。')) return;
      cc.disabled = true;
      post({ np_ajax: 'cacheclear', type: ct }).then(function (r) {
        cc.disabled = false;
        if (!r.ok) { alert(r.msg || '清理失败'); return; }
        applyCacheStat(r.stat);
        let log = document.getElementById('npCacheLog');
        let msg = '已清理' + cname + ' ' + r.deleted + ' 个文件';
        if (r.rebuilt > 0) msg += '；模板编译缓存已自动重建 ' + r.rebuilt + ' 个，所以上面数量不是 0，属正常';
        if (log) log.textContent = msg;
      }).catch(function (err) { cc.disabled = false; fail(err); });
      return;
    }
    let sd = e.target.closest('[data-np-seed]');
    if (sd) {
      let slog = document.getElementById('npSeedLog');
      let total = 0, round = 0, t0 = Date.now();
      let step = function () {
        round++;
        post({ np_ajax: 'seedintro' }).then(function (r) {
          if (!r.ok) { sd.disabled = false; alert(r.msg || '补摘要失败'); return; }
          total += r.done;
          if (r.left > 0 && round < 30 && (Date.now() - t0) < 120000) {
            if (slog) slog.textContent = '进行中：已补 ' + total + ' 篇，还剩 ' + r.left + ' 篇…';
            step();
            return;
          }
          sd.disabled = false;
          let msg = '这次补了 ' + total + ' 篇';
          if (r.left > 0) msg += '；还剩 ' + r.left + ' 篇，隔一会儿再点一次（每次最多跑 30 批，避免长时间占服务器）';
          else msg += '；空摘要已全部补完';
          if (slog) slog.textContent = msg;
        }).catch(function (err) { sd.disabled = false; fail(err); });
      };
      sd.disabled = true;
      step();
      return;
    }
    let up = e.target.closest('[data-np-up]');
    if (up) {
      let field = up.getAttribute('data-np-up');
      let row = up.closest('.np-rep');
      let input = row ? row.querySelector('[data-np-file]') : document.querySelector('[data-np-file="' + field + '"]');
      if (input) {
        input.value = '';
        input.click();
      } else { alert('没有找到文件选择框，请刷新页面重试'); }
      return;
    }
    let del = e.target.closest('[data-np-del]');
    if (del) {
      let f = del.getAttribute('data-np-del');
      if (!confirm('删除这张图片？本地文件会一起删除并恢复默认值。')) return;
      post({ np_ajax: 'delete', np_field: f }).then(function (r) {
        if (r.ok) {
          let inp = document.querySelector('[data-np-val="' + f + '"]');
          if (inp) inp.value = '';
          setThumb(f, '');
        } else { alert(r.msg || '删除失败'); }
      }).catch(fail);
      return;
    }
    let cs = e.target.closest('[data-np-clearsub]');
    if (cs) {
      let srow = cs.closest('.np-rep');
      if (!srow) return;
      let sInp = srow.querySelector('[data-np-sub-img]');
      let sPath = sInp ? sInp.value.trim() : '';
      let sDone = function () {
        if (sInp) sInp.value = '';
        let st = srow.querySelector('[data-np-sub-thumb]');
        if (st) st.style.backgroundImage = '';
      };
      if (sPath && sPath.indexOf('img/custom/') !== -1) {
        if (!confirm('清空这一行的封面？本地图片文件会一起删除，网址保留。')) return;
        post({ np_ajax: 'deletefile', path: sPath }).then(sDone).catch(fail);
        return;
      }
      sDone();
      return;
    }
    let lu = e.target.closest('[data-np-logo-up], [data-np-logo-thumb]');
    if (lu) {
      let lrow = lu.closest('.np-rep');
      let lfi = lrow ? lrow.querySelector('[data-np-file="logo_new"]') : null;
      if (lfi) lfi.click();
      return;
    }
    let rm = e.target.closest('[data-np-rmrow]');
    if (rm) {
      let row = rm.closest('.np-rep');
      if (!row) return;
      let sp = row.querySelector('[data-np-slider-path]');
      let val = sp ? sp.value.trim() : '';
      if (val && val.indexOf('img/custom/') !== -1) {
        if (!confirm('删除这一行？本地图片文件也会一起删除。')) return;
        post({ np_ajax: 'deletefile', path: val }).then(function () { row.parentNode.removeChild(row); });
        return;
      }
      row.parentNode.removeChild(row);
    }
  });
  document.addEventListener('change', function (e) {
    let inp = e.target.closest('[data-np-file]');
    if (!inp || !inp.files || !inp.files[0]) return;
    let field = inp.getAttribute('data-np-file');
    let row = inp.closest('.np-rep');
    let file = inp.files[0];
    let ext = (file.name.split('.').pop() || '').toLowerCase();
    inp.value = '';
    let fr = new FileReader();
    fr.onload = function () {
      post({ np_ajax: 'upload64', np_field: field, data: fr.result, ext: ext }).then(function (r) {
        if (!r.ok) { alert(r.msg || '上传失败'); return; }
        if (field === 'slider_new') {
          if (row) {
            let p = row.querySelector('[data-np-slider-path]');
            if (p) p.value = r.path;
          }
        } else if (field === 'sub_new') {
          if (row) {
            let si = row.querySelector('[data-np-sub-img]');
            if (si) si.value = r.path;
          }
        } else if (field === 'logo_new') {
          if (row) {
            let lp = row.querySelector('[data-np-logo-path]');
            if (lp) lp.value = r.path;
            let lt = row.querySelector('[data-np-logo-thumb]');
            if (lt) {
              lt.classList.remove('is-empty');
              lt.innerHTML = '<img src="' + r.url + '" alt="" />';
            }
          }
        } else if (field === 'lead_new') {
          if (row) {
            let lc = row.querySelector('[data-np-lead-cover]');
            if (lc) lc.value = r.path;
          }
        } else {
          let v = document.querySelector('[data-np-val="' + field + '"]');
          if (v) v.value = r.path;
        }
        setThumb(field === 'slider_new' ? 'slider' : field, r.url);
        if (field === 'slider_new' && row) {
          let th = row.querySelector('.np-thumb');
          if (th) th.style.backgroundImage = 'url(' + r.url + ')';
        }
        if (field === 'lead_new' && row) {
          let thL = row.querySelector('.np-thumb');
          if (thL) thL.style.backgroundImage = 'url(' + r.url + ')';
        }
        if (field === 'sub_new' && row) {
          let th2 = row.querySelector('[data-np-sub-thumb]');
          if (th2) th2.style.backgroundImage = 'url(' + r.url + ')';
        }
      }).catch(fail);
    };
    fr.onerror = function () { alert('读取本地图片失败，请换一张试试'); };
    fr.readAsDataURL(file);
  });

  let addLogo = document.getElementById('npAddLogo');
  if (addLogo) addLogo.addEventListener('click', function () {
    document.getElementById('npLogoRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline np-logo-row"><span class="np-logo-pick"><span class="np-logo-box is-empty" data-np-logo-thumb title="点击换图"></span></span><input type="hidden" name="np_flogo_img[]" value="" data-np-logo-path><input type="text" name="np_flogo_name[]" placeholder="名称（可空）"><input type="text" name="np_flogo_url[]" placeholder="链接，如 https://example.com"><button type="button" class="np-btn danger" data-np-rmrow>删除</button><input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="logo_new"></div>');
  });

  let addToday = document.getElementById('npAddToday');
  if (addToday) addToday.addEventListener('click', function () {
    document.getElementById('npTodayRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline"><span class="np-ord np-il-ced524">≡</span><input class="np-il-7b62ef" type="text" name="np_today_url[]" placeholder="文章或页面网址，如 /post/5356.html"><button type="button" class="np-btn ghost" data-np-up-row>上移</button><button type="button" class="np-btn ghost" data-np-down-row>下移</button><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  let addLead = document.getElementById('npAddLead');
  if (addLead) addLead.addEventListener('click', function () {
    let zones = <?php echo json_encode((object) $lead_zone_opts, JSON_UNESCAPED_UNICODE); ?>;
    let opts = '<option value="">选择区块…</option>';
    for (let zk in zones) { opts += '<option value="' + zk + '">' + zones[zk] + '</option>'; }
    let html = '<div class="np-rep np-lead-row">' +
      '<div class="rowline"><span class="np-thumb"></span>' +
      '<select class="np-il-d757dd" name="np_lead_zone[]">' + opts + '</select>' +
      '<input class="np-il-3658d0" type="text" name="np_lead_aid[]" placeholder="文章 ID">' +
      '<input class="np-il-83713f" type="text" name="np_lead_cover[]" placeholder="封面地址（可空）" data-np-lead-cover>' +
      '<button type="button" class="np-btn" data-np-up="lead_new">上传封面</button>' +
      '<input class="np-il-cb4589" type="file" accept="image/*" data-np-file="lead_new"></div>' +
      '<div class="rowline np-il-d43169"><input type="text" name="np_lead_title[]" placeholder="自定义标题（可空，空着用文章标题）"><input type="text" name="np_lead_url[]" placeholder="自定义链接（可空，如 /post/5356.html）"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div></div>';
    document.getElementById('npLeadRows').insertAdjacentHTML('beforeend', html);
  });

  /* 幻灯 / 友链 增行 */
  let addSlide = document.getElementById('npAddSlide');
  if (addSlide) addSlide.addEventListener('click', function () {
    let html = '<div class="np-rep np-slider-row">' +
      '<div class="rowline"><span class="np-thumb"></span><input type="text" name="np_slider_path[]" placeholder="图片地址（上传后自动填）" data-np-slider-path><button type="button" class="np-btn" data-np-up="slider_new">上传</button><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>' +
      '<div class="rowline np-il-d43169"><input type="text" name="np_slider_title[]" placeholder="标题（留空不显示）"><input type="text" name="np_slider_link[]" placeholder="链接（留空回首页）"></div>' +
      '<input class="np-il-cb4589" type="file" accept="image/*" data-np-file="slider_new"></div>';
    document.getElementById('npSliderRows').insertAdjacentHTML('beforeend', html);
  });
  let addFriend = document.getElementById('npAddFriend');
  if (addFriend) addFriend.addEventListener('click', function () {
    document.getElementById('npFriendRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep np-fl-row rowline"><input type="text" name="np_fl_name[]" placeholder="网站名称"><input type="text" name="np_fl_link[]" placeholder="https://…"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  let addFoot = document.getElementById('npAddFoot');
  if (addFoot) addFoot.addEventListener('click', function () {
    document.getElementById('npFootRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline np-foot-row"><input type="text" name="np_foot_name[]" placeholder="名称，如「关于我们」"><input type="text" name="np_foot_url[]" placeholder="网址，如 /about.html（可留空）"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  /* 首页栏目区块：添加栏目 / 上移 / 下移 */
  let addHot = document.getElementById('npAddHot');
  if (addHot) addHot.addEventListener('click', function () {
    let box = document.getElementById('npHotRows');
    let btn = document.getElementById('npAddHot');
    let html = '<div class="np-rep rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<input class="np-il-7b62ef" type="text" name="np_hot_url[]" placeholder="文章网址，如 /post/5356.html">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  let addPick = document.getElementById('npAddPick');
  if (addPick) addPick.addEventListener('click', function () {
    let box = document.getElementById('npPickRows');
    let btn = document.getElementById('npAddPick');
    let html = '<div class="np-rep rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<input class="np-il-57f686" type="text" name="np_pick_url[]" placeholder="文章或页面网址，如 /post/5356.html">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  let addCat = document.getElementById('npAddCat');
  if (addCat) addCat.addEventListener('click', function () {
    let opts = '<option value="0">选择分类…</option>';
    let list = <?php $o = array();
        $opt_tpl = '<option value="%s">%s</option>';
        foreach ($cate_options as $cid => $clabel) {
            $o[] = sprintf($opt_tpl, $cid, lightning_h($clabel));
        }
        echo json_encode(implode('', $o), JSON_UNESCAPED_UNICODE); ?>;
    let box = document.getElementById('npCatRows');
    let btn = document.getElementById('npAddCat');
    let html = '<div class="np-rep"><div class="rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<select class="np-il-ad96b6" name="np_cat_id[]">' + opts + list + '</select>' +
      '<input class="np-il-168e84" type="text" name="np_cat_title[]" placeholder="自定义标题（留空用分类名）">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div></div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  document.addEventListener('click', function (e) {
    let up = e.target.closest('[data-np-up-row]');
    let dn = e.target.closest('[data-np-down-row]');
    if (!up && !dn) return;
    let row = e.target.closest('.np-rep');
    if (!row) return;
    let rows = row.parentNode.querySelectorAll('.np-rep');
    let idx = Array.prototype.indexOf.call(rows, row);
    if (up && idx > 0) {
      row.parentNode.insertBefore(row, rows[idx - 1]);
    } else if (dn && idx >= 0 && idx < rows.length - 1) {
      row.parentNode.insertBefore(rows[idx + 1], row);
    }
  });

  /* 标签库清理 */
  let tagAuditBox = document.getElementById('npTagAudit');
  function tagAuditRender(a) {
    if (!tagAuditBox) return;
    tagAuditBox.innerHTML = '当前共 <b>' + a.total + '</b> 个标签：0 篇 <b>' + a.zero + '</b> 个，仅 1 篇 <b>' + a.solo + '</b> 个，疑似乱码 <b>' + a.garbled + '</b> 个。';
    document.getElementById('npTagNZero').textContent = a.zero;
    document.getElementById('npTagNSolo').textContent = a.solo;
    document.getElementById('npTagNGarbled').textContent = a.garbled;
    let g = document.getElementById('npTagLog');
    if (g && a.sample_garbled.length) g.textContent = '乱码样例：' + a.sample_garbled.join('、');
  }
  function tagAudit() {
    if (!tagAuditBox) return;
    post({ np_ajax: 'tagaudit' }).then(function (r) {
      if (r.ok) { tagAuditRender(r.audit); } else { tagAuditBox.textContent = '统计失败'; }
    }).catch(function () { tagAuditBox.textContent = '统计失败，请刷新重试'; });
  }
  if (tagAuditBox) tagAudit();
  let tagScan = document.getElementById('npTagScan');
  if (tagScan) tagScan.addEventListener('click', function () { tagAuditBox.textContent = '正在统计…'; tagAudit(); });
  let tagRun = document.getElementById('npTagRun');
  let tagConfirm = document.getElementById('npTagConfirm');
  let tagPhrase = '删除后无法恢复';
  function tagGate() {
    let ok = !!tagConfirm && tagConfirm.value.trim() === tagPhrase;
    if (tagRun) tagRun.disabled = !ok;
    if (tagConfirm) tagConfirm.classList.toggle('is-ok', ok);
    return ok;
  }
  if (tagConfirm) tagConfirm.addEventListener('input', tagGate);
  if (tagRun) tagGate();
  if (tagRun) tagRun.addEventListener('click', function () {
    if (!tagGate()) { alert('请先输入「' + tagPhrase + '」再执行清理'); return; }
    let modes = [];
    document.querySelectorAll('[data-tagmode]').forEach(function (c) { if (c.checked) modes.push(c.getAttribute('data-tagmode')); });
    if (!modes.length) { alert('请先勾选要清理的项目'); return; }
    let names = { zero: '0 篇标签', solo: '仅 1 篇标签', garbled: '疑似乱码标签' };
    let nums = { zero: 'npTagNZero', solo: 'npTagNSolo', garbled: 'npTagNGarbled' };
    let desc = modes.map(function (m) {
      let n = document.getElementById(nums[m]);
      return names[m] + ' ' + (n ? n.textContent : '?') + ' 个';
    }).join('、');
    let log = document.getElementById('npTagLog');
    if (!confirm('即将删除：' + desc + '。\n删除后无法恢复，被删标签会从标签云、文章页标签胶囊和标签链接中消失（文章本身不删）。\n确定继续？')) return;
    tagRun.disabled = true;
    let total = 0;
    if (log) log.textContent = '开始清理…';
    (function step() {
      post({ np_ajax: 'tagpurge', modes: modes.join(','), confirm: tagPhrase }).then(function (r) {
        if (!r.ok) { tagRun.disabled = false; if (log) log.textContent = r.msg || '清理失败'; return; }
        total += r.deleted;
        if (log) log.textContent = '已删除 ' + total + ' 个标签，队列中还有 ' + r.left + ' 个…';
        if (r.left > 0) { setTimeout(step, 60); }
        else {
          tagRun.disabled = false;
          if (log) log.textContent = '清理完成，共删除 ' + total + ' 个标签。前台标签云刷新即可看到结果。';
          if (tagConfirm) { tagConfirm.value = ''; tagGate(); }
          tagAudit();
        }
      }).catch(function () { tagRun.disabled = false; if (log) log.textContent = '清理中断，请重试（已删除的部分不会回滚）'; });
    })();
  });

  /* SEO 预览（栏目页 / 内容页） */
  (function () {
    let catBox = document.getElementById('npPrevCatT');
    if (!catBox) return;
    let siteName = <?php echo json_encode((string) $zbp->name); ?>;
    let siteHost = <?php echo json_encode((string) lightning_site_host()); ?>;
    let sepTpl = <?php echo json_encode($np_seo_sep_v); ?>;
    function fv(name, fb) {
      let el = document.querySelector('[name="np_' + name + '"]');
      if (!el) return fb;
      let v = (el.value || '').trim();
      return v === '' ? fb : v;
    }
    function fill(tpl, map) {
      if (!tpl) return '';
      return tpl.replace(/\{(site|sep|cate|title|tags|tag|q|author|date|count|n)\}/g, function (m, k) { return map[k] === undefined ? '' : map[k]; }).replace(/\s+/g, ' ').trim();
    }
    function elv(id) { let e = document.getElementById(id); return e ? (e.value || '').trim() : ''; }
    function setTxt(id, s) { let e = document.getElementById(id); if (e) e.textContent = s; }
    function meta(id, t, d, tl, dl) {
      let e = document.getElementById(id);
      if (!e) return;
      function seg(name, s, limit) {
        let over = s.length > limit;
        return name + ' <b class="' + (over ? 'is-over' : '') + '">' + s.length + '</b> 字' + (over ? '（建议 ≤ ' + limit + '）' : '');
      }
      e.innerHTML = seg('标题', t, tl) + ' · ' + seg('描述', d, dl);
    }
    function render() {
      let cate = elv('npPrevCatName') || '栏目名';
      let catT = fill(fv('seo_cat_title', '{cate}{sep}{site}'), { cate: cate, site: siteName, sep: sepTpl });
      let catD = fill(fv('seo_cat_desc', '{cate}栏目的最新内容与更新。'), { cate: cate, site: siteName, sep: sepTpl });
      setTxt('npPrevCatT', catT || cate);
      setTxt('npPrevCatU', siteHost + 'category-8.html');
      setTxt('npPrevCatD', catD || (cate + '栏目的最新内容与更新。'));
      meta('npPrevCatM', catT || cate, catD || (cate + '栏目的最新内容与更新。'), 30, 80);
      let artT = elv('npPrevArtTitle') || '文章标题';
      let intro = elv('npPrevArtIntro');
      let mode = fv('seo_art_desc_mode', 'auto');
      let len = parseInt(fv('seo_art_desc_len', '120'), 10); if (!len || len <= 0) len = 120;
      let artDesc = '';
      if (mode === 'content' || (mode === 'auto' && (!intro || intro.length < 10))) {
        artDesc = intro ? intro : '（无摘要时截取正文前 ' + len + ' 字）';
      } else {
        artDesc = intro;
      }
      artDesc = artDesc.slice(0, len);
      let artTitleTpl = fill(fv('seo_art_title', '{title}{sep}{site}'), { title: artT, site: siteName, sep: sepTpl, cate: cate });
      setTxt('npPrevArtT', artTitleTpl || artT);
      setTxt('npPrevArtU', siteHost + 'post-1234.html');
      setTxt('npPrevArtD', artDesc || '—');
      meta('npPrevArtM', artTitleTpl || artT, artDesc || '—', 30, 80);
      let tagN = elv('npPrevTagName') || '标签名';
      let tagT = fill(fv('seo_tag_title', '{tag}{sep}{site}'), { tag: tagN, site: siteName, sep: sepTpl });
      let tagD = fill(fv('seo_tag_desc', '{tag}标签下的最新内容与更新。'), { tag: tagN, site: siteName, sep: sepTpl });
      setTxt('npPrevTagT', tagT || tagN);
      setTxt('npPrevTagU', siteHost + 'tags-88.html');
      setTxt('npPrevTagD', tagD || (tagN + '标签下的最新内容与更新。'));
      meta('npPrevTagM', tagT || tagN, tagD || (tagN + '标签下的最新内容与更新。'), 30, 80);
      let q = elv('npPrevSearchQ') || '关键词';
      let sT = fill(fv('seo_search_title', '搜索「{q}」{sep}{site}'), { q: q, site: siteName, sep: sepTpl });
      let sD = fill(fv('seo_search_desc', '关于「{q}」的搜索结果。'), { q: q, site: siteName, sep: sepTpl });
      setTxt('npPrevSearchT', sT || ('搜索「' + q + '」'));
      setTxt('npPrevSearchU', siteHost + 'search.php?q=' + encodeURIComponent(q));
      setTxt('npPrevSearchD', sD || ('关于「' + q + '」的搜索结果。'));
      meta('npPrevSearchM', sT || ('搜索「' + q + '」'), sD || ('关于「' + q + '」的搜索结果。'), 30, 80);
    }
    ['npPrevCatName', 'npPrevArtTitle', 'npPrevArtIntro', 'npPrevTagName', 'npPrevSearchQ'].forEach(function (id) {
      let e = document.getElementById(id);
      if (e) e.addEventListener('input', render);
    });
    ['seo_cat_title', 'seo_cat_desc', 'seo_art_title', 'seo_art_desc_mode', 'seo_art_desc_len', 'seo_tag_title', 'seo_tag_desc', 'seo_search_title', 'seo_search_desc', 'seo_search_noindex'].forEach(function (n) {
      let e = document.querySelector('[name="np_' + n + '"]');
      if (e) { e.addEventListener('input', render); e.addEventListener('change', render); }
    });
    render();
  })();

  /* 三页独立页面 */
  let seedBtn = document.getElementById('npPageSeed');
  if (seedBtn) seedBtn.addEventListener('click', function () {
    let log = document.getElementById('npPageSeedLog');
    seedBtn.disabled = true;
    if (log) log.textContent = '正在创建…';
    post({ np_ajax: 'pageseed' }).then(function (r) {
      seedBtn.disabled = false;
      if (!r.ok) { if (log) log.textContent = r.msg || '创建失败'; return; }
      let msg = '创建 ' + r.created.length + ' 个，已存在 ' + r.exists.length + ' 个。';
      if (r.created.length) msg += ' 页面已建好，正文可在「页面管理」里继续改。';
      if (log) log.textContent = msg;
      setTimeout(function () { location.reload(); }, 900);
    }).catch(function () { seedBtn.disabled = false; if (log) log.textContent = '请求失败，请重试'; });
  });

  /* 站点地图 */
  let build = document.getElementById('npBuildSitemap');
  if (build) build.addEventListener('click', function () {
    build.disabled = true;
    let sel = document.getElementById('npSmSpan');
    let span = sel ? sel.value : 'all';
    let st = document.getElementById('npSmStatus');
    if (st) st.textContent = '正在生成，文章较多时需要几十秒…';
    post({ np_ajax: 'sitemap', span: span }).then(function (r) {
      build.disabled = false;
      let box = document.getElementById('npSmResult');
      if (!r.ok) { box.innerHTML = '<div class="np-note">生成失败</div>'; return; }
      let rows = '';
      r.files.forEach(function (f) {
        rows += '<tr><td>' + f.file + '</td><td>' + (f.ok ? '<b class="np-il-5ef9f8">已生成</b>' : '<b class="np-il-a69329">写入失败</b>') + '</td><td>' + f.count + '</td><td><a href="' + f.url + '" target="_blank">' + f.url + '</a></td></tr>';
      });
      box.innerHTML = '<table class="np-table"><tr><th class="np-il-1dfda9">文件</th><th class="np-il-ee0435">状态</th><th class="np-il-8db8d8">URL 数</th><th>地址</th></tr>' + rows + '</table>';
      /* 当前地址区：分片逐条列出，多份时额外给出唯一入口 sitemap.xml */
      let links = document.getElementById('npSmLinks');
      let total = 0, nfile = 0, html = '';
      if (links) {
        let mine = r.files.filter(function (f) { return f.file.indexOf('sitemap-' + span + '-') === 0; });
        let entry = r.files.filter(function (f) { return f.file === 'sitemap.xml'; })[0];
        let list = mine.length ? mine : (entry ? [entry] : []);
        nfile = list.length;
        if (mine.length && entry) {
          html += '<div><b>入口</b> <a href="' + entry.url + '" target="_blank">' + entry.url + '</a> <button type="button" class="np-copy" data-copy="' + entry.url + '">复制</button></div>';
        }
        html += list.map(function (f) {
          return '<div><a href="' + f.url + '" target="_blank">' + f.url + '</a> <button type="button" class="np-copy" data-copy="' + f.url + '">复制</button></div>';
        }).join('');
        links.innerHTML = html || '<div class="np-note">还没有生成过站点地图</div>';
        total = list.reduce(function (s, f) { return s + f.count; }, 0);
      }
      /* robots.txt 只在已有该文件且有 Sitemap 行时跟随更新，结果顺带提示 */
      let rbText = '';
      if (r.robots === 'updated') rbText = '；robots.txt 的 Sitemap 行已同步为新地址';
      else if (r.robots === 'same') rbText = '；robots.txt 已是最新，无需改动';
      else if (r.robots === 'norule') rbText = '；robots.txt 里没有 Sitemap 行，按约定未改动';
      else if (r.robots === 'local') rbText = '；站点地址解析为本地地址，robots.txt 未改动';
      else if (r.robots === 'fail') rbText = '；robots.txt 写入失败，请检查文件权限';
      document.getElementById('npSmStatus').textContent = '生成时间：' + new Date().toLocaleString() + '，共 ' + nfile + ' 个文件 / ' + total + ' 条' + rbText;
    });
  });
  let getPush = document.getElementById('npGetPush');
  if (getPush) getPush.addEventListener('click', function () {
    getPush.disabled = true;
    post({ np_ajax: 'pushurls' }).then(function (r) {
      getPush.disabled = false;
      if (r.ok) document.getElementById('npPushBox').value = r.text;
    });
  });
  /* 百度主动推送：先用输入框里的 token 查配额，再按配额推最新文章 */
  let pushRun = document.getElementById('npPushRun');
  if (pushRun) pushRun.addEventListener('click', function () {
    let tk = document.querySelector('input[name=np_baidu_token]');
    let log = document.getElementById('npPushLog');
    pushRun.disabled = true;
    if (log) log.textContent = '正在向百度查询今日配额…';
    post({ np_ajax: 'pushrun', token: tk ? tk.value.trim() : '' }).then(function (r) {
      pushRun.disabled = false;
      if (!log) return;
      if (r.ok) {
        log.textContent = '成功推送 ' + r.success + ' 条（共发出 ' + r.sent + ' 条），今日剩余 ' + r.remain + ' 条';
      } else {
        log.textContent = r.msg || '推送失败';
      }
    }).catch(function (e) {
      pushRun.disabled = false;
      if (log) log.textContent = (e && e.message) ? e.message : '请求失败，请稍后重试';
    });
  });
  /* 复制到剪贴板：http 下的 IP 访问拿不到 navigator.clipboard，退回 execCommand */
  function lightningCopy(text, btn) {
    let old = btn ? btn.textContent : '';
    function done(ok) {
      if (!btn) { return; }
      btn.textContent = ok ? '已复制' : '复制失败，请手动选中';
      setTimeout(function () { btn.textContent = old; }, ok ? 1200 : 2200);
    }
    function fallback() {
      let ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.cssText = 'position:fixed;top:-1000px;left:-1000px;opacity:0';
      document.body.appendChild(ta);
      ta.select();
      ta.setSelectionRange(0, text.length);
      let ok = false;
      try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
      document.body.removeChild(ta);
      done(ok);
    }
    if (window.isSecureContext && navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () { done(true); }).catch(fallback);
    } else {
      fallback();
    }
  }

  document.addEventListener('click', function (e) {
    let c = e.target.closest('[data-copy]');
    if (c) {
      lightningCopy(c.getAttribute('data-copy'), c);
      return;
    }
    let fa = e.target.closest('[data-np-fillad]');
    if (fa) {
      let key = fa.getAttribute('data-np-fillad');
      let ta = document.querySelector('textarea[name="np_' + key + '"]');
      if (ta && NP_AD_DEMO[key]) {
        ta.value = NP_AD_DEMO[key];
        ta.focus();
        let oldTxt = fa.textContent;
        fa.textContent = '已填充 ✓';
        setTimeout(function () { fa.textContent = oldTxt; }, 1600);
      }
      return;
    }
    let ct = e.target.closest('[data-copy-target]');
    if (ct) {
      let t = document.getElementById(ct.getAttribute('data-copy-target'));
      if (t && t.value) { lightningCopy(t.value, ct); alert('已复制 ' + t.value.split('\n').length + ' 行'); }
    }
  });
})();
</script>
<script>ActiveLeftMenu("aLightningSet");</script>
<?php require ZBP_PATH . 'zb_system/admin/admin_footer.php'; ?>

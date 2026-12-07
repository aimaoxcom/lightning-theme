{* Template Name:信息单页 * Template Type: page *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-tags-body">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}

{php}
$np_al = strtolower(trim((string) $article->Alias));
$np_pg_kicker = strtoupper($np_al);
$np_pg_desc_map = array(
    'about' => '站点定位、内容方向与版权说明',
    'contact' => '纠错、版权、合作，都可以从这里找到我们',
    'disclaimer' => '内容来源、版权归属与责任范围',
);
if (isset($np_pg_desc_map[$np_al])) {
    $np_pg_desc = $np_pg_desc_map[$np_al];
} elseif (trim((string) $article->Intro) !== '') {
    $np_pg_desc = trim(strip_tags($article->Intro));
} else {
    $np_pg_desc = '站点信息页';
}
$np_pg_desc = htmlspecialchars(mb_substr($np_pg_desc, 0, 80, 'UTF-8'), ENT_QUOTES, 'UTF-8');
$np_pg_time = !empty($article->PostTime) ? date('Y-m-d', (int) $article->PostTime) : '';
$np_letter = $np_al !== '' ? strtoupper(mb_substr($np_al, 0, 1, 'UTF-8')) : 'I';
$np_accent = $np_al === 'contact' ? '#0e9f8a' : ($np_al === 'disclaimer' ? '#63739a' : '#ff6a00');

$np_prep = lightning_pageinfo_prepare($article->Content);
$np_lead = $np_prep['lead'];
$np_sections = $np_prep['sections'];

/* 正文图片：沿用文章页的悬浮与点击看大图开关 */
$np_img_cls = '';
if (lightning_on('art_img_shadow')) {
    $np_img_cls .= ' np-img-shadow';
}
if (lightning_on('art_img_lightbox')) {
    $np_img_cls .= ' np-img-zoom';
}

/* 联系页：把列表项排成「通道卡」 */
if ($np_al === 'contact') {
    foreach ($np_sections as $np_k => $np_s) {
        $np_sections[$np_k]['body'] = preg_replace_callback('#<ul[^>]*>([^<]*(?:<(?!/ul>)[^<]*)*)</ul>#is', function ($m) {
            $items = array();
            if (preg_match_all('#<li[^>]*>([^<]*(?:<(?!/li>)[^<]*)*)</li>#is', $m[1], $mm)) {
                $card_tpl = '<div class="np-ch-card"><span class="np-ch-tag">%s</span><div class="np-ch-desc">%s</div></div>';
                foreach ($mm[1] as $li) {
                    $t = '';
                    $d = $li;
                    if (preg_match('#<strong[^>]*>([^<]*)</strong>#is', $li, $ms)) {
                        $t = trim(strip_tags($ms[1]));
                        $d = trim(preg_replace('#<strong[^>]*>[^<]*</strong>#is', '', $li, 1));
                    } elseif (preg_match('#^([^：:]{1,12})[：:]#u', trim(strip_tags($li)), $mc)) {
                        $t = $mc[1];
                        $d = trim(preg_replace('#^[^：:]{1,12}[：:]#u', '', trim($li), 1));
                    }
                    $items[] = sprintf($card_tpl, htmlspecialchars($t, ENT_QUOTES, 'UTF-8'), $d);
                }
            }
            return sprintf('<div class="np-ch-grid">%s</div>', implode('', $items));
        }, $np_s['body']);
    }
}

$np_flow_parts = array();
if ($np_lead !== '') {
    $np_flow_parts[] = sprintf('<div class="np-inf-lead">%s</div>', $np_lead);
}
$np_sec_tpl = '<section class="np-inf-sec"><div class="np-inf-no" aria-hidden="true">%s</div><div class="np-inf-main"><h2 class="np-inf-h" id="%s">%s</h2><div class="np-inf-body">%s</div></div></section>';
foreach ($np_sections as $np_s) {
    $np_flow_parts[] = sprintf(
        $np_sec_tpl,
        $np_s['no'],
        $np_s['id'],
        htmlspecialchars($np_s['title'], ENT_QUOTES, 'UTF-8'),
        $np_s['body']
    );
}
$np_flow = implode('', $np_flow_parts);

$np_toc_parts = array();
$np_toc_tpl = '<a class="np-info-toc-a" href="#%s" data-sec="%s"><span>%s</span>%s</a>';
foreach ($np_prep['toc'] as $np_i => $np_it) {
    $np_toc_parts[] = sprintf($np_toc_tpl, $np_it['id'], $np_it['id'], sprintf('%02d', $np_i + 1), htmlspecialchars($np_it['text']));
}
$np_pg_toc = implode('', $np_toc_parts);

$np_link_parts = array();
$np_link_tpl = '<a class="np-info-link" href="%s"><span>%s</span><em>→</em></a>';
foreach (lightning_footer_page_defs() as $np_nm => $np_a) {
    if (strtolower($np_a) === $np_al) { continue; }
    $np_other = lightning_footer_find_page($np_a, $np_nm);
    if ($np_other) {
        $np_link_parts[] = sprintf($np_link_tpl, htmlspecialchars($np_other->Url), htmlspecialchars($np_nm));
    }
}
$np_pg_links = implode('', $np_link_parts);

$np_gb_url = '';
foreach ($zbp->GetPageList() as $np_page) {
    if ((string) $np_page->Template === 'guestbook') { $np_gb_url = $np_page->Url; break; }
}
{/php}

<main id="main" class="np-wrap np-tags-wrap np-info-wrap{$np_img_cls}" style="--np-accent:{$np_accent}">
  <nav class="np-crumb">
    <a href="{$host}">首页</a><span>/</span><span>{$article.Title}</span>
  </nav>

  <section class="np-info-hero">
    <div class="np-info-hero-in">
      <span class="np-info-kicker">{$np_pg_kicker}</span>
      <h1 class="np-info-h1">{$article.Title}</h1>
      <p class="np-info-desc">{$np_pg_desc}</p>
      <div class="np-info-meta">
        {if $np_pg_time}<span>更新于 {$np_pg_time}</span>{/if}
        {if $np_pg_time}<span class="np-info-dot">·</span>{/if}
        <span>站内信息页</span>
      </div>
    </div>
    <div class="np-info-watermark" aria-hidden="true">{$np_letter}</div>
  </section>

  <div class="np-info-grid">
    <article class="np-info-card">
      <div class="np-info-flow">{$np_flow}</div>
      <div class="np-info-foot">
        <a class="np-info-home" href="{$host}">← 返回首页</a>
        <span class="np-info-foot-note">内容如有更新，以本页为准</span>
      </div>
    </article>

    <aside class="np-info-side">
      {if $np_pg_toc}
      <div class="np-info-box">
        <h2 class="np-info-box-t">本页内容</h2>
        <nav class="np-info-toc">{$np_pg_toc}</nav>
      </div>
      {/if}

      {if $np_pg_links}
      <div class="np-info-box">
        <h2 class="np-info-box-t">相关页面</h2>
        <div class="np-info-links">{$np_pg_links}</div>
      </div>
      {/if}

      {if $np_gb_url}
      <div class="np-info-box np-info-cta">
        <h2 class="np-info-box-t">还有疑问？</h2>
        <p>纠错、版权、合作都可以留言，看到都会回。</p>
        <a class="np-info-btn" href="{$np_gb_url}">去留言本 →</a>
      </div>
      {/if}
    </aside>
  </div>
</main>

<script>
(function(){
  let secs = [].slice.call(document.querySelectorAll('.np-inf-sec'));
  let links = [].slice.call(document.querySelectorAll('.np-info-toc-a'));
  if (!secs.length || !links.length) return;
  function setActive(id){
    links.forEach(function(a){ a.classList.toggle('is-active', a.getAttribute('data-sec') === id); });
  }
  function tick(){
    let top = window.scrollY + 150, cur = secs[0].querySelector('.np-inf-h').id;
    secs.forEach(function(s){
      let h = s.querySelector('.np-inf-h');
      if (h.getBoundingClientRect().top + window.scrollY <= top) cur = h.id;
    });
    setActive(cur);
  }
  window.addEventListener('scroll', tick, { passive: true });
  window.addEventListener('resize', tick);
  tick();
})();
</script>
{template:footer}
</body>
</html>

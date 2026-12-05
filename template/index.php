{* Template Name:首页及列表页 * Template Type: index|list *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-arch np-arch-{$type}">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}
{$np_ad_head_box}
<main id="main" class="np-wrap">
{if $type=='index'&&$page=='1'}
  <h1 class="np-sr-only">{$name}{if $subname}{$np_seo_sep}{$subname}{/if}</h1>
  <section class="np-top" style="--np-slider-h:{$np_slider_height}px">
    <div class="np-top-left">
      {$np_slider}
      {$np_sub}
    </div>
    <aside class="np-top-right">{$np_hot}</aside>
  </section>

  {$np_ad_hero_box}

  {$np_intro_index}

  {$np_picks}

  {if $np_show_latest}
  <section class="np-sec" id="latest">
    <header class="np-block-head">
      <h2 class="np-block-title">最新更新</h2>
      <span class="np-block-sub">LATEST</span>
    </header>
    {php}$np_n = count($articles); $np_gcls = 'np-grid np-grid-4'; if ($np_n == 1) { $np_gcls = 'np-grid np-grid-single'; } elseif ($np_n == 2) { $np_gcls = 'np-grid np-grid-2'; } elseif ($np_n == 3) { $np_gcls = 'np-grid np-grid-3'; } $np_lead = lightning_on('lead_index'); $np_i = 0;{/php}
    <div class="{$np_gcls}">
      {foreach $articles as $article}
      {php}echo lightning_card_html($article, true, 'index', $np_lead && $np_i === 0, ($np_lead && $np_i === 0) ? lightning_lead_ov('home') : null); $np_i++;{/php}
      {/foreach}
    </div>
    {if !$articles}<div class="np-empty">这里还没有文章，晚点再来看看。</div>{/if}
    <nav class="np-pagebar-bg">{template:pagebar}</nav>
  </section>
  {/if}

  {$np_cat_sections}

  {$np_today}

  {$np_ranks}
{else}
  {php}$np_head_title = preg_replace('/\s*第\s*[0-9]+\s*页/u', '', (string) $title);{/php}
  {$np_intro_cat}
  <header class="np-list-head">
    <div class="np-list-top">
      <h1>{if $type=='index'}最新更新{else}{php}echo htmlspecialchars($np_head_title, ENT_QUOTES, 'UTF-8');{/php}{/if}</h1>
      {if $np_view_toggle}
      <div class="np-view-bar">
        <button class="np-view-btn is-on" type="button" data-view="grid">网格</button>
        <button class="np-view-btn" type="button" data-view="list">列表</button>
      </div>
      {/if}
    </div>
    {if $type=='category'&&$category.Intro}<p>{$category.Intro}</p>{/if}
    {if $type=='tag'}<p>共 {$tag.Count} 篇相关文章</p>{/if}
    {if $type=='author'}<p>共 {$author.Articles} 篇文章</p>{/if}
  </header>
  {$np_ad_list_box}
  {php}$np_n = count($articles); $np_gcls = 'np-grid np-grid-4'; if ($np_n == 1) { $np_gcls = 'np-grid np-grid-single'; } elseif ($np_n == 2) { $np_gcls = 'np-grid np-grid-2'; } elseif ($np_n == 3) { $np_gcls = 'np-grid np-grid-3'; } $np_lead2 = lightning_on('lead_list'); $np_j = 0;{/php}
  <div class="{$np_gcls}">
    {foreach $articles as $article}
    {php}echo lightning_card_html($article, $type!='category', 'list', $np_lead2 && $np_j === 0, ($np_lead2 && $np_j === 0 && $type=='category') ? lightning_lead_ov('c' . $category->ID) : null); $np_j++;{/php}
    {/foreach}
  </div>
  {if !$articles}<div class="np-empty">这个栏目下还没有文章。</div>{/if}
  <nav class="np-pagebar-bg">{template:pagebar}</nav>
{/if}
</main>
{template:footer}
</body>
</html>

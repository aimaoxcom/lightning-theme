{* Template Name:文章正文 *}
{php}
$np_cover = lightning_on('art_cover') ? lightning_cover_img($article) : '';
$np_body = (string) $article->Content;
if ($np_cover !== '') {
    $np_body = lightning_strip_first_image($np_body);
}
$np_img_cls = '';
if (lightning_on('art_img_shadow')) {
    $np_img_cls .= ' np-img-shadow';
}
if (lightning_on('art_img_lightbox')) {
    $np_img_cls .= ' np-img-zoom';
}
$np_readmore = lightning_on('art_readmore') ? (int) lightning_get('art_readmore_h') : 0;
if ($np_readmore < 0) {
    $np_readmore = 0;
}
$np_body_attr = $np_readmore > 0 ? ' data-readmore="' . $np_readmore . '"' : '';
$np_share_url = htmlspecialchars($article->Url, ENT_QUOTES, 'UTF-8');
$np_share_title = htmlspecialchars($article->Title, ENT_QUOTES, 'UTF-8');
$np_statement = trim((string) lightning_get('art_statement'));
$np_statement = $np_statement === '' ? '' : nl2br(htmlspecialchars($np_statement, ENT_QUOTES, 'UTF-8'));
$np_share_on = lightning_on('art_share');
$np_like_on = lightning_on('art_like');
$np_like_n = $np_like_on ? (int) $article->Metas->likes : 0;
if ($np_like_n < 0) {
    $np_like_n = 0;
}
if ($np_like_n >= 10000) {
    $np_like_txt = rtrim(rtrim(number_format($np_like_n / 10000, 1, '.', ''), '0'), '.') . '万';
} else {
    $np_like_txt = (string) $np_like_n;
}
$np_like_api = $host . 'zb_users/theme/' . $theme . '/functions/like.php';
$np_rw_wx = '';
$np_rw_ali = '';
$np_rw_qq = '';
foreach (array('wx', 'ali', 'qq') as $np_rw_key) {
    $np_rw_path = trim((string) lightning_get('art_reward_' . $np_rw_key));
    if ($np_rw_path !== '') {
        $np_rw_url = htmlspecialchars(lightning_img_url($np_rw_path), ENT_QUOTES, 'UTF-8');
        if ($np_rw_key === 'wx') {
            $np_rw_wx = $np_rw_url;
        } elseif ($np_rw_key === 'ali') {
            $np_rw_ali = $np_rw_url;
        } else {
            $np_rw_qq = $np_rw_url;
        }
    }
}
$np_rw_count = ($np_rw_wx !== '' ? 1 : 0) + ($np_rw_ali !== '' ? 1 : 0) + ($np_rw_qq !== '' ? 1 : 0);
$np_reward_on = lightning_on('art_reward') && $np_rw_count > 0;
$np_reward_tip = trim((string) lightning_get('art_reward_tip'));
if ($np_reward_tip === '') {
    $np_reward_tip = '感谢您的支持';
}
$np_reward_tip = htmlspecialchars($np_reward_tip, ENT_QUOTES, 'UTF-8');
$np_icon_base = $host . 'zb_users/theme/' . $theme . '/style/icon/';
{/php}
<div class="np-post-layout">
<article class="np-article{$np_img_cls}">
  <nav class="np-crumb">
    <a href="{$host}">首页</a><span>/</span>
    <a href="{$article.Category.Url}">{$article.Category.Name}</a>
  </nav>
  <header class="np-article-head">
    <h1 class="np-article-title">{$article.Title}</h1>
    <div class="np-article-meta">
      {if $np_art_show_cat}<span class="np-meta-chip">{$article.Category.Name}</span>{/if}
      {if $np_art_show_date}<time>{$article.Time("PostTime","Y-m-d H:i")}</time>{/if}
      <span class="np-meta-dot">·</span>
      <span>{$article.Author.StaticName}</span>
      {if $np_art_show_views}<span class="np-meta-dot">·</span><span>{$article.ViewNums} 阅读</span>{/if}
      {if $article.CommNums}<span class="np-meta-dot">·</span><span>{$article.CommNums} 评论</span>{/if}
    </div>
  </header>

  {if $np_cover}
  <div class="np-article-cover"><img src="{$np_cover}" alt="{$article.Title}" /></div>
  {/if}

  {$np_ad_art_top_box}
  <div class="np-article-body"{$np_body_attr}>{$np_body}</div>
  {$np_ad_art_bottom_box}

  {if $np_like_on||$np_reward_on}
  <div class="np-acts">
    {if $np_like_on}
    <button type="button" class="np-act-btn is-like{if $np_like_n>0} has-n{/if}" data-id="{$article.ID}" data-n="{$np_like_n}" data-api="{$np_like_api}" aria-label="点赞">
      <svg class="np-act-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3l-1.45-1.32C5.4 14.36 2 11.28 2 7.5 2 4.42 4.42 2 7.5 2c1.74 0 3.41.81 4.5 2.09C13.09 2.81 14.76 2 16.5 2 19.58 2 22 4.42 22 7.5c0 3.78-3.4 6.86-8.55 11.54L12 20.3z"/></svg>
      <span class="np-act-txt">点赞</span>
      <span class="np-like-cnt">{$np_like_txt}</span>
    </button>
    {/if}
    {if $np_reward_on}
    <button type="button" class="np-act-btn is-reward" data-tip="{$np_reward_tip}" data-logo="{$np_icon_base}" data-wx="{$np_rw_wx}" data-ali="{$np_rw_ali}" data-qq="{$np_rw_qq}" aria-label="打赏">
      <svg class="np-act-ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h10v5.5A4.5 4.5 0 0 1 11.5 18h-1A4.5 4.5 0 0 1 6 13.5V8z"/><path d="M16 9.5h1.2a2.3 2.3 0 0 1 0 4.6H16"/><path d="M9 3.2v1.6M12.5 2.5v1.6"/></svg>
      <span class="np-act-txt">打赏</span>
    </button>
    {/if}
  </div>
  {/if}

  {if $np_art_show_tags&&$article.TagsCount>0}
  <footer class="np-article-tags">
    {foreach $article.Tags as $tag}
    <a class="np-tag-pill" href="{$tag.Url}">{$tag.Name}</a>
    {/foreach}
  </footer>
  {/if}

  {if $np_statement}
  <section class="np-article-stmt">
    <p class="np-stmt-body">{$np_statement}</p>
    <p class="np-stmt-link">本文链接：<a href="{$np_share_url}">{$np_share_url}</a></p>
  </section>
  {/if}

  {if $np_share_on}
  <div class="np-share" data-url="{$np_share_url}" data-title="{$np_share_title}">
    <span class="np-share-label">分享</span>
    <button type="button" class="np-share-btn is-wx" data-net="wechat" aria-label="分享到微信"><img src="{$host}zb_users/theme/{$theme}/style/icon/wechat.png" alt="微信" width="20" height="20" /></button>
    <button type="button" class="np-share-btn is-qz" data-net="qzone" aria-label="分享到 QQ"><img src="{$host}zb_users/theme/{$theme}/style/icon/qq.png" alt="QQ" width="20" height="20" /></button>
    <button type="button" class="np-share-btn is-wb" data-net="weibo" aria-label="分享到微博"><img src="{$host}zb_users/theme/{$theme}/style/icon/weibo.png" alt="微博" width="20" height="20" /></button>
  </div>
  {/if}

  {php}$np_has_nav = lightning_on('art_show_nav') && ($article->Prev || $article->Next);{/php}
  {if $np_has_nav}
  <nav class="np-postnav">
    {if $article.Prev}
    <a class="np-postnav-item" href="{$article.Prev.Url}">
      <span class="np-postnav-label">上一篇</span>
      <span class="np-postnav-title">{$article.Prev.Title}</span>
    </a>
    {/if}
    {if $article.Next}
    <a class="np-postnav-item is-next" href="{$article.Next.Url}">
      <span class="np-postnav-label">下一篇</span>
      <span class="np-postnav-title">{$article.Next.Title}</span>
    </a>
    {/if}
  </nav>
  {/if}

  {if $np_art_show_related}{php}echo lightning_related_html($article);{/php}{/if}
  {if $np_art_show_comment}{template:comments}{/if}
</article>
{php}echo lightning_rank_side_html(6);{/php}
</div>

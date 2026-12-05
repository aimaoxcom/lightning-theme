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
  <div class="np-article-body">{$np_body}</div>
  {$np_ad_art_bottom_box}

  {if $np_art_show_tags&&$article.TagsCount>0}
  <footer class="np-article-tags">
    {foreach $article.Tags as $tag}
    <a class="np-tag-pill" href="{$tag.Url}">{$tag.Name}</a>
    {/foreach}
  </footer>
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

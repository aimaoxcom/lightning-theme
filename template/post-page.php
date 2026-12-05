{* Template Name:独立页面正文 *}
{if $article.Alias=='all'}
{template:post-all}
{else}
<article class="np-article np-article-page">
  <header class="np-article-head">
    <h1 class="np-article-title">{$article.Title}</h1>
  </header>
  <div class="np-article-body">{$article.Content}</div>
  {template:comments}
</article>
{/if}

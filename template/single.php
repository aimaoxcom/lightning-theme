{* Template Name:文章页及独立页面 * Template Type: single *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-single np-view-{$type}">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}
<main id="main" class="np-wrap{if $article.Alias!='all'} np-wrap-single{/if}{if $article.Type==ZC_POST_TYPE_ARTICLE} np-wrap-post{/if}">
  {if $article.Type==ZC_POST_TYPE_ARTICLE}
  {$np_intro_single}
  {template:post-single}
  {else}
  {template:post-page}
  {/if}
</main>
{template:footer}
</body>
</html>

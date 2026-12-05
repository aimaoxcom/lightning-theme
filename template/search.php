{* Template Name:搜索结果页 * Template Type: list *}
{php}$np_q = isset($_GET['q']) ? htmlspecialchars(trim((string) $_GET['q']), ENT_QUOTES, 'UTF-8') : ''; $np_n = count($articles);{/php}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-searchpage">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}
<main id="main" class="np-wrap">
  <header class="np-list-head">
    <h1>{if $np_q}搜索结果：{$np_q}{else}全站搜索{/if}</h1>
    <p>{if $np_q}{if $np_n}共 {$np_n} 篇与「{$np_q}」相关的文章{else}没有搜到与「{$np_q}」相关的文章{/if}{else}输入关键词后按回车，即可搜索站内所有文章。{/if}</p>
  </header>
  <div class="np-grid np-grid-4">
    {foreach $articles as $article}
    {php}echo lightning_card_html($article, false, 'list');{/php}
    {/foreach}
  </div>
  {if !$articles}
  <div class="np-empty">
    {if $np_q}换个关键词，或者用下面的搜索框重新搜。{else}还没有输入关键词，先在上面的搜索框输入想找的内容。{/if}
  </div>
  {/if}
  {if $np_q&&$articles}<nav class="np-pagebar-bg">{template:pagebar}</nav>{/if}
</main>
{template:footer}
</body>
</html>

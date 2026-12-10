{* Template Name:标签云 * Template Type: page *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-tags-body">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}

<main id="main" class="np-wrap np-tags-wrap">
  <section class="np-tags-hero">
    <div class="np-tags-hero-in">
      <h1 class="np-tags-h1">{$np_tags_title}</h1>
      <p class="np-tags-desc">{$np_tags_desc}</p>
      <div class="np-tags-meta">
        <span>{$np_tags_stat}</span>
        {if $np_tags_page_all > 1}<span class="np-tags-dot">·</span><span>第 {$np_tags_page} / {$np_tags_page_all} 页</span>{/if}
      </div>
      <form class="np-tags-search" action="{$lightning_tags_url}" method="get" role="search">
        <input type="search" name="q" value="{$np_tags_q}" placeholder="输入标签名筛选，如 电影" aria-label="搜索标签" />
        <button type="submit">搜索</button>
        {if $np_tags_q}<a class="np-tags-clear" href="{$lightning_tags_url}">清除</a>{/if}
      </form>
    </div>
  </section>

  {if $np_tags_cloud}
  <section class="np-sec np-tags-sec">
    <header class="np-block-head">
      <h2 class="np-block-title">热门标签</h2>
      <span class="np-block-sub">HOT</span>
      <span class="np-tags-sorts">
        <a class="{if $np_tags_sort!="name"}is-on{/if}" href="{$np_tags_sort_hot}">按热度</a>
        <a class="{if $np_tags_sort=="name"}is-on{/if}" href="{$np_tags_sort_name}">按名称</a>
      </span>
    </header>
    <div class="np-cloud">{$np_tags_cloud}</div>
  </section>
  {/if}

  <section class="np-sec np-tags-sec" id="all">
    <header class="np-block-head">
      <h2 class="np-block-title">{if $np_tags_q}搜索结果{else}全部标签{/if}</h2>
      <span class="np-block-sub">{$np_tags_sub}</span>
    </header>
    {if $np_tags_list}
    <div class="np-chips">{$np_tags_list}</div>
    {$np_tags_pager}
    {else}
    <div class="np-empty">没有匹配的标签，换个词试试；也可能是这个标签还没有文章。</div>
    {/if}
  </section>
</main>

{template:footer}
</body>
</html>

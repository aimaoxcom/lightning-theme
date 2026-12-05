{* Template Name:顶部品牌与导航 *}
<header class="np-header">
  <div class="np-header-in">
    <a class="np-brand" href="{$host}" title="{$name}">
      {if $np_logo_img}
      <img class="np-brand-img" src="{$np_logo_img}" alt="{$name}" />
      {else}
      <span class="np-brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M13.2 2 4.8 13.2h5.1L9.6 22l9-12h-5.4L13.2 2z"/></svg></span>
      {/if}
      <span class="np-brand-text">{if $np_logo_text}{$np_logo_text}{else}{$name}{/if}</span>
    </a>
    <div class="np-head-right">
      <form class="np-search" action="{$host}search.php" method="get" role="search">
        <input type="search" name="q" placeholder="{$np_search_ph}" aria-label="站内搜索" />
        <button type="submit" aria-label="搜索"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg><span>搜索</span></button>
      </form>
      {if $np_auth_on}
      <div class="np-auth">
        <a class="np-auth-login" href="{$host}{$np_login_url}">{$np_login_text}</a>
        <a class="np-auth-reg" href="{$host}{$np_reg_url}">{$np_reg_text}</a>
      </div>
      {/if}
    </div>
  </div>
</header>
<nav class="np-nav" aria-label="频道导航">
  <div class="np-nav-in">
    <ul class="np-nav-list">{module:navbar}{if $np_tags_nav}<li><a href="{$lightning_tags_url}">标签云</a></li>{/if}</ul>
  </div>
</nav>

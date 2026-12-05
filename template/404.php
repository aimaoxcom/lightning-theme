{* Template Name:404 页面 *}
{php}$title = '页面不存在';{/php}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-404">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}
<main id="main">
  <section class="np-404hero">
    <div class="np-404hero-glow" aria-hidden="true"></div>
    <svg class="np-404bolt" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.2 2 4.8 13.2h5.1L9.6 22l9-12h-5.4L13.2 2z"/></svg>
    <div class="np-404hero-in">
      <p class="np-404eyebrow"><span></span>ERROR 404<span></span></p>
      <div class="np-404num" aria-hidden="true">404</div>
      <h1>这条链接被闪电劈断了</h1>
      <p class="np-404lead">页面可能已经删除、改了地址，也可能是你手打网址时打了个滑。<br class="np-404br" />试试下面的搜索，或者从首页重新开始。</p>
      <form class="np-404search" action="{$host}search.php" method="get" role="search">
        <input type="search" name="q" placeholder="输入关键词，找回你想要的页面" aria-label="站内搜索" />
        <button type="submit" aria-label="搜索">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg>
          <span>搜索</span>
        </button>
      </form>
      <div class="np-404links">
        <a class="np-404btn" href="{$host}">回到首页</a>
        <a class="np-404ghost" href="{$host}feed.php">RSS 订阅</a>
        <a class="np-404ghost" href="{$host}search.php">全站搜索</a>
      </div>
    </div>
  </section>
  <section class="np-404tips">
    <div class="np-404tips-in">
      <div class="np-404tip">
        <span class="np-404tip-n">01</span>
        <h2>核对一下地址</h2>
        <p>末尾多一个斜杠、少一段数字，都会走到这里。对照首页或导航里的链接重新点一次。</p>
      </div>
      <div class="np-404tip">
        <span class="np-404tip-n">02</span>
        <h2>从站内搜索进入</h2>
        <p>标题、关键词、作者名都能搜到。搜不到时换个说法，用更短的核心词试试。</p>
      </div>
      <div class="np-404tip">
        <span class="np-404tip-n">03</span>
        <h2>内容可能已下线</h2>
        <p>旧文被合并或撤稿时会留空。回到首页看看最新发布的内容，通常能找到替代。</p>
      </div>
    </div>
  </section>
</main>
{template:footer}
</body>
</html>

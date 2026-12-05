{* Template Name:独立页面正文 *}
{if $article.Alias=='all'}
<section class="np-sec np-all">
  <header class="np-block-head">
    <h2 class="np-block-title">全部文章</h2>
    <span class="np-block-sub">ALL</span>
    <a class="np-block-more" href="{$host}">回到首页 ›</a>
  </header>
  {php}
  global $zbp;
  $np_p = isset($_GET['np_page']) ? max(1, (int) $_GET['np_page']) : 1;
  $np_num = 24;
  $np_where = array(array('=', 'log_Status', '0'));
  $np_ids = $zbp->GetArticleList('log_ID', $np_where, array('log_PostTime' => 'DESC'), null, null);
  $np_total = count($np_ids);
  $np_pages = max(1, (int) ceil($np_total / $np_num));
  if ($np_p > $np_pages) { $np_p = $np_pages; }
  $np_list = $zbp->GetArticleList('*', $np_where, array('log_PostTime' => 'DESC'), $np_num, ($np_p - 1) * $np_num);
  echo '<div class="np-grid np-grid-4">';
  foreach ($np_list as $np_a) {
      echo lightning_card_html($np_a, true, 'content');
  }
  echo '</div>';
  if (!$np_list) { echo '<div class="np-empty">还没有文章。</div>'; }
  {/php}
  {php}
  $np_base = $article->Url;
  $np_qs = (strpos($np_base, '?') === false) ? '?' : '&';
  echo '<nav class="np-pagebar np-pagebar-bg" aria-label="分页">';
  if ($np_p > 1) {
      echo '<a class="np-pg-btn" href="' . htmlspecialchars($np_base . $np_qs . 'np_page=' . ($np_p - 1)) . '">上一页</a>';
  }
  $np_start = max(1, $np_p - 3);
  $np_end = min($np_pages, $np_start + 6);
  for ($i = $np_start; $i <= $np_end; $i++) {
      if ($i === $np_p) {
          echo '<span class="np-pg-now">' . $i . '</span>';
      } else {
          echo '<a class="np-pg-num" href="' . htmlspecialchars($np_base . $np_qs . 'np_page=' . $i) . '">' . $i . '</a>';
      }
  }
  if ($np_p < $np_pages) {
      echo '<a class="np-pg-btn" href="' . htmlspecialchars($np_base . $np_qs . 'np_page=' . ($np_p + 1)) . '">下一页</a>';
  }
  echo '</nav>';
  {/php}
</section>
{else}
<article class="np-article np-article-page">
  <header class="np-article-head">
    <h1 class="np-article-title">{$article.Title}</h1>
  </header>
  <div class="np-article-body">{$article.Content}</div>
  {template:comments}
</article>
{/if}

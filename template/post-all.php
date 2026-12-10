{* Template Name:全部文章列表 *}
{php}
global $zbp;
$np_p = isset($_GET['np_page']) ? max(1, (int) $_GET['np_page']) : 1;
$np_num = 24;
$np_where = array(array('=', 'log_Status', '0'));
$np_ids = $zbp->GetArticleList('log_ID', $np_where, array('log_PostTime' => 'DESC'), null, null);
$np_total = count($np_ids);
$np_pages = max(1, (int) ceil($np_total / $np_num));
if ($np_p > $np_pages) {
    $np_p = $np_pages;
}
$np_list = $zbp->GetArticleList('*', $np_where, array('log_PostTime' => 'DESC'), $np_num, ($np_p - 1) * $np_num);
$np_cards = array();
foreach ($np_list as $np_a) {
    $np_cards[] = lightning_card_html($np_a, true, 'content');
}
$np_base = $article->Url;
$np_qs = (strpos($np_base, '?') === false) ? '?' : '&';
$np_pager = array();
if ($np_p > 1) {
    $np_pager[] = (object) array(
        'type' => 'btn',
        'url' => htmlspecialchars($np_base . $np_qs . 'np_page=' . ($np_p - 1), ENT_QUOTES, 'UTF-8'),
        'num' => '',
        'text' => '上一页',
    );
}
$np_start = max(1, $np_p - 3);
$np_end = min($np_pages, $np_start + 6);
for ($i = $np_start; $i <= $np_end; $i++) {
    $np_pager[] = (object) array(
        'type' => $i === $np_p ? 'now' : 'num',
        'url' => htmlspecialchars($np_base . $np_qs . 'np_page=' . $i, ENT_QUOTES, 'UTF-8'),
        'num' => (string) $i,
        'text' => (string) $i,
    );
}
if ($np_p < $np_pages) {
    $np_pager[] = (object) array(
        'type' => 'btn',
        'url' => htmlspecialchars($np_base . $np_qs . 'np_page=' . ($np_p + 1), ENT_QUOTES, 'UTF-8'),
        'num' => '',
        'text' => '下一页',
    );
}
{/php}
<section class="np-sec np-all">
  <header class="np-block-head">
    <h2 class="np-block-title">全部文章</h2>
    <span class="np-block-sub">ALL</span>
    <a class="np-block-more" href="{$host}">回到首页 ›</a>
  </header>
  <div class="np-grid np-grid-4">{foreach $np_cards as $np_card}{$np_card}{/foreach}</div>
{if !$np_list}
  <div class="np-empty">还没有文章。</div>
{/if}
  <nav class="np-pagebar np-pagebar-bg" aria-label="分页">
{foreach $np_pager as $np_pg}
{if $np_pg.type == "now"}
    <span class="np-pg-now">{$np_pg.num}</span>
{elseif $np_pg.type == "btn"}
    <a class="np-pg-btn" href="{$np_pg.url}">{$np_pg.text}</a>
{else}
    <a class="np-pg-num" href="{$np_pg.url}">{$np_pg.text}</a>
{/if}
{/foreach}
  </nav>
</section>

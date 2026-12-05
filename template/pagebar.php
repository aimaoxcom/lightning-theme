{* Template Name:页码 *}
{if $pagebar}
<nav class="np-pagebar" aria-label="分页">
  {if $pagebar.prevbutton}
  <a class="np-pg-btn" href="{$pagebar.prevbutton}">上一页</a>
  {/if}
  {foreach $pagebar.buttons as $k=>$v}
  {if is_numeric($k)}
  {if $k==$pagebar.PageNow}
  <span class="np-pg-now">{$k}</span>
  {else}
  <a class="np-pg-num" href="{$v}">{$k}</a>
  {/if}
  {/if}
  {/foreach}
  {if $pagebar.nextbutton}
  <a class="np-pg-btn" href="{$pagebar.nextbutton}">下一页</a>
  {/if}
  {php}
  $np_pageall = isset($pagebar->PageAll) ? (int) $pagebar->PageAll : 0;
  if ($np_pageall > 1) {
      $np_rule_key = '{%page%}';
      $np_rule_back = isset($pagebar->UrlRule->Rules[$np_rule_key]) ? $pagebar->UrlRule->Rules[$np_rule_key] : '';
      $pagebar->UrlRule->Rules[$np_rule_key] = $np_pageall;
      $np_last_url = $pagebar->UrlRule->Make();
      if ($np_rule_back !== '') {
          $pagebar->UrlRule->Rules[$np_rule_key] = $np_rule_back;
      }
      if ((int) $pagebar->PageNow < $np_pageall) {
          echo '<a class="np-pg-btn np-pg-last" href="' . htmlspecialchars($np_last_url, ENT_QUOTES, 'UTF-8') . '">末页</a>';
      } else {
          echo '<span class="np-pg-btn np-pg-last is-off">末页</span>';
      }
  }
  {/php}
</nav>
{/if}

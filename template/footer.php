{* Template Name:公共底部 *}
{$np_ad_foot_box}
{if $type == 'index' || $np_friends_all}{if $np_friends}{$np_friends}{/if}{/if}
<footer class="np-footer">
  <div class="np-footer-in">
    {if $np_foot_brand}
    {if $np_foot_logos_html}
    <div class="np-footer-brand">
      {$np_foot_logos_html}
    </div>
    {/if}
    {/if}
    <div class="np-footer-main">
      <nav class="np-footer-links">{$np_footer_links}</nav>
      <div class="np-footer-meta">
        {if $np_icp}<a class="np-footer-icp" href="https://beian.miit.gov.cn/" target="_blank" rel="noopener">备案号：{$np_icp}</a>{/if}
      </div>
      <div class="np-footer-bottom">
        <span class="np-fb-copy">{$np_copyright}</span>
        {if $np_foot_contact}<span class="np-fb-contact">{$np_foot_contact}</span>{/if}
        {if $np_foot_power}<span class="np-fb-power">Powered By {$zblogphphtml}</span>{/if}
        {if $np_footer_stat}<span class="np-footer-stat">{$np_footer_stat}</span>{/if}
      </div>
    </div>
  </div>
</footer>
<div class="np-dock">
  {if $np_dark_enable}
  <button class="np-dock-btn np-dock-dark" type="button" data-dark-toggle aria-label="切换白天/黑夜">
    <svg class="np-i-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.3A8.2 8.2 0 0 1 9.7 4a8.4 8.4 0 1 0 10.3 10.3z"/></svg>
    <svg class="np-i-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.4"/><path d="M12 2.4v2.1M12 19.5v2.1M2.4 12h2.1M19.5 12h2.1M5.4 5.4l1.5 1.5M17.1 17.1l1.5 1.5M18.6 5.4l-1.5 1.5M6.9 17.1l-1.5 1.5"/></svg>
  </button>
  {/if}
  {if $np_dock_chat}
  <a class="np-dock-btn np-dock-chat" href="{$np_gb_url}" aria-label="去留言本" title="去留言本">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 8.9 8.9 0 0 1-3.3-.6L4 20.8l1.2-4.2A8.4 8.4 0 0 1 12 3.1a8.4 8.4 0 0 1 9 8.4z"/><path d="M8.6 11.4h.01M12 11.4h.01M15.4 11.4h.01" stroke-width="2.4"/></svg>
  </a>
  {/if}
  {if $np_backtop_down}
  <button class="np-dock-btn np-dock-top np-dock-up" type="button" data-backtop aria-label="回到顶部" title="回到顶部">
    <svg class="np-i-up" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5.6 11.4 12 5l6.4 6.4"/></svg>
  </button>
  <button class="np-dock-btn np-dock-top np-dock-down" type="button" data-backtop-down aria-label="滑到底部" title="滑到底部">
    <svg class="np-i-down" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5.6 12.6 12 19l6.4-6.4"/></svg>
  </button>
  {else}
  <button class="np-dock-btn np-dock-top np-style-{$np_backtop_style}" type="button" data-backtop aria-label="回到顶部" title="回到顶部">
    <svg class="np-i-rocket" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.9c2.9 2.1 4.5 5.3 4.5 9 0 2.1-.6 4-1.6 5.6H9.1c-1-1.6-1.6-3.5-1.6-5.6 0-3.7 1.6-6.9 4.5-9z"/><path d="M9.1 16.5 6.5 20.2l3.4-1M14.9 16.5l2.6 3.7-3.4-1M12 18.9v3.7"/><circle cx="12" cy="10" r="1.9" class="np-rocket-window"/></svg>
    <svg class="np-i-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5.6 11.4 12 5l6.4 6.4"/></svg>
  </button>
  {/if}
</div>
{$footer}

<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3><?php echo lightning_h($np['panes']['tags']['title']); ?></h3>
  <div class="np-desc"><?php echo lightning_h($np['panes']['tags']['desc']); ?></div>
  <div class="np-c">
<?php $blocks = $np['panes']['tags']['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    <div class="np-r">
      <div class="np-l">标签库清理</div>
      <div class="np-f">
        <div class="np-danger-box">
          <b>⚠ 清理不可撤销，删掉的标签无法恢复，执行前请先备份数据库。</b>
          <ul>
            <li>删除标签<b>不会删掉文章</b>：标题、正文、评论都保留。</li>
            <li>但被删标签会从<b>标签云、标签页</b>消失，<b>文章页底部的标签胶囊</b>也会跟着消失，标签链接会变成空页。</li>
            <li>「仅 1 篇」标签每条都挂着 1 篇文章，成批清掉会让一大批文章的标签胶囊成片消失，<b>务必谨慎</b>。</li>
          </ul>
        </div>
        <div class="np-help">采集或长期运营后，标签库常会堆着 0 篇、只有 1 篇、以及编码错位的乱码标签。先点「重新统计」看数量，勾选要清的项目再执行。</div>
        <div class="np-il-e7bad4" id="npTagAudit">正在统计…</div>
        <div class="np-tag-modes">
          <label><input type="checkbox" data-tagmode="zero" checked> 0 篇标签 <b id="npTagNZero">—</b></label>
          <label><input type="checkbox" data-tagmode="solo"> 仅 1 篇标签 <b id="npTagNSolo">—</b></label>
          <label><input type="checkbox" data-tagmode="garbled"> 疑似乱码 <b id="npTagNGarbled">—</b></label>
        </div>
        <div class="np-confirm-row">
          <label for="npTagConfirm">无论清哪一类，都请先输入 <b>删除后无法恢复</b> 才能执行：</label>
          <input type="text" id="npTagConfirm" autocomplete="off" spellcheck="false" placeholder="删除后无法恢复">
        </div>
        <div class="rowline">
          <button type="button" class="np-btn" id="npTagScan">重新统计</button>
          <button type="button" class="np-btn danger" id="npTagRun" disabled>执行清理</button>
        </div>
        <div id="npTagLog" class="np-help np-il-d43169"></div>
      </div>
    </div>
  </div>
</div>

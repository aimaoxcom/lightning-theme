<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3><?php echo lightning_h($np['panes']['seo']['title']); ?></h3>
  <div class="np-desc"><?php echo lightning_h($np['panes']['seo']['desc']); ?></div>
  <div class="np-c">
<?php $blocks = $np['panes']['seo']['base_blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    <div class="np-subs">
<?php foreach ($np['panes']['seo']['subs'] as $s) { ?>
      <button type="button" class="np-sub<?php if ($s['key'] == "base") { ?> is-on<?php } ?>" data-sub="<?php echo $s['key']; ?>"><?php echo $s['title']; ?><?php if ($s['key'] != "base") { ?><i class="np-subdot"></i><?php } ?></button>
<?php } ?>
    </div>
<?php foreach ($np['panes']['seo']['subs'] as $s) { ?>
    <div class="np-subpane<?php if ($s['key'] == "base") { ?> is-on<?php } ?>" data-sub="<?php echo $s['key']; ?>">
<?php if ($s['tip_show']) { ?>
      <div class="np-subtip"><b>默认已优化</b><span><?php echo lightning_h($s['tip']); ?></span></div>
<?php } ?>
<?php $blocks = $s['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    </div>
<?php } ?>

    <div class="np-r">
      <div class="np-l">页面级预览</div>
      <div class="np-f">
        <div class="np-help np-il-0998cf">下面按前台实际逻辑实时拼标题、描述、关键词，改上面的模板就能看到结果。用示例数据模拟，不会读真实文章。</div>
        <div class="np-serp-wrap">
          <div class="np-serp" data-np-serp="category">
            <h4>栏目页 · 搜索结果外观</h4>
            <input class="np-serp-in" id="npPrevCatName" value="栏目名称示例" placeholder="示例栏目名">
            <div class="np-serp-prev">
              <div class="np-serp-t" id="npPrevCatT">—</div>
              <div class="np-serp-u" id="npPrevCatU">—</div>
              <div class="np-serp-d" id="npPrevCatD">—</div>
            </div>
            <div class="np-serp-meta" id="npPrevCatM">—</div>
          </div>
          <div class="np-serp" data-np-serp="article">
            <h4>内容页 · 搜索结果外观</h4>
            <input class="np-serp-in" id="npPrevArtTitle" value="文章标题示例" placeholder="示例文章标题">
            <input class="np-serp-in" id="npPrevArtIntro" value="这里放一段文章摘要，用来演示描述取法；留空则模拟正文截断的效果。" placeholder="示例文章摘要（留空则模拟正文截断）">
            <div class="np-serp-prev">
              <div class="np-serp-t" id="npPrevArtT">—</div>
              <div class="np-serp-u" id="npPrevArtU">—</div>
              <div class="np-serp-d" id="npPrevArtD">—</div>
            </div>
            <div class="np-serp-meta" id="npPrevArtM">—</div>
          </div>
          <div class="np-serp" data-np-serp="tag">
            <h4>标签页 · 搜索结果外观</h4>
            <input class="np-serp-in" id="npPrevTagName" value="标签名称示例" placeholder="示例标签名">
            <div class="np-serp-prev">
              <div class="np-serp-t" id="npPrevTagT">—</div>
              <div class="np-serp-u" id="npPrevTagU">—</div>
              <div class="np-serp-d" id="npPrevTagD">—</div>
            </div>
            <div class="np-serp-meta" id="npPrevTagM">—</div>
          </div>
          <div class="np-serp" data-np-serp="search">
            <h4>搜索页 · 搜索结果外观</h4>
            <input class="np-serp-in" id="npPrevSearchQ" value="关键词示例" placeholder="示例搜索词">
            <div class="np-serp-prev">
              <div class="np-serp-t" id="npPrevSearchT">—</div>
              <div class="np-serp-u" id="npPrevSearchU">—</div>
              <div class="np-serp-d" id="npPrevSearchD">—</div>
            </div>
            <div class="np-serp-meta" id="npPrevSearchM">—</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

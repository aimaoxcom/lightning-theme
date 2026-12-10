<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3><?php echo lightning_h($np['panes']['maint']['title']); ?></h3>
  <div class="np-desc"><?php echo lightning_h($np['panes']['maint']['desc']); ?></div>
  <div class="np-c">
<?php $blocks = $np['panes']['maint']['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    <div class="np-r">
      <div class="np-l">缓存占用</div>
      <div class="np-f">
        <table class="np-table np-il-d03123">
          <tr><th class="np-il-957822">类型</th><th class="np-il-c78f49">文件数</th><th class="np-il-ee0435">占用</th><th>说明</th></tr>
          <tr><td>文章封面</td><td id="npCsCoverN"><?php echo $np['cache']['cover']['n']; ?></td><td id="npCsCoverS"><?php echo lightning_h($np['cache']['cover']['size']); ?></td><td>正文首图裁成的文章页大图</td></tr>
          <tr><td>卡片缩略图</td><td id="npCsThumbN"><?php echo $np['cache']['thumb']['n']; ?></td><td id="npCsThumbS"><?php echo lightning_h($np['cache']['thumb']['size']); ?></td><td>列表、首页、相关文章的小图</td></tr>
          <tr><td>模板编译缓存</td><td id="npCsTplN"><?php echo $np['cache']['compiled']['n']; ?></td><td id="npCsTplS"><?php echo lightning_h($np['cache']['compiled']['size']); ?></td><td>模板编译结果，改动模板后可清理；清空后会立即自动重建，所以数量不会归零</td></tr>
        </table>
        <div class="rowline np-il-0b3064">
          <button type="button" class="np-btn" data-np-cache="cover">清封面缓存</button>
          <button type="button" class="np-btn" data-np-cache="thumb">清缩略图缓存</button>
          <button type="button" class="np-btn" data-np-cache="compiled">清模板编译缓存</button>
          <button type="button" class="np-btn danger" data-np-cache="all">全部清理</button>
          <span class="np-help np-il-1386d5" id="npCacheLog"></span>
        </div>
        <div class="np-help">清理不影响原图与文章内容，删掉的文件下次访问按需重新生成。换图后前台仍是旧封面、或调了缩略图尺寸感觉没生效时，点「清封面缓存」或「清缩略图缓存」即可。模板编译缓存清掉后会立即自动重建，前台不会中断。</div>
      </div>
    </div>
  </div>
</div>

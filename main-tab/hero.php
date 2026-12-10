<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3><?php echo lightning_h($np['panes']['hero']['title']); ?></h3>
  <div class="np-desc"><?php echo lightning_h($np['panes']['hero']['desc']); ?></div>
  <div class="np-c">
<?php $blocks = $np['panes']['hero']['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    <div class="np-r">
      <div class="np-l">幻灯图片（可上传 / 增删）</div>
      <div class="np-f">
        <div id="npSliderRows">
<?php foreach ($np['panes']['hero']['slider_rows'] as $s) { ?>
          <div class="np-rep np-slider-row">
            <div class="rowline">
              <span class="np-thumb" data-np-thumb="slider<?php echo $s['i']; ?>" data-bg="<?php echo $s['prev']; ?>"></span>
              <input type="text" name="np_slider_path[]" value="<?php echo lightning_h($s['path']); ?>" placeholder="图片地址（上传后自动填）" data-np-slider-path>
              <button type="button" class="np-btn" data-np-up="slider_new">上传</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <div class="rowline np-il-d43169">
              <input type="text" name="np_slider_title[]" value="<?php echo lightning_h($s['title']); ?>" placeholder="标题（留空不显示）">
              <input type="text" name="np_slider_link[]" value="<?php echo lightning_h($s['link']); ?>" placeholder="链接（留空回首页）">
            </div>
            <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="slider_new">
          </div>
<?php } ?>
          <button type="button" class="np-btn ghost" id="npAddSlide">+ 添加一张幻灯</button>
        </div>
        <div class="np-help">每行：图片 + 标题 + 点击链接；留空全部删除则自动抓取最新带封面文章。上传后自动写入该行图片地址。<br>图片建议 1600×840（约 1.9:1），主体居中、四周留 5–10% 余量；手机端左右会被裁，重点别放边上。</div>
      </div>
    </div>
  </div>
</div>

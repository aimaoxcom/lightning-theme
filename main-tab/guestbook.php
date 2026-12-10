<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3><?php echo lightning_h($np['panes']['guestbook']['title']); ?></h3>
  <div class="np-desc"><?php echo lightning_h($np['panes']['guestbook']['desc']); ?></div>
  <div class="np-c">
<?php if ($np['panes']['guestbook']['subs']) { ?>
    <div class="np-subs">
<?php foreach ($np['panes']['guestbook']['subs'] as $s) { ?>
      <button type="button" class="np-sub<?php if ($s['key'] == "base") { ?> is-on<?php } ?>" data-sub="<?php echo $s['key']; ?>"><?php echo $s['title']; ?><?php if ($s['key'] != "base") { ?><i class="np-subdot"></i><?php } ?></button>
<?php } ?>
    </div>
<?php foreach ($np['panes']['guestbook']['subs'] as $s) { ?>
    <div class="np-subpane<?php if ($s['key'] == "base") { ?> is-on<?php } ?>" data-sub="<?php echo $s['key']; ?>">
<?php if ($s['tip_show']) { ?>
      <div class="np-subtip"><b>默认已优化</b><span><?php echo lightning_h($s['tip']); ?></span></div>
<?php } ?>
<?php $blocks = $s['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
    </div>
<?php } ?>
<?php } else { ?>
<?php $blocks = $np['panes']['guestbook']['blocks']; ?>
<?php include __DIR__ . '/blocks.php'; ?>
<?php } ?>
  </div>
</div>

<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<?php foreach ($blocks as $b) { ?>
<?php if ($b['kind'] == "group") { ?>
    <div class="np-grp<?php echo $b['tone']; ?>"><div class="np-grp-h"><b><?php echo lightning_h($b['label']); ?></b><?php if ($b['help'] != "") { ?><span><?php echo lightning_h($b['help']); ?></span><?php } ?></div>
<?php foreach ($b['rows'] as $r) { ?>
<?php include __DIR__ . '/row.php'; ?>
<?php } ?>
    </div>
<?php } elseif ($b['kind'] == "row") { ?>
<?php $r = $b['row']; ?>
<?php include __DIR__ . '/row.php'; ?>
<?php } elseif ($b['kind'] == "adv_open") { ?>
    <details class="np-adv"><summary><span>进阶设置</span><span class="np-adv-n"><?php echo $b['n']; ?> 项</span><span class="np-adv-hint">点开可调</span></summary>
<?php } elseif ($b['kind'] == "adv_close") { ?>
    </details>
<?php } ?>
<?php } ?>

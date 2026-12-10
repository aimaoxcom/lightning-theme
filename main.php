<?php

/**
 * 闪电 Lightning 主题设置（集成在 Z-Blog 后台框架内）
 *
 * 本文件只做四件事：取配置、跑保存 / AJAX、准备数据、按页签引入 main-tab/[baz].php 拼出整页。
 * 表单控件与页面结构都在 main-tab/ 下，HTML 一律写在 PHP 代码块之外，不用 echo 拼字符串。
 */

require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_base.php';
require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_admin.php';
$zbp->Load();

if (!$zbp->CheckRights('root')) {
    $zbp->ShowError(6);
    die();
}

require_once dirname(__FILE__) . '/functions/settings.php';

$cfg = $zbp->Config('Lightning');
lightning_logo_migrate();
$def = lightning_defaults();
$msg = '';
$version = isset($zbp->themeinfo['version']) ? $zbp->themeinfo['version'] : '1.3.0';
$theme_url = lightning_site_host() . 'zb_users/theme/' . $zbp->theme . '/';

/* 图片上传 / 删除、站点地图、推送等接口；保存逻辑（含 PRG） */
require_once dirname(__FILE__) . '/functions/settings-ajax.php';
require_once dirname(__FILE__) . '/functions/settings-save.php';

/* 页签与字段定义 */
require_once dirname(__FILE__) . '/functions/settings-fields.php';

$np = lightning_admin_view(array(
    'tabs' => $tabs,
    'tab_keys' => $tab_keys,
    'tab_names' => $tab_names,
    'version' => $version,
    'msg' => $msg,
    'cfg' => $cfg,
    'def' => $def,
    'theme_url' => $theme_url,
));
$np['theme_url'] = $theme_url;
$np['js_cfg'] = json_encode(lightning_admin_js_cfg($np, $cfg, $def), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$np['version'] = $version;

$blogtitle = '闪电主题设置';
$action = 'ThemeMng';
require ZBP_PATH . 'zb_system/admin/admin_header.php';
require ZBP_PATH . 'zb_system/admin/admin_top.php';
?>
<link rel="stylesheet" href="<?php echo lightning_h($np['theme_url']); ?>style/admin.css?v=<?php echo lightning_h($np['version']); ?>">
<div class="np-brandbar">
  <span class="np-bl"><svg viewBox="0 0 24 24"><path d="M13.2 2 4.8 13.2h5.1L9.6 22l9-12h-5.4L13.2 2z"/></svg></span>
  <span class="np-bn">闪电 Lightning</span>
  <span class="np-bv">v<?php echo lightning_h($np['version']); ?></span>
  <span class="np-bd">主题设置 · 前台内容与此处同步</span>
</div>
<div class="np-shell">
<form class="np-set" id="npForm" method="post" action="main.php" enctype="multipart/form-data">
<input type="hidden" name="csrfToken" value="<?php echo $np['csrf']; ?>">
<input type="hidden" name="np_save" value="1">
<?php if ($np['msg'] != '') { ?>
<div class="np-note ok"><?php echo lightning_h($np['msg']); ?></div>
<?php } ?>
<div class="content-box np-cbox">
  <ul class="content-box-tabs np-tabbar">
<?php foreach ($np['nav'] as $n) { ?>
    <li><a href="#tab-<?php echo $n['key']; ?>" class="<?php echo $n['cls']; ?>" data-tab="tab-<?php echo $n['key']; ?>"><?php echo $n['title']; ?></a></li>
<?php } ?>
  </ul>
  <div class="np-tbsearch">
    <input id="npSetSearch" type="search" placeholder="搜索设置项…" autocomplete="off">
    <span id="npSearchEmpty" class="np-tb-empty" hidden>没有匹配项</span>
  </div>
  <div class="content-box-content np-tabbody">
    <div class="tab-content current default-tab" id="tab-overview">
<?php include __DIR__ . '/main-tab/overview.php'; ?>
    </div>
    <div class="tab-content" id="tab-basic">
<?php include __DIR__ . '/main-tab/basic.php'; ?>
    </div>
    <div class="tab-content" id="tab-hero">
<?php include __DIR__ . '/main-tab/hero.php'; ?>
    </div>
    <div class="tab-content" id="tab-home">
<?php include __DIR__ . '/main-tab/home.php'; ?>
    </div>
    <div class="tab-content" id="tab-cards">
<?php include __DIR__ . '/main-tab/cards.php'; ?>
    </div>
    <div class="tab-content" id="tab-list">
<?php include __DIR__ . '/main-tab/list.php'; ?>
    </div>
    <div class="tab-content" id="tab-content">
<?php include __DIR__ . '/main-tab/content.php'; ?>
    </div>
    <div class="tab-content" id="tab-tags">
<?php include __DIR__ . '/main-tab/tags.php'; ?>
    </div>
    <div class="tab-content" id="tab-guestbook">
<?php include __DIR__ . '/main-tab/guestbook.php'; ?>
    </div>
    <div class="tab-content" id="tab-friends">
<?php include __DIR__ . '/main-tab/friends.php'; ?>
    </div>
    <div class="tab-content" id="tab-seo">
<?php include __DIR__ . '/main-tab/seo.php'; ?>
    </div>
    <div class="tab-content" id="tab-ads">
<?php include __DIR__ . '/main-tab/ads.php'; ?>
    </div>
    <div class="tab-content" id="tab-sitemap">
<?php include __DIR__ . '/main-tab/sitemap.php'; ?>
    </div>
    <div class="tab-content" id="tab-maint">
<?php include __DIR__ . '/main-tab/maint.php'; ?>
    </div>
  </div>
</div>
<div class="np-savebar">
  <button type="submit" class="np-btn solid np-il-f086a2">保存设置</button>
  <span class="np-verline">图片上传 / 删除、站点地图生成即时生效；其余改动保存后前台刷新可见。</span>
</div>
</form>
</div>
<script>
window.NP_CFG = <?php echo $np['js_cfg']; ?>;
</script>
<script src="<?php echo lightning_h($np['theme_url']); ?>script/admin.js?v=<?php echo lightning_h($np['version']); ?>"></script>

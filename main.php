<?php
/**
 * 闪电 Lightning 主题设置（集成在 Z-Blog 后台框架内）
 * 入口：后台左侧「闪电主题设置」 / 主题管理页 SubMenu
 */
require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_base.php';
require_once dirname(__FILE__) . '/../../../zb_system/function/c_system_admin.php';
$zbp->Load();

if (!$zbp->CheckRights('root')) {
    $zbp->ShowError(6);
    die();
}

$cfg = $zbp->Config('Lightning');
lightning_logo_migrate();
$def = lightning_defaults();
$msg = '';
$version = isset($zbp->themeinfo['version']) ? $zbp->themeinfo['version'] : '1.3.0';
$theme_dir = dirname(__FILE__);
$theme_url = lightning_site_host() . 'zb_users/theme/' . $zbp->theme . '/';

function lightning_h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function lightning_v($cfg, $def, $k)
{
    if (isset($cfg->$k) && $cfg->$k !== '') {
        return (string) $cfg->$k;
    }
    return isset($def[$k]) ? (string) $def[$k] : '';
}

/** 小图文封面在后台的缩略预览地址（相对路径 / upload / 主题内文件都能预览） */
function lightning_sub_prev_url($p, $theme_url)
{
    $p = trim((string) $p);
    if ($p === '') {
        return '';
    }
    if (strpos($p, '//') === 0) {
        return 'http:' . $p;
    }
    if (strpos($p, 'http') === 0) {
        return $p;
    }
    if (strpos($p, '/zb_users/') === 0 || strpos($p, 'zb_users/') === 0) {
        return lightning_site_host() . ltrim($p, '/');
    }
    return $theme_url . ltrim(lightning_webp_swap($p), '/');
}

/* 后台页共用的小片段模板：统一 nowdoc + 填充，避免零散 echo 拼接 */
$np_t_msg_ok = <<<'HTML'
<div class="np-note ok">{msg}</div>
HTML;
$np_t_div_end = <<<'HTML'
</div>
HTML;
$np_t_details_end = <<<'HTML'
</details>
HTML;
$np_t_option = <<<'HTML'
<option value="{v}"{sel}>{label}</option>
HTML;
$np_t_grp_head = <<<'HTML'
<div class="np-grp{tone}"><div class="np-grp-h"><b>{label}</b>{help}</div>
HTML;
$np_t_grp_help = <<<'HTML'
<span>{help}</span>
HTML;
$np_t_subs_box = <<<'HTML'
<div class="np-subs">{items}</div>
HTML;
$np_t_sub_btn = <<<'HTML'
<button type="button" class="np-sub{on}" data-sub="{key}">{title}{dot}</button>
HTML;
$np_t_subpane = <<<'HTML'
<div class="np-subpane{on}" data-sub="{sub}">
HTML;
$np_t_subtip = <<<'HTML'
<div class="np-subtip"><b>默认已优化</b><span>{tip}</span></div>
HTML;
$np_t_adv_open = <<<'HTML'
<details class="np-adv"><summary><span>进阶设置</span><span class="np-adv-n">{n} 项</span><span class="np-adv-hint">点开可调</span></summary>
HTML;
$np_t_sm_entry = <<<'HTML'
<div><b>入口</b> <a href="{u}" target="_blank">{u}</a> <button type="button" class="np-copy" data-copy="{u}">复制</button></div>
HTML;
$np_t_sm_shard = <<<'HTML'
<div><a href="{u}" target="_blank">{u}</a> <button type="button" class="np-copy" data-copy="{u}">复制</button></div>
HTML;
$np_t_sm_note = <<<'HTML'
<div class="np-note">还没有生成过站点地图</div>
HTML;
$np_t_ad_demo = <<<'HTML'
<div class="np-il-87f40b"><span class="np-il-dbe070">{name} · {size}</span><span class="np-il-04b6ab">占位示例，可直接替换为真实广告代码</span></div>
HTML;

/* ---------------- 图片上传 / 删除 / 站点地图（AJAX） ---------------- */

/* 页签定义、回显数据、AJAX 接口分文件放在 main-tab/ 下，include 后共享本文件作用域 */
require_once dirname(__FILE__) . '/main-tab/ajax.php';
require_once dirname(__FILE__) . '/main-tab/save.php';
require_once dirname(__FILE__) . '/main-tab/tabs.php';
require_once dirname(__FILE__) . '/main-tab/rows.php';

$blogtitle = '闪电主题设置';
$action = 'ThemeMng';
require ZBP_PATH . 'zb_system/admin/admin_header.php';
require ZBP_PATH . 'zb_system/admin/admin_top.php';

/* 三块输出片段：样式 / 页面主体 / 页内脚本，仍在 PHP 模式下 require，片段各自处理 HTML 与 PHP 切换 */
require dirname(__FILE__) . '/main-tab/style.php';
require dirname(__FILE__) . '/main-tab/body.php';
require dirname(__FILE__) . '/main-tab/foot-js.php';

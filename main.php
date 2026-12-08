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
if (isset($_POST['np_ajax']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    if (!$zbp->VerifyCSRFToken(isset($_POST['csrfToken']) ? (string) $_POST['csrfToken'] : '')) {
        echo json_encode(array('ok' => 0, 'msg' => 'token 校验失败，请刷新页面重试'));
        exit;
    }
    $act = (string) $_POST['np_ajax'];
    if ($act === 'upload') {
        $field = isset($_POST['np_field']) ? preg_replace('/[^a-z0-9_]/i', '', $_POST['np_field']) : '';
        if ($field === '' || empty($_FILES['file'])) {
            echo json_encode(array('ok' => 0, 'msg' => '没有收到文件'));
            exit;
        }
        $f = $_FILES['file'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(array('ok' => 0, 'msg' => '上传失败（错误码 ' . (int) $f['error'] . '）'));
            exit;
        }
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'svg'), true)) {
            echo json_encode(array('ok' => 0, 'msg' => '只支持 jpg / png / gif / webp / ico / svg'));
            exit;
        }
        if ($f['size'] > 5 * 1024 * 1024) {
            echo json_encode(array('ok' => 0, 'msg' => '文件超过 5MB'));
            exit;
        }
        $dir = $theme_dir . '/img/custom';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $name = $field . '-' . date('YmdHis') . '-' . mt_rand(1000, 9999) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
            echo json_encode(array('ok' => 0, 'msg' => '写入失败，请检查 img/custom 目录权限'));
            exit;
        }
        @chmod($dir . '/' . $name, 0644);
        $rel = 'img/custom/' . $name;
        if ($field === 'slider_new') {
            echo json_encode(array('ok' => 1, 'path' => $rel, 'url' => $theme_url . $rel));
        } else {
            $cfg->$field = $rel;
            $zbp->SaveConfig('Lightning');
            echo json_encode(array('ok' => 1, 'path' => $rel, 'url' => $theme_url . $rel));
        }
        exit;
    }
    if ($act === 'upload64') {
        $field = isset($_POST['np_field']) ? preg_replace('/[^a-z0-9_]/i', '', $_POST['np_field']) : '';
        $data = isset($_POST['data']) ? (string) $_POST['data'] : '';
        $ext = isset($_POST['ext']) ? strtolower(preg_replace('/[^a-z0-9]/i', '', $_POST['ext'])) : '';
        if ($field === '' || $data === '' || $ext === '') {
            echo json_encode(array('ok' => 0, 'msg' => '没有收到图片数据'));
            exit;
        }
        if (!in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'svg'), true)) {
            echo json_encode(array('ok' => 0, 'msg' => '只支持 jpg / png / gif / webp / ico / svg'));
            exit;
        }
        $raw = base64_decode(preg_replace('#^data:[^;]+;base64,#', '', $data), true);
        if ($raw === false || strlen($raw) === 0) {
            echo json_encode(array('ok' => 0, 'msg' => '图片数据解析失败'));
            exit;
        }
        if (strlen($raw) > 5 * 1024 * 1024) {
            echo json_encode(array('ok' => 0, 'msg' => '文件超过 5MB'));
            exit;
        }
        $dir = $theme_dir . '/img/custom';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $name = $field . '-' . date('YmdHis') . '-' . mt_rand(1000, 9999) . '.' . $ext;
        if (@file_put_contents($dir . '/' . $name, $raw) === false) {
            echo json_encode(array('ok' => 0, 'msg' => '写入失败，请检查 img/custom 目录权限'));
            exit;
        }
        @chmod($dir . '/' . $name, 0644);
        $rel = 'img/custom/' . $name;
        if (!in_array($field, array('slider_new', 'sub_new', 'logo_new'), true)) {
            $cfg->$field = $rel;
            $zbp->SaveConfig('Lightning');
        }
        echo json_encode(array('ok' => 1, 'path' => $rel, 'url' => $theme_url . $rel));
        exit;
    }
    if ($act === 'delete') {
        $field = isset($_POST['np_field']) ? preg_replace('/[^a-z0-9_]/i', '', $_POST['np_field']) : '';
        $cur = isset($cfg->$field) ? (string) $cfg->$field : '';
        if (strpos($cur, 'img/custom/') !== false) {
            $abs = $theme_dir . '/' . $cur;
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
        $cfg->$field = '';
        $zbp->SaveConfig('Lightning');
        echo json_encode(array('ok' => 1));
        exit;
    }
    if ($act === 'deletefile') {
        $p = isset($_POST['path']) ? (string) $_POST['path'] : '';
        $ok = 0;
        if (strpos($p, 'img/custom/') !== false && strpos($p, '..') === false) {
            $abs = $theme_dir . '/' . ltrim($p, '/');
            if (is_file($abs)) {
                @unlink($abs);
            }
            // 同步清理配置里引用此文件的幻灯行
            $lines = array();
            foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('slider_images')) as $line) {
                if (strpos($line, $p) === false && trim($line) !== '') {
                    $lines[] = $line;
                }
            }
            $cfg->slider_images = implode("\n", $lines);
            $zbp->SaveConfig('Lightning');
            $ok = 1;
        }
        echo json_encode(array('ok' => $ok));
        exit;
    }
    if ($act === 'sitemap') {
        $span = isset($_POST['span']) ? (string) $_POST['span'] : 'all';
        if (!in_array($span, array('day', 'week', 'month', 'all'), true)) {
            $span = 'all';
        }
        $files = lightning_sitemap_build($span);
        $robots = lightning_robots_sync();
        $cfg->sm_span = $span;
        $zbp->SaveConfig('Lightning');
        echo json_encode(array('ok' => 1, 'files' => $files, 'robots' => $robots));
        exit;
    }
    if ($act === 'cachestat' || $act === 'cacheclear') {
        $type = isset($_POST['type']) ? (string) $_POST['type'] : 'all';
        $types = $type === 'all' ? array('cover', 'thumb', 'compiled') : array($type);
        $deleted = 0;
        $need_build = false;
        $rebuilt = 0;
        if ($act === 'cacheclear') {
            foreach ($types as $t) {
                if (!in_array($t, array('cover', 'thumb', 'compiled'), true)) {
                    continue;
                }
                $deleted += lightning_cache_clear(lightning_cache_dir($t));
                if ($t === 'compiled') {
                    $need_build = true;
                }
            }
            // 编译缓存删掉后 Z-Blog 不会自动重建，前台会报「编译文件不存在」，这里立刻重建
            if ($need_build) {
                $zbp->BuildTemplate();
                $after = lightning_cache_stat(lightning_cache_dir('compiled'));
                $rebuilt = (int) $after['n'];
            }
        }
        $stat = array();
        foreach (array('cover', 'thumb', 'compiled') as $t) {
            $stat[$t] = lightning_cache_stat(lightning_cache_dir($t));
        }
        echo json_encode(array('ok' => 1, 'deleted' => $deleted, 'rebuilt' => $rebuilt, 'stat' => $stat));
        exit;
    }
    if ($act === 'pushurls') {
        echo json_encode(array('ok' => 1, 'text' => lightning_push_urls(500)));
        exit;
    }
    if ($act === 'pushrun') {
        $tk = isset($_POST['token']) ? trim((string) $_POST['token']) : '';
        if ($tk === '') {
            $tk = (string) lightning_get('baidu_token');
        }
        echo json_encode(lightning_baidu_push($tk, lightning_site_host(), 100));
        exit;
    }
    if ($act === 'tagaudit') {
        echo json_encode(array('ok' => 1, 'audit' => lightning_tags_audit()));
        exit;
    }
    if ($act === 'tagpurge') {
        $confirm = isset($_POST['confirm']) ? trim((string) $_POST['confirm']) : '';
        if ($confirm !== '删除后无法恢复') {
            echo json_encode(array('ok' => 0, 'msg' => '未输入确认语句「删除后无法恢复」，已拒绝执行'));
            exit;
        }
        $modes = array_values(array_intersect(
            explode(',', isset($_POST['modes']) ? (string) $_POST['modes'] : ''),
            array('zero', 'solo', 'garbled')
        ));
        if (!$modes) {
            echo json_encode(array('ok' => 0, 'msg' => '没有指定要清理的项目'));
            exit;
        }
        @set_time_limit(180);
        $rs = lightning_tags_clean_batch($modes, 300);
        echo json_encode(array('ok' => 1, 'deleted' => $rs['deleted'], 'left' => $rs['left']));
        exit;
    }
    if ($act === 'pageseed') {
        $created = array();
        $exists = array();
        $urls = array();
        foreach (lightning_footer_page_defs() as $nm => $al) {
            $pg = lightning_footer_find_page($al, $nm);
            if ($pg) {
                $exists[] = $nm;
                $urls[$nm] = $pg->Url;
                continue;
            }
            $p = new Post();
            $p->Type = 1;
            $p->Title = $nm;
            $p->Alias = $al;
            $p->Content = lightning_footer_page_seed($nm);
            $p->Template = 'pageinfo';
            $p->Status = 0;
            $p->AuthorID = $zbp->user->ID;
            $p->Save();
            $created[] = $nm;
            $urls[$nm] = $p->Url;
        }
        echo json_encode(array('ok' => 1, 'created' => $created, 'exists' => $exists, 'urls' => $urls));
        exit;
    }
    if ($act === 'seedintro') {
        @set_time_limit(180);
        $sql = 'SELECT log_ID, log_Content FROM ' . $GLOBALS['table']['Post'] . " WHERE log_Type = 0 AND (log_Intro = '' OR log_Intro IS NULL) ORDER BY log_ID ASC LIMIT 300";
        $rows = $zbp->db->Query($sql);
        $len = (int) lightning_get('intro_auto_len');
        if ($len <= 0) {
            $len = 120;
        }
        $done = 0;
        $skip = 0;
        foreach ((array) $rows as $r) {
            $id = (int) $r['log_ID'];
            $txt = lightning_text_excerpt((string) $r['log_Content'], $len);
            if ($txt === '') {
                $skip++;
                continue;
            }
            $art = $zbp->GetPostByID($id);
            if (!is_object($art)) {
                $skip++;
                continue;
            }
            $art->Intro = $txt;
            $art->Save();
            $done++;
        }
        $left = 0;
        $q = $zbp->db->Query('SELECT COUNT(*) AS c FROM ' . $GLOBALS['table']['Post'] . " WHERE log_Type = 0 AND (log_Intro = '' OR log_Intro IS NULL)");
        if (!empty($q) && isset($q[0]['c'])) {
            $left = (int) $q[0]['c'];
        }
        echo json_encode(array('ok' => 1, 'done' => $done, 'skip' => $skip, 'left' => $left));
        exit;
    }
    echo json_encode(array('ok' => 0, 'msg' => '未知操作'));
    exit;
}

/* ---------------- 保存设置 ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['np_save'])) {
    if (!$zbp->VerifyCSRFToken(isset($_POST['csrfToken']) ? (string) $_POST['csrfToken'] : '')) {
        $zbp->ShowError(6);
        die();
    }
    foreach ($def as $k => $v) {
        // 只更新本次表单真正提交过的字段，避免局部提交把其它配置清成 0
        if (array_key_exists('np_' . $k, $_POST)) {
            $cfg->$k = trim((string) $_POST['np_' . $k]);
        }
    }
    $sh_site = trim((string) $cfg->site_host);
    if ($sh_site === '' && !empty($_SERVER['HTTP_HOST'])) {
        $cfg->site_host = 'http://' . $_SERVER['HTTP_HOST'] . '/';
    } elseif ($sh_site !== '' && $sh_site !== '0' && !preg_match('#^https?://#i', $sh_site)) {
        // 只填了域名（如 aimaox.com）：补协议与结尾斜杠，否则生成结果会回落旧地址
        $cfg->site_host = 'https://' . rtrim(ltrim($sh_site, '/'), '/') . '/';
    }
    // 友情链接：多行输入转成「名称|链接」
    if (isset($_POST['np_fl_name']) && is_array($_POST['np_fl_name'])) {
        $lines = array();
        foreach ($_POST['np_fl_name'] as $i => $nm) {
            $nm = trim((string) $nm);
            $lk = isset($_POST['np_fl_link'][$i]) ? trim((string) $_POST['np_fl_link'][$i]) : '';
            if ($nm !== '' && $lk !== '') {
                $lines[] = $nm . '|' . $lk;
            }
        }
        $cfg->friend_links = implode("\n", $lines);
    }
    // 页脚链接行：逐行「名称|链接」；全部删除时存「-」表示不显示
    if (!empty($_POST['np_foot_has'])) {
        $lines = array();
        if (isset($_POST['np_foot_name']) && is_array($_POST['np_foot_name'])) {
            foreach ($_POST['np_foot_name'] as $i => $nm) {
                $nm = trim((string) $nm);
                $lk = isset($_POST['np_foot_url'][$i]) ? trim((string) $_POST['np_foot_url'][$i]) : '';
                if ($nm !== '') {
                    $lines[] = $nm . '|' . $lk;
                }
            }
        }
        $cfg->footer_links = $lines ? implode("\n", $lines) : '-';
    }
    // 页脚 LOGO 列表：逐行「图片|名称|链接」；保存后清理不再引用的图片文件
    if (!empty($_POST['np_flogo_has'])) {
        $old_logos = (string) $cfg->foot_logos;
        $lines = array();
        if (isset($_POST['np_flogo_img']) && is_array($_POST['np_flogo_img'])) {
            foreach ($_POST['np_flogo_img'] as $i => $img) {
                $img = trim((string) $img);
                $nm = isset($_POST['np_flogo_name'][$i]) ? trim((string) $_POST['np_flogo_name'][$i]) : '';
                $lk = isset($_POST['np_flogo_url'][$i]) ? trim((string) $_POST['np_flogo_url'][$i]) : '';
                if ($img === '' && $nm === '' && $lk === '') {
                    continue;
                }
                $lines[] = $img . '|' . $nm . '|' . $lk;
            }
        }
        $cfg->foot_logos = implode("\n", $lines);
        lightning_logo_gc($old_logos, (string) $cfg->foot_logos);
    }
    // 小图文指定文章或页面：逐行网址（最多两条），可追加「|图片地址」自定封面
    if (!empty($_POST['np_sub_has'])) {
        $lines = array();
        if (isset($_POST['np_sub_url']) && is_array($_POST['np_sub_url'])) {
            foreach ($_POST['np_sub_url'] as $i => $one) {
                $one = trim((string) $one);
                $pic = isset($_POST['np_sub_img'][$i]) ? trim((string) $_POST['np_sub_img'][$i]) : '';
                if ($one === '' && $pic === '') {
                    continue;
                }
                $lines[] = $pic !== '' ? $one . '|' . $pic : $one;
            }
        }
        $cfg->sub_urls = implode("\n", array_slice($lines, 0, 2));
    }
    // 热点列表指定文章：逐行网址，最多 20 条
    if (!empty($_POST['np_hot_has'])) {
        $lines = array();
        if (isset($_POST['np_hot_url']) && is_array($_POST['np_hot_url'])) {
            foreach ($_POST['np_hot_url'] as $one) {
                $one = trim((string) $one);
                if ($one !== '') {
                    $lines[] = $one;
                }
            }
        }
        $cfg->hot_list_urls = implode("\n", array_slice($lines, 0, 20));
    }
    // 今日速览手选文章：逐行网址，最多 9 条
    if (!empty($_POST['np_today_has'])) {
        $lines = array();
        if (isset($_POST['np_today_url']) && is_array($_POST['np_today_url'])) {
            foreach ($_POST['np_today_url'] as $one) {
                $one = trim((string) $one);
                if ($one !== '') {
                    $lines[] = $one;
                }
            }
        }
        $cfg->today_urls = implode("\n", array_slice($lines, 0, 9));
    }
    // 精选卡片：逐行文章或页面网址，最多 8 条
    if (!empty($_POST['np_pick_has'])) {
        $lines = array();
        if (isset($_POST['np_pick_url']) && is_array($_POST['np_pick_url'])) {
            foreach ($_POST['np_pick_url'] as $one) {
                $one = trim((string) $one);
                if ($one !== '') {
                    $lines[] = $one;
                }
            }
        }
        $cfg->picks_urls = implode("\n", array_slice($lines, 0, 8));
    }
    // 首页栏目区块：逐行「分类ID|自定义标题」，顺序即前台顺序；全部删除存「-」
    if (!empty($_POST['np_cat_has'])) {
        $lines = array();
        if (isset($_POST['np_cat_id']) && is_array($_POST['np_cat_id'])) {
            foreach ($_POST['np_cat_id'] as $i => $cid) {
                $cid = (int) $cid;
                $ttl = isset($_POST['np_cat_title'][$i]) ? trim((string) $_POST['np_cat_title'][$i]) : '';
                if ($cid > 0) {
                    $lines[] = $cid . '|' . $ttl;
                }
            }
        }
        $cfg->cat_list = $lines ? implode("\n", $lines) : '-';
    }
    // 幻灯：逐行「图片|标题|链接」
    if (isset($_POST['np_slider_path']) && is_array($_POST['np_slider_path'])) {
        $lines = array();
        foreach ($_POST['np_slider_path'] as $i => $p) {
            $p = trim((string) $p);
            $t = isset($_POST['np_slider_title'][$i]) ? trim((string) $_POST['np_slider_title'][$i]) : '';
            $l = isset($_POST['np_slider_link'][$i]) ? trim((string) $_POST['np_slider_link'][$i]) : '';
            if ($p !== '') {
                $lines[] = $p . '|' . $t . '|' . $l;
            }
        }
        $cfg->slider_images = implode("\n", $lines);
    }
    // 大卡自定义：逐行「区块|文章ID|封面|标题|链接」，全空的行丢弃
    if (isset($_POST['np_lead_zone']) && is_array($_POST['np_lead_zone'])) {
        $lines = array();
        foreach ($_POST['np_lead_zone'] as $i => $zone) {
            $zone = trim((string) $zone);
            if ($zone === '') {
                continue;
            }
            $aid = isset($_POST['np_lead_aid'][$i]) ? (int) $_POST['np_lead_aid'][$i] : 0;
            $cover = isset($_POST['np_lead_cover'][$i]) ? trim((string) $_POST['np_lead_cover'][$i]) : '';
            $ttl = isset($_POST['np_lead_title'][$i]) ? trim((string) $_POST['np_lead_title'][$i]) : '';
            $lk = isset($_POST['np_lead_url'][$i]) ? trim((string) $_POST['np_lead_url'][$i]) : '';
            if ($aid <= 0 && $cover === '' && $ttl === '' && $lk === '') {
                continue;
            }
            $lines[] = $zone . '|' . $aid . '|' . $cover . '|' . $ttl . '|' . $lk;
        }
        $cfg->lead_custom = implode("\n", $lines);
    }
    $zbp->SaveConfig('Lightning');
    // 固定内容（友链等）在建模板时注入，配置变了必须重建模板，前台才会跟着变
    $zbp->BuildTemplate();
    // 保存后按设置决定是否顺带清图片缓存（换图、改尺寸后不必手动点清理）
    if (isset($cfg->cache_flush_on_save) && (string) $cfg->cache_flush_on_save === '1') {
        lightning_cache_clear_images();
    }
    // 保存后重定向（PRG），避免刷新页面重复提交
    $zbp->SetHint('good', '设置已保存，前台刷新即可看到效果。');
    /* 本主题的站点地址只影响 sitemap 与 robots；后台上传图片的地址由系统站点地址决定。
       两边不一致时（尤其系统里还是裸 IP）前台所有上传图片都会裂掉，这里只提醒、不动系统设置。 */
    $sys_host = trim((string) $zbp->Config('system')->ZC_BLOG_HOST);
    $own_host = trim((string) $cfg->site_host);
    if ($sys_host !== '' && $own_host !== '' && $own_host !== '0'
        && strcasecmp(rtrim($sys_host, '/'), rtrim($own_host, '/')) !== 0) {
        $zbp->SetHint('bad', '提醒：系统「站点地址」仍是 ' . $sys_host
            . '，后台上传的图片会按它生成，主题这里的站点地址只影响 sitemap 与 robots。'
            . '建议到「设置 → 网站设置」把站点地址改成同一个域名。');
    }
    Redirect('./main.php');
    die();
}

/* ---------------- 设置项定义 ---------------- */
$tabs = array(
    'basic' => array(
        'title' => '基础设置',
        'desc' => '站点最基础的几件事都收在这里：顶栏的标识与入口、右下角的悬浮按钮、底部页脚。',
        'fields' => array(
            '_basic_g1' => array('t' => 'group_begin', 'label' => '站点标识', 'help' => '顶栏左上角的 LOGO 文字、LOGO 图片，以及浏览器标签页上的小图标。', 'tone' => 'orange'),
            'logo_text' => array('t' => 'text', 'label' => '品牌文字', 'help' => 'LOGO 旁的文字，默认「闪电」；留空回退站点名'),
            'logo_img' => array('t' => 'image', 'label' => 'LOGO 图片', 'help' => '上传后替代左侧 SVG 闪电方块；建议 PNG 透明底，高度 36~48px'),
            'favicon' => array('t' => 'image', 'label' => 'Favicon', 'help' => '浏览器标签小图标，建议 32×32 或 64×64 的 png / ico'),
            '_basic_g2' => array('t' => 'group_end'),
            '_basic_gf1' => array('t' => 'group_begin', 'label' => '页脚 LOGO', 'help' => '页脚左侧的 LOGO 区。第一行是本站，它的名称会以品牌大字显示在图右边；后面的行用来放友情站点的 LOGO。', 'tone' => 'green'),
            'foot_brand' => array('t' => 'switch', 'label' => '页脚显示 LOGO 区', 'help' => '关闭后整块不显示，页脚回到居中布局'),
            'foot_logos' => array('t' => 'logorows', 'label' => 'LOGO 列表', 'help' => '每行一个：点左侧小图上传/更换，可填名称与链接（留空则回首页）。第一行是本站（大图 + 名称作品牌文字），其余在它下面一行一个上下排列，名称显示在各自 LOGO 右侧'),
            '_basic_gf2' => array('t' => 'group_end'),
            '_basic_g3' => array('t' => 'group_begin', 'label' => '搜索框', 'help' => '顶栏搜索框里那行灰色提示字。', 'tone' => 'blue'),
            'search_ph' => array('t' => 'text', 'label' => '搜索提示语', 'help' => '搜索框灰色占位文字'),
            '_basic_g4' => array('t' => 'group_end'),
            '_basic_g5' => array('t' => 'group_begin', 'label' => '登录 / 注册', 'help' => '顶栏右侧的会员入口；没接会员插件可以整块关掉。', 'tone' => 'green'),
            'auth_on' => array('t' => 'switch', 'label' => '显示登录 / 注册', 'help' => '关闭后顶栏右侧不显示会员入口'),
            'login_text' => array('t' => 'text', 'label' => '登录文字', 'help' => '按钮文案'),
            'login_url' => array('t' => 'text', 'label' => '登录链接', 'help' => '默认 zb_system/login.php，接会员插件后改这里'),
            'reg_text' => array('t' => 'text', 'label' => '注册文字', 'help' => '按钮文案'),
            'reg_url' => array('t' => 'text', 'label' => '注册链接', 'help' => '默认同登录页，接会员插件后改成注册地址'),
            '_basic_g6' => array('t' => 'group_end'),
            '_basic_g7' => array('t' => 'group_begin', 'label' => '夜间模式', 'help' => '右下角那个月亮/太阳按钮，以及访客第一次进来看到哪种模式。', 'tone' => 'purple'),
            'dark_enable' => array('t' => 'switch', 'label' => '显示白天/黑夜按钮', 'help' => '与火箭回到顶部放同一悬浮组，右侧固定'),
            'dark_default' => array('t' => 'select', 'label' => '默认显示模式', 'help' => '访客首次访问看到的模式；已手动切换过的访客按自己的选择', 'options' => array('0' => '白天（默认）', '1' => '夜间')),
            '_basic_g8' => array('t' => 'group_end'),
            '_basic_g9' => array('t' => 'group_begin', 'label' => '回到顶部与留言按钮', 'help' => '悬浮组里另外两个按钮：回到顶部、去留言本。', 'tone' => 'green'),
            'backtop_style' => array('t' => 'select', 'label' => '回到顶部样式', 'help' => '火箭（带升空动画）或普通箭头', 'options' => array('rocket' => '火箭', 'arrow' => '箭头')),
            'backtop_down' => array('t' => 'switch', 'label' => '悬浮按钮能上能下', 'help' => '滚动过半时箭头朝下、点一下去页面底部；到底后自动变回朝上。长文页面很顺手'),
            'dock_chat' => array('t' => 'switch', 'label' => '显示「去留言本」按钮', 'help' => '悬浮组里加一个聊天气泡，直达留言本；找不到留言本页面时自动不显示'),
            'dock_chat_url' => array('t' => 'text', 'label' => '留言本地址', 'help' => '留空自动找模板为「留言本」的页面；填了就固定跳这里，可填 /guestbook.html 这类相对地址'),
            '_basic_g10' => array('t' => 'group_end'),
            '_basic_g11' => array('t' => 'group_begin', 'label' => '底部链接行', 'help' => '页脚第一行那些用竖线隔开的链接，一行一条；全部删除则不显示这一行。', 'tone' => 'blue'),
            'footer_links' => array('t' => 'links', 'label' => '链接文字与地址', 'help' => '一行一条：名称 + 网址。网址留空只显示文字；全部删除则不显示链接行。'),
            '_basic_g12' => array('t' => 'group_end'),
            '_basic_pages' => array('t' => 'pages', 'label' => '三个信息页', 'help' => '一键生成「关于我们 / 联系我们 / 免责声明」，使用主题内置「信息单页」模板；只补缺、不覆盖已有文案。生成后复制链接，粘到上面的链接行即可。', 'tone' => 'blue'),
            '_basic_g13' => array('t' => 'group_begin', 'label' => '备案与版权', 'help' => '最底栏那一行：版权、联系方式、备案号、Z-Blog 版权。', 'tone' => 'gray'),
            'icp' => array('t' => 'text', 'label' => '备案号', 'help' => '例：鄂ICP备xxxxxxxx号，自动链接到工信部备案；留空不显示'),
            'copyright' => array('t' => 'text', 'label' => '版权信息', 'help' => '最底栏第一项。例：© 2026 闪电博客 保留所有权利；留空自动输出「© 当前年份 站点名 保留所有权利」'),
            'foot_contact' => array('t' => 'text', 'label' => '联系方式', 'help' => '最底栏第二项，前台直接显示填写的内容（不再加「联系方式：」字样），可填邮箱、QQ、微信号、TG 等；留空不显示'),
            'foot_power' => array('t' => 'switch', 'label' => 'Z-Blog 版权', 'help' => '最底栏输出「Powered By Z-BlogPHP…」并链接官网。希望各位站长保留，也算是对 Z-Blog 的一份支持'),
            '_basic_g14' => array('t' => 'group_end'),
            '_basic_g15' => array('t' => 'group_begin', 'label' => '统计代码', 'help' => '百度统计 / 51LA 之类，输出在最底栏末尾。', 'tone' => 'green'),
            'footer_stat' => array('t' => 'code', 'label' => '统计代码', 'help' => '可粘贴百度统计 / 51LA 等统计脚本，输出在最底栏末尾；留空不显示'),
            '_basic_g16' => array('t' => 'group_end'),
        ),
    ),
    'hero' => array(
        'title' => '首页头图',
        'desc' => '首页第一屏：左边幻灯 + 小图文，右边热点推荐。三块各有自己的开关，可以只留其中一块。',
        'fields' => array(
            '_hero_g1' => array('t' => 'group_begin', 'label' => '幻灯', 'help' => '左边那张会自动轮播的大图；关掉后头图区只剩右侧热点。', 'tone' => 'orange'),
            'show_slider' => array('t' => 'switch', 'label' => '显示幻灯', 'help' => '关闭后头图区只剩右侧热点'),
            'slider_height' => array('t' => 'number', 'label' => '幻灯最小高度（px）', 'help' => '左列最小高度，右栏更高时会自动拉伸对齐'),
            'slider_interval' => array('t' => 'number', 'label' => '切换间隔（秒）', 'help' => '自动轮播秒数，建议 4~6'),
            'slider_count' => array('t' => 'number', 'label' => '自动取文章张数', 'help' => '仅当「幻灯图片」留空时生效，0 等于关闭'),
            '_hero_g2' => array('t' => 'group_end'),
            '_hero_g3' => array('t' => 'group_begin', 'label' => '小图文', 'help' => '幻灯下方两张横排图文，可以指定具体文章或页面，也可以留给系统自动取。', 'tone' => 'blue'),
            'show_sub' => array('t' => 'switch', 'label' => '显示小图文', 'help' => '幻灯下方两张横排图文'),
            'sub_urls' => array('t' => 'urls', 'label' => '小图文指定文章或页面', 'help' => '直接粘贴网址，一行一条（最多两条）：文章 http://站点/post/5356.html，独立页面 http://站点/about.html，也可只填 /about.html。封面点「上传」直接从电脑选图，文件名会自动填进右侧框；点「清空封面」只清掉图片、网址保留，留空则自动取该页正文第一张图。两条网址都留空则按最新带封面的文章自动填充。'),
            '_hero_g4' => array('t' => 'group_end'),
            '_hero_g5' => array('t' => 'group_begin', 'label' => '热点推荐', 'help' => '头图区右侧那块面板：顶部一张大图 + 下面一串标题。', 'tone' => 'green'),
            'show_hot' => array('t' => 'switch', 'label' => '显示热点推荐', 'help' => '右栏面板总开关'),
            'hot_title' => array('t' => 'text', 'label' => '热点区块标题', 'help' => '右栏面板的标题文字，默认「热点推荐」；想换成「热门文章」「编辑精选」等直接改这里'),
            'hot_lead' => array('t' => 'switch', 'label' => '热点顶部主推', 'help' => '关闭后热点只剩紧凑列表'),
            'hot_lead_url' => array('t' => 'text', 'label' => '主推指定文章', 'help' => '粘贴文章网址（如 /post/5356.html 或完整链接），留空则取阅读量最高的那篇作为顶部大图。'),
            'hot_count' => array('t' => 'number', 'label' => '热点列表条数', 'help' => '不含主推，建议 6~10；下面指定了文章时以指定的条数为准'),
            'hot_list_urls' => array('t' => 'hoturls', 'label' => '热点列表指定文章', 'help' => '一行一个文章网址（如 /post/5356.html 或完整链接），填几条显示几条，顺序即前台顺序；和顶部主推重复的自动跳过。留空则按阅读量自动取。'),
            '_hero_g6' => array('t' => 'group_end'),
        ),
    ),
    'home' => array(
        'title' => '首页板块',
        'desc' => '首页除头图区以外的所有板块，按前台从上到下的顺序排：栏目区块、栏目大卡、精选区、今日速览、介绍条、最新更新、排行。',
        'fields' => array(
            '_home_g1' => array('t' => 'group_begin', 'label' => '栏目区块', 'help' => '首页中段按栏目分组的那几排卡片：选哪些栏目、什么顺序、每块几篇。', 'tone' => 'orange'),
            'show_cats' => array('t' => 'switch', 'label' => '显示分类栏目', 'help' => '每个栏目一组「标题 + 更多 + 四列卡片」'),
            'cat_list' => array('t' => 'catrows', 'label' => '栏目区块（可自定义）', 'help' => '下拉选分类，顺序就是首页从上到下的顺序；标题留空则用分类名。点「添加栏目」任意增减。全部删除后首页不显示分类栏目。'),
            'cat_sections' => array('t' => 'number', 'label' => '自动取栏目数量', 'help' => '仅当上面栏目列表为空时生效：自动取前几个顶级分类，0 不显示'),
            'cat_section_num' => array('t' => 'number', 'label' => '每区块文章数', 'help' => '填 4 或 8 即可；填的数铺不满一行时，主题会自动补到刚好满行的篇数，不用自己算'),
            '_home_g2' => array('t' => 'group_end'),
            '_lead_g1' => array('t' => 'group_begin', 'label' => '首篇放大', 'help' => '两个开关分开管：一个管首页「最新更新」，一个管首页的栏目区块。', 'tone' => 'purple'),
            'lead_index' => array('t' => 'switch', 'label' => '首页：最新更新第一篇放大', 'help' => '打开后「最新更新」的第一张卡片变成大图卡（两格宽）；关掉就全是等大卡片'),
            'lead_sections' => array('t' => 'switch', 'label' => '首页：栏目区块第一篇放大', 'help' => '打开后每个栏目区块的第一张卡片放大；关掉则每个栏目都是四张等大卡片'),
            'lead_list' => array('t' => 'switch', 'label' => '栏目页：第一篇放大', 'help' => '栏目、标签、搜索这些列表页的第一张卡片'),
            '_lead_g2' => array('t' => 'group_end'),
            '_lead_g3' => array('t' => 'group_begin', 'label' => '大卡自定义（可选）', 'help' => '想换掉某个大卡用的文章、封面或链接就填这里；不填的区块仍按默认取该区块第一篇。', 'tone' => 'purple'),
            'lead_custom' => array('t' => 'leadrows', 'label' => '大卡自定义', 'help' => '每行一个区块：选区块 → 文章 ID（可空）→ 换封面（可空，可上传）→ 自定义标题（可空）→ 自定义链接（可空）。哪项空着就用默认；只换封面链接、不动文章时，文章 ID 留空即可。'),
            '_lead_g4' => array('t' => 'group_end'),
            '_home_g3' => array('t' => 'group_begin', 'label' => '精选区', 'help' => '首页那排固定推荐的文章卡片，角标文字就用下面填的「精选区标题」。', 'tone' => 'orange'),
            'show_picks' => array('t' => 'switch', 'label' => '显示精选卡片', 'help' => '「最新更新」上方一排固定展示的文章卡片，可用来推荐主题介绍、专题页等；没指定文章时自动不占位置'),
            'picks_title' => array('t' => 'text', 'label' => '精选区标题', 'help' => '默认「编辑精选」，留空按默认显示；卡片左上角的角标也用这段文字'),
            'picks_urls' => array('t' => 'pickrows', 'label' => '精选文章', 'help' => '一行一个文章或页面网址（如 /post/5356.html、/page/5.html），最多 8 条，顺序即显示顺序；卡片自动取该文标题、封面与摘要。'),
            'picks_row' => array('t' => 'switch', 'label' => '精选区用横排卡', 'help' => '开：图在左、标题摘要在右，一行两张，适合只放 2~4 篇；关：回到和下面一致的四列竖卡'),
            '_home_g4' => array('t' => 'group_end'),
            '_home_g5' => array('t' => 'group_begin', 'label' => '今日速览', 'help' => '精选区下方那条时间线，按发布时间倒序列几条更新。', 'tone' => 'green'),
            'today_on' => array('t' => 'switch', 'label' => '显示今日速览', 'help' => '精选区下方的一条时间线，只列今天发布或更新的文章，带发布时间和栏目；当天没有更新时改为显示最近的几篇（标题变成「近期速览」）'),
            'today_num' => array('t' => 'number', 'label' => '今日速览条数', 'help' => '建议 3、6、9，三列时正好整行；手机端自动变一列' ),
            'today_title' => array('t' => 'text', 'label' => '区块标题', 'help' => '今天有更新时显示的标题，默认「今日速览」；留空按默认'),
            'today_title_alt' => array('t' => 'text', 'label' => '备用标题', 'help' => '今天没有更新、改显示最近几篇时用的标题，默认「近期速览」'),
            'today_urls' => array('t' => 'todayrows', 'label' => '手选文章', 'help' => '一行一个文章或页面网址（如 /post/5356.html、/page/5.html），最多 9 条，顺序即显示顺序；全部删除则自动取今天最新发布的。'),
            '_home_g6' => array('t' => 'group_end'),
            '_home_g7' => array('t' => 'group_begin', 'label' => '站点介绍条', 'help' => '一条窄横幅：一句定位 + 两个按钮。可选显示在首页、栏目页（导航下方）、内容页（导航下方）。默认：首页开、栏目页开、内容页关；下面几项留空时用内置文案和首页链接。', 'tone' => 'gray'),
            'intro_on_index' => array('t' => 'switch', 'label' => '首页显示', 'help' => '显示在首页头图区下方，位置不变（默认开）'),
            'intro_on_cat' => array('t' => 'switch', 'label' => '栏目页显示', 'help' => '显示在导航下方、栏目名和网格列表之上（默认开）'),
            'intro_on_single' => array('t' => 'switch', 'label' => '内容页显示', 'help' => '显示在导航下方、正文之前（默认关）'),
            'intro_title' => array('t' => 'text', 'label' => '介绍条标题', 'help' => '一句话定位。留空显示默认：「一款给认真写字的人做的 Z-Blog 主题」'),
            'intro_text' => array('t' => 'text', 'label' => '介绍条说明', 'help' => '一到两句补充。留空显示默认：「Lightning 不靠堆动效取胜：头图、精选、分区、最新流四层信息按重要性往下排，零外部依赖，参数都在后台。装好即可用，想改也不用碰代码。」'),
            'intro_btn1_t' => array('t' => 'text', 'label' => '主按钮文字', 'help' => '留空显示默认「主题介绍」'),
            'intro_btn1_u' => array('t' => 'url', 'label' => '主按钮链接', 'help' => '留空指向首页（/）'),
            'intro_btn2_t' => array('t' => 'text', 'label' => '次按钮文字', 'help' => '留空显示默认「使用说明」'),
            'intro_btn2_u' => array('t' => 'url', 'label' => '次按钮链接', 'help' => '留空指向首页（/）'),
            '_home_g8' => array('t' => 'group_end'),
            '_home_g9' => array('t' => 'group_begin', 'label' => '最新更新', 'help' => '首页最下面那片四列卡片流，以及它的条数和分页。', 'tone' => 'blue'),
            'show_latest' => array('t' => 'switch', 'label' => '显示最新更新', 'help' => '首页四列卡片流 + 分页'),
            'home_count' => array('t' => 'number', 'label' => '首页每页文章数', 'help' => '「最新更新」每页条数；开了大卡或铺不满一行时会自动补齐，填 12 就行'),
            'home_pager' => array('t' => 'number', 'label' => '首页页码按钮数', 'help' => '分页条显示几个页码'),
            '_home_g10' => array('t' => 'group_end'),
            '_home_g11' => array('t' => 'group_begin', 'label' => '三段排行', 'help' => '首页底部并排三列榜单：热门阅读、最新发布、栏目总览。', 'tone' => 'purple'),
            'show_ranks' => array('t' => 'switch', 'label' => '显示三段排行', 'help' => '热门阅读 / 最新发布 / 栏目总览'),
            'rank_count' => array('t' => 'number', 'label' => '排行条数', 'help' => '每列显示条数'),
            '_home_g12' => array('t' => 'group_end'),
            '_home_g13' => array('t' => 'group_begin', 'label' => '版块分隔', 'help' => '首页各版块（精选、速览、栏目、最新更新）之间那条线，以及上下留白。', 'tone' => 'gray'),
            'sep_style' => array('t' => 'select', 'label' => '分隔线样式', 'help' => '虚线最明显，细实线更淡；选「不要」就只用留白隔开', 'options' => array('dash' => '虚线（推荐）', 'line' => '细实线', 'none' => '不要线')),
            'sep_gap' => array('t' => 'number', 'label' => '段间距（px）', 'help' => '上一个版块底部到下一个版块标题的距离，建议 40~60；手机端自动按 7 折收窄'),
            '_home_g14' => array('t' => 'group_end'),
        ),
    ),
    'cards' => array(
        'title' => '卡片显示',
        'desc' => '首页、栏目页、相关文章里那些小卡片，统一显示哪些信息、图片怎么处理。改这里，全站卡片一起变。',
        'fields' => array(
            '_cards_g1' => array('t' => 'group_begin', 'label' => '卡片上显示什么', 'help' => '每张卡片除了标题和封面，还能带分类、日期、阅读数、摘要，逐项开关。', 'tone' => 'orange'),
            'card_show_cat' => array('t' => 'switch', 'label' => '卡片显示分类', 'help' => '首页用图片角标，栏目页用橙色文字'),
            'card_show_date' => array('t' => 'switch', 'label' => '卡片显示日期', 'help' => '统一「年-月-日」'),
            'card_show_views' => array('t' => 'switch', 'label' => '卡片显示阅读数', 'help' => '会增加卡片高度，建议列表页保持简洁时关闭'),
            'card_show_intro' => array('t' => 'switch', 'label' => '卡片显示摘要', 'help' => '从文章摘要取前 N 字，没有摘要则取正文'),
            '_cards_seed' => array('t' => 'seed', 'label' => '自动摘要', 'help' => '发布或保存文章时，如果摘要空着，会自动从正文开头截一段写进摘要（只填空的，已有摘要不动）。下面这个按钮用来把以前那些空的补上，一次最多补 300 篇，没补齐可以再点一次。'),
            'card_excerpt_len' => array('t' => 'number', 'label' => '摘要字数', 'help' => '建议 40~80 字'),
            '_cards_g2' => array('t' => 'group_end'),
            '_cards_g3' => array('t' => 'group_begin', 'label' => '图片与日期样式', 'help' => '卡片封面用不用缩略图，以及榜单、侧栏里那种方块日期。', 'tone' => 'blue'),
            'thumb_on' => array('t' => 'switch', 'label' => '启用缩略图', 'help' => '关闭后卡片使用内置橙系备用封面'),
            'date_block' => array('t' => 'switch', 'label' => '列表日期用「日期块」', 'help' => '榜单、侧栏这类无图列表里，把日期做成方块（日号大、月份小），比一行灰字更好认；关闭则回到纯文字日期'),
            '_cards_g4' => array('t' => 'group_end'),
        ),
    ),
    'content' => array(
        'title' => '文章页',
        'desc' => '文章详情页从上到下的元素：封面、标题下的信息、正文排版、正文图片、文末、右侧栏。',
        'fields' => array(
            '_art_g1' => array('t' => 'group_begin', 'label' => '封面与标题信息', 'help' => '标题上方的大封面，以及标题下面那行分类、时间、阅读数、标签。', 'tone' => 'orange'),
            'art_cover' => array('t' => 'switch', 'label' => '文章页显示封面', 'help' => '取正文首图等比缩小作为封面，无图不输出'),
            'art_show_cat' => array('t' => 'switch', 'label' => '文章页显示分类', 'help' => '标题下方橙色分类标签'),
            'art_show_date' => array('t' => 'switch', 'label' => '文章页显示时间', 'help' => '精确到分钟'),
            'art_show_views' => array('t' => 'switch', 'label' => '文章页显示阅读数', 'help' => ''),
            'art_show_tags' => array('t' => 'switch', 'label' => '文章页显示标签', 'help' => '正文底部标签胶囊'),
            '_art_g2' => array('t' => 'group_end'),
            '_art_g3' => array('t' => 'group_begin', 'label' => '正文排版', 'help' => '正文图片点了要不要放大。', 'tone' => 'blue'),
            'art_img_shadow' => array('t' => 'switch', 'label' => '正文图片悬浮效果', 'help' => '图片带浅投影，鼠标移上去上浮 2px、阴影加深；关闭则为平铺无阴影'),
            'art_img_lightbox' => array('t' => 'switch', 'label' => '正文图片点击看大图', 'help' => '点击封面或正文图片弹出全屏大图，支持左右键切换、ESC 关闭；关闭则点击无反应'),
            '_art_g4' => array('t' => 'group_end'),
            '_art_gx1' => array('t' => 'group_begin', 'label' => '正文辅助', 'help' => '正文里的代码块按钮，以及长文章先折起一段。两项都不改正文内容，关掉只是前台不显示。', 'tone' => 'blue'),
            'art_code_copy' => array('t' => 'switch', 'label' => '代码块显示「复制」按钮', 'help' => '正文里每个代码块右上角出现一个复制按钮，点了复制整段代码，按钮短暂变「已复制」。文章不用做任何改动，有代码块就自动出现'),
            'art_readmore' => array('t' => 'switch', 'label' => '长文章折叠', 'help' => '正文太长时先折起后半段，底部渐隐并给一个「展开全文」按钮。全文仍在页面里，搜索引擎和 RSS 读到的都是完整内容'),
            'art_readmore_h' => array('t' => 'number', 'label' => '折叠阈值（屏）', 'help' => '正文高度超过几屏才折叠，默认 2，常见 2~3；填 0 等于不折叠。短文章不会触发'),
            '_art_gx2' => array('t' => 'group_end'),
            '_art_g5' => array('t' => 'group_begin', 'label' => '文末', 'help' => '正文结束之后：声明、分享、上一篇下一篇、相关文章、评论。', 'tone' => 'green'),
            'art_show_nav' => array('t' => 'switch', 'label' => '文章页显示上一篇/下一篇', 'help' => ''),
            'art_nav_dir' => array('t' => 'select', 'label' => '上下篇方向', 'help' => '「按时间」是 WordPress / Z-Blog 的通用习惯：上一篇＝更早发布的一篇、下一篇＝更新的一篇。「按列表」则跟首页从左到右的阅读顺序一致：上一篇＝更新的一篇、下一篇＝更早的一篇。改完保存即生效。', 'options' => array('time' => '按时间（上一篇＝更早，主流）', 'list' => '按列表（上一篇＝更新）')),
            'art_show_related' => array('t' => 'switch', 'label' => '文章页显示相关文章', 'help' => '同分类取最新若干篇'),
            'art_show_comment' => array('t' => 'switch', 'label' => '文章页显示评论', 'help' => '关闭后文章页不加载评论区'),
            'art_like' => array('t' => 'switch', 'label' => '文末点赞按钮', 'help' => '标签下方一个心形按钮，点了变红、文字变「已赞」，再点取消。不显示数字，也不写数据库，赞没赞只记在访客自己的浏览器里'),
            'art_reward' => array('t' => 'switch', 'label' => '文末打赏按钮', 'help' => '默认关闭。开启后在下面传收款码，至少传一个才会显示按钮；三个都传，访客点开可以切换用哪个付款'),
            'art_reward_wx' => array('t' => 'image', 'label' => '微信收款码', 'help' => '微信「我-服务-收付款-二维码收款」保存下来的图，直接上传。建议正方形、不小于 300×300，四周留白多点好扫'),
            'art_reward_ali' => array('t' => 'image', 'label' => '支付宝收款码', 'help' => '支付宝「收付款-扫码收款」的收款码图。三个渠道里只传这个，弹层就不显示切换条，直接出码'),
            'art_reward_qq' => array('t' => 'image', 'label' => 'QQ 钱包收款码', 'help' => 'QQ 钱包里的收款码图。没开 QQ 钱包的话这一项留空即可，前台不会出现 QQ 标签'),
            'art_reward_tip' => array('t' => 'text', 'label' => '打赏说明文字', 'help' => '收款码下方那行小字，留空则显示「感谢您的支持」'),
            'art_share' => array('t' => 'switch', 'label' => '文末分享图标', 'help' => '一排圆形图标：微信、QQ、微博，顺序固定。电脑上点了弹二维码用手机扫；手机上直接调起对应 App 的分享页'),
            'art_statement' => array('t' => 'textarea', 'label' => '文末声明文案', 'help' => '显示在标签下方、分享图标上方的灰底小框，下面会自动附一行「本文链接」。留空则整块不显示'),
            '_art_g6' => array('t' => 'group_end'),
            '_art_g7' => array('t' => 'group_begin', 'label' => '右侧榜单', 'help' => '正文右边独立一栏，竖排「热门阅读」「最新发布」，滚动时跟随正文；窄屏自动收到正文下面。', 'tone' => 'purple'),
            'art_aside' => array('t' => 'switch', 'label' => '文章页右侧榜单栏', 'help' => '正文右侧独立一栏：热门阅读 + 最新发布，滚动跟随；关闭后文章页为纯正文单栏'),
            '_art_g8' => array('t' => 'group_end'),
        ),
    ),
    'list' => array(
        'title' => '栏目页设置',
        'desc' => '栏目、标签、搜索这些列表页：每页几篇、页码几个、要不要给读者切换卡片与列表。',
        'fields' => array(
            '_list_g1' => array('t' => 'group_begin', 'label' => '每页篇数与分页', 'help' => '栏目页、标签页、搜索页共用一套条数设置。', 'tone' => 'blue'),
            'cate_count' => array('t' => 'number', 'label' => '每页文章数', 'help' => '栏目 / 标签 / 搜索共用；开了栏目页大卡或铺不满一行时会自动补齐'),
            'cate_pager' => array('t' => 'number', 'label' => '页码按钮数', 'help' => '建议 5~9'),
            '_list_g2' => array('t' => 'group_end'),
            '_list_g3' => array('t' => 'group_begin', 'label' => '视图切换', 'help' => '列表页右上角的「卡片 / 列表」两个按钮，读者选了会记住。', 'tone' => 'green'),
            'view_toggle' => array('t' => 'switch', 'label' => '列表页视图切换', 'help' => '栏目 / 标签 / 搜索页右上角出现「卡片 / 列表」两个按钮，读者选了会记住下次访问'),
            '_list_g4' => array('t' => 'group_end'),
        ),
    ),
    'ads' => array(
        'title' => '广告位',
        'desc' => '一共六个位置，每块管好自己：开关、手机端要不要显示、贴什么代码。代码原样输出，联盟的响应式代码只贴一份即可。',
        'fields' => array(
            '_ad_g1' => array('t' => 'group_begin', 'label' => '① 顶部横幅 · 全站', 'help' => '导航下方、首页头图区上方，通栏。', 'tone' => 'orange'),
            'ad_head_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '导航下方、首页头图区上方，通栏'),
            'ad_head_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => '开启后窄屏（≤768px）不显示这个位置，桌面照常'),
            'ad_head' => array('t' => 'code', 'label' => '广告代码', 'help' => '粘贴广告代码，支持 <script> / <ins> / <iframe>；联盟自适应代码一份即可'),
            '_ad_g2' => array('t' => 'group_end'),
            '_ad_g3' => array('t' => 'group_begin', 'label' => '② 头图区下方 · 首页第 1 页', 'help' => '首页头图区与分类栏目之间。', 'tone' => 'blue'),
            'ad_hero_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '首页头图区与分类栏目之间'),
            'ad_hero_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => '手机屏窄，这个位置常建议隐藏'),
            'ad_hero' => array('t' => 'code', 'label' => '广告代码', 'help' => ''),
            '_ad_g4' => array('t' => 'group_end'),
            '_ad_g5' => array('t' => 'group_begin', 'label' => '③ 列表页顶部', 'help' => '栏目 / 标签 / 搜索页，面包屑下方。', 'tone' => 'green'),
            'ad_list_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '栏目 / 标签 / 搜索页，面包屑下方'),
            'ad_list_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => ''),
            'ad_list' => array('t' => 'code', 'label' => '广告代码', 'help' => ''),
            '_ad_g6' => array('t' => 'group_end'),
            '_ad_g7' => array('t' => 'group_begin', 'label' => '④ 文章正文上方', 'help' => '标题与封面之后、正文之前。', 'tone' => 'purple'),
            'ad_art_top_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '标题与封面之后、正文之前'),
            'ad_art_top_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => ''),
            'ad_art_top' => array('t' => 'code', 'label' => '广告代码', 'help' => ''),
            '_ad_g8' => array('t' => 'group_end'),
            '_ad_g9' => array('t' => 'group_begin', 'label' => '⑤ 文章正文下方', 'help' => '正文之后、标签之前。', 'tone' => 'orange'),
            'ad_art_bottom_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '正文之后、标签之前'),
            'ad_art_bottom_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => ''),
            'ad_art_bottom' => array('t' => 'code', 'label' => '广告代码', 'help' => ''),
            '_ad_g10' => array('t' => 'group_end'),
            '_ad_g11' => array('t' => 'group_begin', 'label' => '⑥ 页脚上方 · 全站', 'help' => '全站页脚前通栏。', 'tone' => 'blue'),
            'ad_foot_on' => array('t' => 'switch', 'label' => '开启这个位置', 'help' => '全站页脚前通栏'),
            'ad_foot_moff' => array('t' => 'switch', 'label' => '手机端隐藏', 'help' => ''),
            'ad_foot' => array('t' => 'code', 'label' => '广告代码', 'help' => ''),
            '_ad_g12' => array('t' => 'group_end'),
        ),
    ),
    'seo' => array(
        'title' => 'SEO',
        'desc' => '按页面分别设置标题、描述、关键词。只有「基础设置」需要你动手，其余各项的默认值都已经调优过，没有特殊要求可直接保持默认。',
        'sub' => array(
            'base' => array('title' => '基础设置', 'tip' => ''),
            'cat' => array('title' => '栏目页', 'tip' => '默认按「栏目名 - 站点名」自动拼接标题，栏目名本身就够具体时不用改。'),
            'art' => array('title' => '内容页', 'tip' => '默认取文章标题、摘要优先，绝大多数站点保持默认即可。'),
            'tag' => array('title' => '标签页', 'tip' => '默认按「标签名 - 站点名」自动拼接标题，一般不用改。'),
            'search' => array('title' => '搜索页', 'tip' => '默认已禁止收录，避免大量重复的结果页被搜索引擎抓取，建议保持默认。'),
            'arch' => array('title' => '归档页', 'tip' => '分页、作者页、日期归档页，默认值已生成合理文案，日常没有需要动的地方。'),
            'misc' => array('title' => '关键词与分享', 'tip' => '关键词数量与去重、描述长度、社交分享卡片、面包屑结构化数据，默认已配好，非必要不用动。'),
        ),
        'fields' => array(
            'seo_home_title' => array('t' => 'text', 'g' => 'base', 'label' => '首页标题', 'help' => '搜索结果第一行显示的蓝字，值得认真写。留空时自动用「站点名 + 副标题」。建议 30 字以内，把站点最核心的定位放前面，例如「闪电博客 - 记录技术与生活」。'),
            'seo_home_desc' => array('t' => 'textarea', 'g' => 'base', 'label' => '首页描述', 'help' => '搜索结果标题下面那两行灰字，就是它。建议 80~120 字，一句话说清站点是做什么的、写给谁看。留空会从最新文章里临时抓一段，通常不像话，所以这一项一定要填。'),
            'seo_home_keys' => array('t' => 'text', 'g' => 'base', 'label' => '首页关键词', 'help' => '英文逗号分隔，5~8 个为宜，例如「前端开发,技术博客,PHP」。现在搜索引擎对 keywords 权重很低，填它是为了页面完整，不必反复纠结。'),
            'seo_sep' => array('t' => 'text', 'g' => 'base', 'label' => '标题分隔符', 'help' => '内页标题与站点名之间的符号，默认「-」。填 - 或 | 或 · 都行，主题会自动在两侧补一个空格，不用自己敲。改完所有内页标题会一起变，改之前先想好。'),
            'seo_robots' => array('t' => 'text', 'g' => 'base', 'label' => 'robots 规则', 'help' => '默认 index,follow，表示允许收录。整站暂时不想被搜索引擎收录时改成 noindex,nofollow；注意这只控制页面里的 meta 标签，根目录的 robots.txt 是另一份文件，两处别冲突。'),
            'seo_canonical' => array('t' => 'switch', 'g' => 'base', 'label' => '输出 canonical 规范地址', 'help' => '告诉搜索引擎「这一页的正式地址是哪个」，避免带参数、带分页的重复页面被重复收录。建议保持开启。'),
            'seo_jsonld' => array('t' => 'switch', 'g' => 'base', 'label' => '输出结构化数据', 'help' => '首页输出 WebSite，文章页输出 NewsArticle（含发布时间、作者、站点信息），有助于搜索结果展示得更丰富。建议保持开启。'),

            'seo_cat_title' => array('t' => 'text', 'g' => 'cat', 'label' => '栏目页标题模板', 'help' => '可用占位符：{cate} 栏目名、{site} 站点名、{sep} 分隔符。默认「{cate}{sep}{site}」，例如「自我娱乐-闪电」。第 2 页起会自动补「第 N 页」，不用这里写。'),
            'seo_cat_desc' => array('t' => 'textarea', 'g' => 'cat', 'label' => '栏目页描述模板', 'help' => '可用 {cate}、{site}。留空时优先用栏目自己在后台填写的介绍；介绍也为空，则自动生成「XX栏目的最新内容与更新」。想给某个栏目单独写描述，直接去栏目编辑里填介绍更合适。'),
            'seo_cat_keys' => array('t' => 'text', 'g' => 'cat', 'label' => '栏目页关键词模板', 'help' => '可用 {cate}、{site}，英文逗号分隔。留空则整页不输出 keywords 标签——比输出一个空标签更干净，多数站点保持留空即可。'),

            'seo_art_title' => array('t' => 'text', 'g' => 'art', 'label' => '内容页标题模板', 'help' => '可用 {title} 文章标题、{cate} 栏目名、{site} 站点名、{sep} 分隔符。默认「{title}{sep}{site}」。标题本身通常已经够长，不建议再往里加修饰词。'),
            'seo_art_desc_mode' => array('t' => 'select', 'g' => 'art', 'label' => '内容页描述取法', 'help' => '自动＝有摘要用摘要、没有才从正文截取；只用摘要＝没填摘要就不输出描述；只用正文＝不管有没有摘要都从正文开头截。建议保持「自动」。', 'options' => array('auto' => '自动（摘要优先，不足截正文）', 'intro' => '只用文章摘要', 'content' => '只用正文截断')),
            'seo_art_desc_len' => array('t' => 'number', 'g' => 'art', 'label' => '文章描述截断字数', 'help' => '文章没有单独填摘要时，从正文开头取这么多字作为 description。默认 160，与搜索引擎摘要长度接近，一般不用改；正文开头是图片或空行多的站点，可以加大到 200。'),
            'seo_art_keys' => array('t' => 'text', 'g' => 'art', 'label' => '内容页关键词模板', 'help' => '可用 {tags} 文章标签、{cate} 栏目名、{title} 标题、{site} 站点名。留空＝自动取「文章标签 + 栏目名 + 标题」，通常够用。'),

            'seo_tag_title' => array('t' => 'text', 'g' => 'tag', 'label' => '标签页标题模板', 'help' => '可用 {tag} 标签名、{site} 站点名、{sep} 分隔符。默认「{tag}{sep}{site}」，例如「适量-闪电」。'),
            'seo_tag_desc' => array('t' => 'textarea', 'g' => 'tag', 'label' => '标签页描述模板', 'help' => '可用 {tag}、{site}。留空自动生成「XX标签下的最新内容与更新。」标签页数量通常很多，改模板会全站一起变，没事别动。'),
            'seo_tag_keys' => array('t' => 'text', 'g' => 'tag', 'label' => '标签页关键词模板', 'help' => '可用 {tag}、{site}，英文逗号分隔。留空自动用「标签名,标签名相关内容」。'),

            'seo_search_title' => array('t' => 'text', 'g' => 'search', 'label' => '搜索页标题模板', 'help' => '可用 {q} 搜索词、{site} 站点名、{sep} 分隔符。默认「搜索「{q}」{sep}{site}」。'),
            'seo_search_desc' => array('t' => 'textarea', 'g' => 'search', 'label' => '搜索页描述模板', 'help' => '可用 {q} 搜索词、{site}。留空自动用「关于「XX」的搜索结果。」'),
            'seo_search_keys' => array('t' => 'text', 'g' => 'search', 'label' => '搜索页关键词模板', 'help' => '可用 {q}、{site}。留空时直接用搜索词本身。'),
            'seo_search_noindex' => array('t' => 'switch', 'g' => 'search', 'label' => '搜索页禁止收录', 'help' => '开启后搜索页输出 noindex,follow。搜索结果页内容重复、价值低，通常不值得收录，建议保持开启。'),

            'seo_pager_title' => array('t' => 'text', 'g' => 'arch', 'label' => '分页标题后缀', 'help' => '第 2 页起追加在标题后面，{n} 是页码。默认「第{n}页」，最终形如「自我娱乐-闪电 第2页」。留空则用默认。'),
            'seo_pager_desc' => array('t' => 'text', 'g' => 'arch', 'label' => '分页描述后缀', 'help' => '可用 {n}。留空则分页沿用第一页的描述；填了会追加在描述末尾，例如「当前第{n}页」。一般不用填。'),
            'seo_author_title' => array('t' => 'text', 'g' => 'arch', 'label' => '作者页标题模板', 'help' => '可用 {author} 作者名、{site} 站点名、{sep} 分隔符。默认「{author}{sep}{site}」。'),
            'seo_author_desc' => array('t' => 'textarea', 'g' => 'arch', 'label' => '作者页描述模板', 'help' => '可用 {author}、{site}、{count}（该页条数）。留空自动生成「XX发布的全部内容。」'),
            'seo_author_keys' => array('t' => 'text', 'g' => 'arch', 'label' => '作者页关键词模板', 'help' => '可用 {author}、{site}。留空时直接用作者名。'),
            'seo_date_title' => array('t' => 'text', 'g' => 'arch', 'label' => '日期页标题模板', 'help' => '可用 {date} 日期文本（如 2026年12月）、{site}、{sep}。默认「{date}{sep}{site}」。'),
            'seo_date_desc' => array('t' => 'textarea', 'g' => 'arch', 'label' => '日期页描述模板', 'help' => '可用 {date}、{site}、{count}。留空自动生成「XX归档的内容列表。」'),
            'seo_date_keys' => array('t' => 'text', 'g' => 'arch', 'label' => '日期页关键词模板', 'help' => '可用 {date}、{site}。留空时直接用日期文本。'),

            'seo_desc_len' => array('t' => 'number', 'g' => 'misc', 'label' => '描述截断字数', 'help' => '栏目、标签、搜索、作者、日期页的描述都按这个长度截断，默认 160。文章页单独用「内容页」里的那一项，两处分开设置。'),
            'seo_keys_max' => array('t' => 'number', 'g' => 'misc', 'label' => '关键词数量上限', 'help' => '超出的部分会被截掉，0 表示不限。建议 5~8 个，堆太多反而分散权重。'),
            'seo_keys_dedup' => array('t' => 'switch', 'g' => 'misc', 'label' => '关键词去重', 'help' => '同一个词只保留一次，避免标签名和栏目名重复出现。建议开启。'),
            'seo_keys_skip_len' => array('t' => 'number', 'g' => 'misc', 'label' => '跳过超长关键词', 'help' => '超过 N 个字的标签不写进 keywords，0 表示不限制。长尾标签特别多时设个上限（如 8），关键词会更聚焦。'),
            'seo_og' => array('t' => 'switch', 'g' => 'misc', 'label' => '输出 og 标签', 'help' => '分享到微信、QQ、微博时抓取的标题、描述、图片就靠它。关闭后分享出去的卡片可能缺标题或缺图，建议保持开启。'),
            'seo_twitter' => array('t' => 'switch', 'g' => 'misc', 'label' => '输出 twitter 卡片', 'help' => 'Twitter/X 分享卡片标签，面向国内读者的站点用不到，可以关掉，关闭不影响其他任何功能。'),
            'seo_breadcrumb' => array('t' => 'switch', 'g' => 'misc', 'label' => '输出面包屑结构化数据', 'help' => 'JSON-LD 里的 BreadcrumbList，能让搜索结果在标题下方显示「首页 > 栏目 > 文章」的层级路径。建议开启。'),
        ),
    ),
    'tags' => array(
        'title' => '标签云',
        'desc' => '主题自带一个标签云独立页面，装好即可访问：站点地址 + tags.html（如 http://你的域名/tags.html）。不需要在后台新建页面、不需要选模板，也不用额外加伪静态规则。',
        'fields' => array(
            'tags_on' => array('t' => 'switch', 'label' => '启用标签云页面', 'help' => '关闭后 /tags.html 不再响应，导航入口也一起隐藏'),
            'tags_nav' => array('t' => 'switch', 'label' => '顶部导航显示入口', 'help' => '在频道导航末尾追加一个「标签云」链接'),
            'tags_title' => array('t' => 'text', 'label' => '页面标题', 'help' => '留空用「标签云」；同时用作浏览器标题与 H1'),
            'tags_desc' => array('t' => 'textarea', 'label' => '页面说明', 'help' => '标题下方的一句话，同时作为 meta description。留空用默认文案'),
            'tags_min' => array('t' => 'number', 'label' => '最少使用次数', 'help' => '只列出被 N 篇以上文章用过的标签，默认 2；填 1 则连只有 1 篇文章的标签也列出（标签多时会很长）'),
        ),
    ),
    'guestbook' => array(
        'title' => '留言本',
        'desc' => '一个和标签云同款视觉的独立留言页面：卡片墙 + 留言表单 + 楼中楼回复，数据走 Z-Blog 原生「页面 + 评论」，不新建数据表。用法：后台「页面管理」编辑留言页，右侧「模板」下拉选「留言本」，保存即可。昵称、邮箱、头像、须知都在这里调。',
        'fields' => array(
            'gb_on' => array('t' => 'switch', 'label' => '启用留言本样式', 'help' => '关闭后套用「留言本」模板的页面会退回普通页面样式，评论按常规列表显示'),
            'gb_title' => array('t' => 'text', 'label' => '页面大标题', 'help' => '留空直接用页面自身的标题'),
            'gb_desc' => array('t' => 'textarea', 'label' => '标题下的一句话', 'help' => '留空用默认「想说什么都可以写在这里，看到都会回。」'),
            'gb_nick_mode' => array('t' => 'select', 'label' => '昵称', 'help' => '选「隐藏」时前台不显示昵称框，统一用下面的默认昵称', 'options' => array('required' => '必填', 'optional' => '选填（留空用默认昵称）', 'hidden' => '隐藏（统一用默认昵称）')),
            'gb_nick_default' => array('t' => 'text', 'label' => '默认昵称', 'help' => '访客没填昵称、或昵称设为隐藏时显示这个名字，默认「路过的朋友」'),
            'gb_mail_mode' => array('t' => 'select', 'label' => '邮箱', 'help' => '隐藏时前台不出邮箱框，也不会存空邮箱；必填与选填都会做格式校验', 'options' => array('required' => '必填', 'optional' => '选填', 'hidden' => '隐藏')),
            'gb_avatar' => array('t' => 'select', 'label' => '头像来源', 'help' => '首字牌按昵称取色，零外网请求、不增包体；内置头像是统一的小圆牌图标', 'options' => array('initial' => '昵称首字牌（推荐）', 'builtin' => '内置头像')),
            'gb_notice' => array('t' => 'textarea', 'label' => '留言须知', 'help' => '一行一条，前台自动分段；留空用一套通用文案（文明留言 / 审核后显示 / 邮箱不公开）'),
            'gb_no_external' => array('t' => 'switch', 'label' => '禁止外链（只允许站内链接）', 'help' => '开启后，留言里出现站外网址（如 example.com、https://其他域名）会被直接拒收；本站域名与 /123.html 这类站内路径放行，并在前台显示为可点击链接'),
            'gb_like' => array('t' => 'switch', 'label' => '卡片点赞', 'help' => '点赞只存在访客本地浏览器，不写数据库、不产生请求；关闭则不显示心形按钮'),
            'gb_max' => array('t' => 'number', 'label' => '单条字数上限', 'help' => '默认 500，同时限制输入框与字数计数器'),
            'gb_per' => array('t' => 'number', 'label' => '每页留言条数', 'help' => '默认 12，建议 8~20；两列瀑布流按每页条数分页'),
            'gb_verify' => array('t' => 'select', 'label' => '留言本验证码', 'help' => '只作用于留言本，不影响登录和文章评论；选「不需要」后留言页不再出现验证码，机器人可能会多，建议配合审核使用', 'options' => array('inherit' => '跟随系统设置（默认）', 'off' => '不需要验证码')),
            '_gb_g1' => array('t' => 'group_begin', 'label' => '验证方式（留言与文章评论共用）', 'help' => '系统默认是四位图片验证码，很多人反馈认不清；换成「点击确认」后访客只要点一下「我不是机器人」，背后用一次性口令 + 同 IP 限频校验。', 'tone' => 'purple'),
            'cmt_verify' => array('t' => 'select', 'label' => '验证方式', 'help' => '「点击确认」最轻松，适合大多数站点；「图片验证码」是 Z-Blog 原生方式；「不需要验证」等于完全开放，垃圾评论多时别选。登录用户和后台「跳过验证码」权限不受影响', 'options' => array('click' => '点击确认（推荐）', 'core' => '图片验证码（系统原生）', 'off' => '不需要验证')),
            '_gb_g2' => array('t' => 'group_end'),
        ),
    ),
    'maint' => array(
        'title' => '缓存与维护',
        'desc' => '主题会把卡片缩略图、文章封面裁好后存进 cache 目录，二次访问更快。换图、改版式、调缩略图尺寸后如果前台还是旧图，在这里点一下清理即可。',
        'fields' => array(
            'cache_flush_on_save' => array('t' => 'switch', 'label' => '保存设置时自动清图片缓存', 'help' => '开启后每次点「保存设置」都会顺带清掉缩略图与封面缓存，下次访问按新配置重新生成；图片多的站首次访问会稍慢，之后恢复正常。'),
        ),
    ),
);

$tab_keys = array('overview', 'basic', 'hero', 'home', 'cards', 'list', 'content', 'tags', 'guestbook', 'friends', 'seo', 'ads', 'sitemap', 'maint');
$tab_names = array('overview' => '概览', 'basic' => '基础设置', 'hero' => '首页头图', 'home' => '首页板块', 'cards' => '卡片显示', 'list' => '栏目页设置', 'content' => '文章页', 'tags' => '标签云', 'guestbook' => '留言本', 'friends' => '友情链接', 'seo' => 'SEO', 'ads' => '广告位', 'sitemap' => '站点地图', 'maint' => '缓存与维护');

/* 侧栏分组：一组 = 一个页面 / 一类东西，点进去就是一整块相关设置 */
$tab_groups = array(
    '开始' => array('overview'),
    '首页' => array('basic', 'hero', 'home'),
    '列表与卡片' => array('cards', 'list'),
    '文章页' => array('content'),
    '互动内容' => array('tags', 'guestbook', 'friends'),
    '优化与推广' => array('seo', 'ads'),
    '工具' => array('sitemap', 'maint'),
);

/* 友情链接解析成编辑行 */
$fl_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('friend_links')) as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $p = explode('|', $line);
    $fl_rows[] = array('name' => isset($p[0]) ? $p[0] : '', 'link' => isset($p[1]) ? $p[1] : '');
}
if (empty($fl_rows)) {
    $fl_rows[] = array('name' => '', 'link' => '');
}
/* 页脚链接解析成编辑行 */
$foot_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('footer_links')) as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $p = explode('|', $line, 2);
    $foot_rows[] = array('name' => isset($p[0]) ? $p[0] : '', 'url' => isset($p[1]) ? $p[1] : '');
}
if (empty($foot_rows)) {
    $foot_rows = array(
        array('name' => '关于我们', 'url' => ''),
        array('name' => '联系我们', 'url' => ''),
        array('name' => '免责声明', 'url' => ''),
        array('name' => '网站地图', 'url' => ''),
    );
}
/* 页脚 LOGO 解析成编辑行 */
$logo_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('foot_logos')) as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $p = explode('|', $line);
    $logo_rows[] = array(
        'img' => isset($p[0]) ? $p[0] : '',
        'name' => isset($p[1]) ? $p[1] : '',
        'url' => isset($p[2]) ? $p[2] : '',
    );
}
/* 幻灯解析成编辑行 */
$sl_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('slider_images')) as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $p = explode('|', $line);
    $sl_rows[] = array(
        'path' => isset($p[0]) ? $p[0] : '',
        'title' => isset($p[1]) ? $p[1] : '',
        'link' => isset($p[2]) ? $p[2] : '',
    );
}


/* 大卡自定义：lead_custom 每行「区块|文章ID|封面|标题|链接」 */
$lead_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('lead_custom')) as $line) {
    $line = trim($line);
    if ($line === '') {
        continue;
    }
    $p = array_pad(explode('|', $line), 5, '');
    $lead_rows[] = array(
        'zone' => trim($p[0]),
        'aid' => (int) trim($p[1]),
        'cover' => trim($p[2]),
        'title' => trim($p[3]),
        'url' => trim($p[4]),
    );
}
$lead_zone_opts = array('home' => '最新更新');
foreach ($zbp->categorys as $c) {
    if ((int) $c->ID > 0) {
        $lead_zone_opts['c' . (int) $c->ID] = '栏目：' . (string) $c->Name;
    }
}

/* 分类下拉选项 */
$cate_options = array();
foreach ($zbp->categorys as $c) {
    if ((int) $c->ID <= 0) {
        continue;
    }
    $cate_options[(int) $c->ID] = (string) $c->Name . '（' . (int) $c->Count . ' 篇）';
}
/* 首页栏目行：cat_list 每行「分类ID|自定义标题」 */
$cat_rows = array();
$cat_raw = trim((string) lightning_get('cat_list'));
if ($cat_raw !== '-' && $cat_raw !== '') {
    foreach (preg_split('/\r\n|\r|\n/', $cat_raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $p = array_pad(explode('|', $line, 2), 2, '');
        $cat_rows[] = array('id' => (int) trim($p[0]), 'title' => trim($p[1]));
    }
}
/* 今日速览手选文章：today_urls 每行一个网址 */
$today_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('today_urls')) as $line) {
    $line = trim($line);
    if ($line !== '') {
        $today_rows[] = $line;
    }
}
if (empty($today_rows)) {
    $today_rows = array('');
}
/* 精选卡片：picks_urls 每行一个网址 */
$pick_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('picks_urls')) as $line) {
    $line = trim($line);
    if ($line !== '') {
        $pick_rows[] = $line;
    }
}
if (empty($pick_rows)) {
    $pick_rows = array('');
}
/* 热点列表指定文章：一行一个网址 */
$hot_rows = array();
foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('hot_list_urls')) as $line) {
    $line = trim($line);
    if ($line !== '') {
        $hot_rows[] = $line;
    }
}
if (empty($hot_rows)) {
    $hot_rows = array('');
}


$submit_sites = array(
    array('百度搜索资源平台', 'https://ziyuan.baidu.com/', '提交 sitemap、抓取诊断、普通收录'),
    array('百度 sitemap 提交', 'https://ziyuan.baidu.com/sitemap/index', '直接提交 sitemap 地址'),
    array('必应 Webmaster', 'https://www.bing.com/webmasters/sitemaps', '提交 sitemap'),
    array('Google Search Console', 'https://search.google.com/search-console/sitemaps', '提交 sitemap'),
    array('搜狗站长平台', 'https://zhanzhang.sogou.com/', '提交 sitemap / 验证站点'),
    array('360 站长平台', 'https://zhanzhang.so.com/', '提交 sitemap / 验证站点'),
    array('神马站长平台', 'https://zhanzhang.sm.cn/', '移动端收录提交'),
    array('Yandex Webmaster', 'https://webmaster.yandex.com/', '提交 sitemap'),
);

$blogtitle = '闪电主题设置';
$action = 'ThemeMng';
require ZBP_PATH . 'zb_system/admin/admin_header.php';
require ZBP_PATH . 'zb_system/admin/admin_top.php';
?>
<style>
.np-brandbar{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid #e6e9ef;border-radius:10px;padding:16px 20px;margin:0 0 14px}
.np-brandbar .np-bl{width:40px;height:40px;border-radius:10px;display:grid;place-items:center;background:linear-gradient(135deg,#ff8a3d,#ff5a00);box-shadow:0 8px 18px -10px rgba(255,106,0,.9)}
.np-brandbar .np-bl svg{width:22px;height:22px;fill:#fff}
.np-brandbar .np-bn{font-size:19px;font-weight:800;color:#ff6a00;letter-spacing:.5px}
.np-brandbar .np-bv{background:#fff1e8;color:#e95f00;border:1px solid #ffd3b5;border-radius:20px;padding:2px 10px;font-size:12px;font-weight:600}
.np-brandbar .np-bd{color:#8a919c;font-size:12.5px;margin-left:auto}
.np-shell{display:flex;gap:16px;align-items:flex-start}
.np-side{flex:0 0 210px;background:#fff;border:1px solid #e3e6ec;border-radius:10px;padding:10px 8px;position:sticky;top:8px;max-height:calc(100vh - 24px);overflow:auto}
.np-main{flex:1;min-width:0}
.np-search{position:relative;margin:2px 2px 8px}
.np-search input{width:100%;box-sizing:border-box;padding:7px 9px 7px 27px;border:1px solid #dfe2e8;border-radius:7px;font-size:12.5px;background:#fafbfc;outline:none}
.np-search input:focus{border-color:#ffb27a;background:#fff}
.np-search i{position:absolute;left:8px;top:8px;width:12px;height:12px;border:2px solid #b9bec8;border-radius:50%;display:block}
.np-search i:after{content:'';position:absolute;left:9px;top:8px;width:5px;height:2px;background:#b9bec8;transform:rotate(45deg)}
.np-ng{margin-top:12px;padding-top:10px;border-top:1px solid #f0f2f6}
.np-ng:first-child{margin-top:0;padding-top:0;border-top:0}
.np-ng-t{display:flex;align-items:center;gap:7px;font-size:12.5px;color:#2f3542;font-weight:700;padding:0 9px 6px;letter-spacing:0}
.np-ng-t:before{content:'';display:block;width:3px;height:12px;border-radius:2px;background:#ff6a00;flex:0 0 auto}
.np-tab{display:flex;width:100%;align-items:center;justify-content:space-between;gap:6px;border:0;background:none;color:#4a5060;border-radius:6px;padding:7px 9px;font-size:13px;cursor:pointer;text-align:left;line-height:1.4}
.np-tab:hover{background:#f6f7fa}
.np-tab.is-on{background:#fff1e8;color:#e95f00;font-weight:600}
.np-tab .np-tb-n{font-size:11px;color:#e95f00;background:#fff;border:1px solid #ffd3b5;border-radius:9px;padding:0 6px;font-weight:600}
.np-tab.is-dim{opacity:.45}
.np-subs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 14px;padding-bottom:12px;border-bottom:1px solid #eef0f4}
.np-sub{position:relative;border:1px solid #e3e6ec;background:#fff;color:#4a5060;border-radius:20px;padding:7px 15px;font-size:13px;cursor:pointer;line-height:1.2}
.np-sub:hover{border-color:#ffb27a;color:#e95f00}
.np-sub.is-on{background:#ff6a00;border-color:#ff6a00;color:#fff;font-weight:600;box-shadow:0 2px 8px rgba(255,106,0,.22)}
.np-subdot{display:inline-block;width:6px;height:6px;border-radius:50%;background:#ff6a00;margin-left:6px;vertical-align:2px}
.np-sub.is-on .np-subdot{background:#fff}
.np-subpane{display:none}
.np-subpane.is-on{display:block}
.np-subtip{display:flex;gap:8px;align-items:flex-start;background:#fff8f1;border:1px solid #ffe0c7;border-left:3px solid #ff6a00;border-radius:6px;padding:9px 12px;margin:0 0 12px;font-size:12.5px;color:#8a5a34;line-height:1.75}
.np-subtip b{flex:0 0 auto;color:#e95f00;font-weight:700}
.np-pane.is-search .np-subpane{display:block}
.np-pane.is-search .np-subs{display:none}
.np-desc{border-left:3px solid #ffb27a;padding-left:10px}
.np-adv{margin:14px 0 0;border:1px solid #ffd3b5;border-radius:8px;background:#fffaf5;overflow:hidden}
.np-adv>summary{display:flex;align-items:center;gap:8px;cursor:pointer;padding:10px 12px;font-size:13px;color:#b95300;font-weight:600;outline:none;list-style:none;background:#fff4e8}
.np-adv>summary::-webkit-details-marker{display:none}
.np-adv>summary::marker{content:''}
.np-adv>summary:before{content:'▸';color:#ff6a00;font-size:12px;transition:transform .15s}
.np-adv[open]>summary:before{transform:rotate(90deg)}
.np-adv>summary:hover{background:#ffe9d5}
.np-adv[open]>summary{border-bottom:1px solid #ffe3cc;color:#a84b00}
.np-adv-n{background:#ff6a00;color:#fff;border-radius:9px;padding:1px 8px;font-size:11.5px;font-weight:700}
.np-adv-hint{margin-left:auto;color:#c98a55;font-size:12px;font-weight:400}
.np-adv .np-r{border-bottom:0;padding:0 12px}
.np-adv .np-r:first-of-type{padding-top:6px}
.np-setup{border:1px solid #ffd3b5;background:linear-gradient(180deg,#fff8f1,#fff);border-radius:10px;padding:12px 14px;margin:0 0 14px}
.np-setup-h{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.np-setup-h b{font-size:14px;color:#c25a00}
.np-setup-x{margin-left:auto;border:0;background:none;color:#9ca2ae;font-size:12px;cursor:pointer}
.np-setup-x:hover{color:#e95f00}
.np-setup-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.np-step{display:flex;flex-direction:column;gap:3px;align-items:flex-start;text-align:left;border:1px solid #f0e3d6;background:#fff;border-radius:8px;padding:10px 12px;cursor:pointer;font-size:12.5px;color:#6b7280}
.np-step:hover{border-color:#ffb27a;box-shadow:0 2px 8px rgba(255,106,0,.08)}
.np-step i{font-style:normal;width:18px;height:18px;line-height:18px;text-align:center;background:#ff6a00;color:#fff;border-radius:50%;font-size:11px;font-weight:700}
.np-step b{color:#3d434e;font-size:13px}
@media (max-width:1000px){.np-shell{display:block}.np-side{position:static;max-height:none;margin-bottom:12px}.np-setup-steps{grid-template-columns:1fr}}
.np-pane{display:none}
.np-pane.is-on{display:block}
.np-g{margin:0 0 16px;border:1px solid #e3e6ec;border-radius:8px;overflow:hidden;background:#fff}
.np-g>h3{margin:0;padding:11px 16px;font-size:14px;background:#f7f8fa;border-bottom:1px solid #e3e6ec;color:#22262e}
.np-g>.np-desc{padding:9px 16px 0;color:#8a919c;font-size:12.5px;line-height:1.7}
.np-g>.np-c{padding:8px 16px 16px}
.np-r{display:flex;align-items:flex-start;gap:16px;padding:11px 0;border-bottom:1px dashed #eef0f4}
.np-r:last-child{border-bottom:0}
.np-grp{--np-gc:#ff6a00;border:1px solid #e3e7ef;border-left:3px solid var(--np-gc);border-radius:8px;background:#fafbfd;padding:4px 16px 8px;margin:10px 0 14px}
.np-grp-h{display:flex;flex-direction:column;align-items:flex-start;gap:4px;padding:10px 0 8px;border-bottom:1px solid #eef0f4;margin-bottom:2px}
.np-grp-h b{font-size:13px;color:var(--np-gc);font-weight:700}
.np-grp-h span{font-size:12px;color:#9ca2ae;line-height:1.6}
.np-grp-orange{--np-gc:#e95f00;background:#fffaf5;border-color:#f5e2d2}
.np-grp-blue{--np-gc:#1f6feb;background:#f7faff;border-color:#dbe6f8}
.np-grp-green{--np-gc:#1a8f5a;background:#f5fbf7;border-color:#d8ecdf}
.np-grp-purple{--np-gc:#6f42c1;background:#faf7ff;border-color:#e5dcf8}
.np-grp-gray{--np-gc:#5b6472;background:#f8f9fb;border-color:#e4e7ec}
.np-grp{border-left-color:var(--np-gc)}
.np-grp .np-r>.np-l{color:#4a515d}
.np-grp .np-r{border-bottom:1px dashed #eef0f4}
.np-grp .np-r:last-child{border-bottom:0}
.np-r>.np-l{flex:0 0 170px;color:#3d434e;font-size:13px;padding-top:7px}
.np-r>.np-f{flex:1;min-width:0}
.np-r .np-help{color:#9ca2ae;font-size:12px;line-height:1.7;margin-top:6px}
.np-in,.np-set select{width:100%;max-width:460px;padding:6px 10px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px;background:#fff}
.np-adfill{display:flex;align-items:center;gap:9px;margin-top:8px;flex-wrap:wrap}
.np-adsw{width:22px;height:22px;border-radius:4px;flex:0 0 22px;box-shadow:inset 0 0 0 1px rgba(0,0,0,.12)}
.np-admeta{font-size:12.5px;color:#8a919c}
.np-set textarea{width:100%;min-height:92px;padding:8px 10px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px;line-height:1.7;font-family:Consolas,Monaco,monospace}
.np-sw{display:inline-flex;align-items:center;gap:8px;font-size:13px;color:#3d434e;padding-top:5px}
.np-imgrow{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.np-imgrow .np-in{max-width:380px}
.np-thumb{width:74px;height:46px;border:1px solid #e6e9ef;border-radius:5px;background:#f4f5f7 center/cover no-repeat;flex:0 0 auto}
.np-btn{display:inline-flex;align-items:center;gap:5px;border:1px solid #ff6a00;color:#ff6a00;background:#fff;border-radius:5px;padding:6px 12px;font-size:12.5px;cursor:pointer}
.np-btn:hover{background:#ff6a00;color:#fff}
.np-btn.ghost{border-color:#dfe2e8;color:#6b7280}
.np-btn.ghost:hover{background:#f3f4f6;color:#374151}
.np-btn.danger{border-color:#e5b4b4;color:#c0392b}
.np-btn.danger:hover{background:#c0392b;border-color:#c0392b;color:#fff}
.np-btn.solid{background:#ff6a00;color:#fff}
.np-btn.solid:hover{background:#e95f00}
.np-btn:disabled,.np-btn[disabled]{opacity:.45;cursor:not-allowed;filter:grayscale(1)}
.np-danger-box{border:1px solid #f3c2c2;background:#fff5f5;border-radius:6px;padding:10px 12px;margin:6px 0 12px;color:#8a2c2c;font-size:12.5px;line-height:1.8}
.np-danger-box b{color:#c0392b}
.np-tag-modes{display:flex;flex-wrap:wrap;gap:10px 22px;margin-bottom:10px;align-items:flex-start}
.np-tag-modes label{display:inline-flex;flex:0 0 auto;width:auto;max-width:max-content;align-items:center;gap:6px;font-size:13px;cursor:pointer;padding:2px 0}
.np-tag-modes label input{margin:0;flex:0 0 auto}
.np-tag-modes label b{font-weight:600}
.np-danger-box ul{margin:6px 0 0 18px;padding:0}
.np-confirm-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:10px 0 4px;padding:9px 12px;border:1px dashed #e8a0a0;border-radius:6px;background:#fffaf9}
.np-confirm-row label{font-size:12.5px;color:#7a3b3b}
.np-confirm-row label b{color:#c0392b}
.np-confirm-row input{flex:0 1 220px;padding:6px 9px;border:1px solid #e8b4b4;border-radius:4px;font-size:13px;background:#fff}
.np-confirm-row input.is-ok{border-color:#1e7e42;background:#f2fbf5}
.np-serp-wrap{display:flex;gap:14px;flex-wrap:wrap}
.np-serp{flex:1 1 360px;border:1px solid #e3e6ec;border-radius:8px;padding:12px 14px;background:#fff}
.np-serp h4{margin:0 0 8px;font-size:12.5px;color:#6b7280;font-weight:600;letter-spacing:.5px}
.np-serp-in{width:100%;box-sizing:border-box;padding:5px 8px;border:1px solid #dfe2e8;border-radius:4px;font-size:12.5px;margin-bottom:6px;background:#fff}
.np-serp-prev{margin-top:8px;padding:10px 12px;border:1px solid #eceff4;border-radius:8px;background:#fbfcfd}
.np-serp-t{color:#1a0dab;font-size:15px;line-height:1.5;word-break:break-all}
.np-serp-u{color:#0f7b3f;font-size:12px;margin:2px 0 3px;word-break:break-all}
.np-serp-d{color:#5f6368;font-size:12.5px;line-height:1.65;word-break:break-all}
.np-serp-meta{margin-top:6px;font-size:11.5px;color:#9ca2ae}
.np-serp-meta b{font-weight:600}
.np-serp-meta .is-over{color:#c0392b}
.np-pages-list{margin:0;padding:0;list-style:none}
.np-pages-list li{display:flex;align-items:center;gap:10px;padding:6px 0;border-bottom:1px dashed #eef0f4;font-size:12.5px}
.np-pg-name{flex:0 0 84px;color:#3d434e;font-weight:600}
.np-pg-ok{flex:0 0 auto;color:#1e7e42;background:#f0fbf4;border:1px solid #cbead6;border-radius:3px;padding:1px 6px}
.np-pg-no{flex:0 0 auto;color:#c0392b;background:#fff5f5;border:1px solid #f3c2c2;border-radius:3px;padding:1px 6px}
.np-pg-link{color:#ff6a00;text-decoration:none;word-break:break-all}
.np-pg-alias{font-size:11.5px;color:#8a919c;background:#f6f7fa;border:1px solid #eef0f4;border-radius:3px;padding:1px 6px;font-family:Consolas,Menlo,monospace}
.np-rep{border:1px solid #eef0f4;border-radius:6px;padding:10px 12px;margin-bottom:8px;background:#fcfcfd}
.np-rep .rowline{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.np-rep input{flex:1;min-width:140px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-foot-row input:nth-of-type(1){flex:0 1 200px}
.np-foot-row input:nth-of-type(2){flex:1 1 320px}
.np-rep .np-thumb{width:84px;height:47px}
.np-rep .np-thumb-sm{width:34px;height:34px;background-size:contain;background-repeat:no-repeat;background-position:center;background-color:#fff;cursor:pointer}
.np-logo-box{width:72px;height:40px;box-sizing:border-box;flex:0 0 auto;border:1px dashed #dfe2e8;border-radius:6px;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden;padding:3px}
.np-logo-box img{max-width:100%;max-height:100%;display:block;object-fit:contain}
.np-logo-box.is-empty::after{content:'+';color:#b8bfc9;font-size:18px;line-height:1}
.np-logo-box:hover{border-color:#ff6a00}
.np-brandrow .np-in-sm{max-width:150px}
.np-brandrow .np-in{max-width:140px}
.np-logo-row{display:grid;grid-template-columns:72px minmax(80px,1fr) minmax(110px,1.5fr) auto;gap:8px;align-items:center}
@media (max-width:640px){.np-logo-row{grid-template-columns:72px 1fr auto}}
.np-logo-row .np-btn{padding:0 10px;height:30px;font-size:12px;flex:0 0 auto}
.np-logo-row input[type="text"]{flex:1 1 110px;min-width:80px}
.np-brandrow input[type="file"],.np-logo-row input[type="file"]{display:none}
.np-note{padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:14px}
.np-note.ok{background:#eefbf2;border:1px solid #c9eed5;color:#1e7e42}
.np-table{width:100%;border-collapse:collapse;font-size:12.5px}
.np-table th,.np-table td{border-bottom:1px solid #eef0f4;padding:8px 10px;text-align:left}
.np-table th{background:#f7f8fa;color:#4a5060;font-weight:600}
.np-table a{color:#ff6a00}
.np-savebar{position:sticky;bottom:0;z-index:5;background:#fff;border-top:1px solid #e3e6ec;padding:12px 16px;display:flex;align-items:center;gap:14px}
.np-pane.is-on{padding-bottom:76px}
.np-slider-row .rowline .np-thumb{width:60px;height:34px}
.np-copy{cursor:pointer;color:#ff6a00;border:0;background:none;font-size:12.5px;padding:0}
.np-verline{color:#8a919c;font-size:12px}

/* 2.1.1 起：原先写在标签上的静态样式统一收编为 class */
.np-il-002535{margin-top:12px}
.np-il-04b6ab{font-size:12px;color:#6b7280}
.np-il-0998cf{margin:0 0 10px}
.np-il-0b3064{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
.np-il-1386d5{margin:0}
.np-il-168e84{flex:1;min-width:150px}
.np-il-1dfda9{width:180px}
.np-il-291674{width:300px}
.np-il-2c0bd1{margin:0 0 10px;color:#8a919c;font-size:12.5px;line-height:1.9}
.np-il-30888a{flex:0 0 56px;color:#8a919c;font-size:12.5px}
.np-il-3447b2{width:270px}
.np-il-35ff70{display:none;margin:2px 4px 6px}
.np-il-3658d0{flex:0 0 100px}
.np-il-36eedc{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.np-il-3bb4f8{margin:8px 0 6px}
.np-il-5371db{margin-top:10px}
.np-il-53896a{margin-top:0}
.np-il-57f686{flex:1;min-width:260px}
.np-il-5ef9f8{color:#1e7e42}
.np-il-66ee75{width:190px}
.np-il-6d5673{width:100%}
.np-il-729192{width:130px}
.np-il-72fafc{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.np-il-7b62ef{flex:1;min-width:240px}
.np-il-83713f{flex:1;min-width:140px}
.np-il-87f40b{background:' . $dm['bg'] . ';border:2px dashed ' . $dm['c'] . ';border-radius:8px;'
        . 'min-height:' . $dm['h'] . 'px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;'
        . 'color:' . $dm['c'] . ';font-family:\'Microsoft YaHei\',sans-serif;padding:10px;text-align:center}
.np-il-8db8d8{width:80px}
.np-il-957822{width:150px}
.np-il-9e3c4c{margin-top:6px}
.np-il-a1e601{margin:0 0 10px;background:#fff8f1;border:1px solid #ffe0c7;border-radius:6px;padding:9px 12px}
.np-il-a69329{color:#c0392b}
.np-il-aca529{margin:0 0 12px;color:#4a5060;font-size:13px;line-height:1.9}
.np-il-ad96b6{flex:0 1 230px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-il-b1732b{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.np-il-b89a77{margin-top:22px}
.np-il-c78f49{width:90px}
.np-il-cb4589{display:none}
.np-il-ced524{flex:0 0 26px;color:#b9bec8;font-size:12.5px}
.np-il-d03123{max-width:680px}
.np-il-d43169{margin-top:8px}
.np-il-d757dd{flex:0 0 190px;padding:6px 9px;border:1px solid #dfe2e8;border-radius:4px;font-size:13px}
.np-il-dbe070{font-size:14px;font-weight:700;letter-spacing:1px}
.np-il-e7bad4{margin:8px 0 10px;color:#4b5563;font-size:13px}
.np-il-ee0435{width:100px}
.np-il-f086a2{padding:9px 26px;font-size:13.5px}
.np-il-07f6e7{flex:0 1 220px;min-width:150px}
.np-il-168e84{flex:1;min-width:150px}
.np-il-3658d0{flex:0 0 100px}
.np-il-57f686{flex:1;min-width:260px}
.np-il-7b62ef{flex:1;min-width:240px}
.np-il-83713f{flex:1;min-width:140px}
.np-il-890011{flex:1;min-width:200px}
.np-il-cb4589{display:none}
</style>
<div class="np-brandbar">
  <span class="np-bl"><svg viewBox="0 0 24 24"><path d="M13.2 2 4.8 13.2h5.1L9.6 22l9-12h-5.4L13.2 2z"/></svg></span>
  <span class="np-bn">闪电 Lightning</span>
  <span class="np-bv">v<?php echo lightning_h($version); ?></span>
  <span class="np-bd">主题设置 · 前台内容与此处同步</span>
</div>
<div class="np-shell">
  <aside class="np-side">
    <div class="np-search"><i></i><input type="search" id="npSetSearch" placeholder="搜索设置，如 备案 / 幻灯 / 摘要" autocomplete="off"></div>
    <div class="np-help np-il-35ff70" id="npSearchEmpty">没有匹配的设置项，换个词试试。</div>
    <nav>
<?php foreach ($tab_groups as $np_gname => $np_gkeys) { ?>
      <div class="np-ng"><div class="np-ng-t"><?php echo lightning_h($np_gname); ?></div>
<?php foreach ($np_gkeys as $np_gtk) { ?>
        <button type="button" class="np-tab<?php echo $np_gtk === 'overview' ? ' is-on' : ''; ?>" data-tab="<?php echo $np_gtk; ?>"><span><?php echo lightning_h($tab_names[$np_gtk]); ?></span><span class="np-tb-n" hidden></span></button>
<?php } ?>
      </div>
<?php } ?>
    </nav>
  </aside>
  <div class="np-main">
<form class="np-set" id="npForm" method="post" action="" enctype="multipart/form-data">
<input type="hidden" name="csrfToken" value="<?php echo lightning_h($zbp->GetCSRFToken()); ?>">
<input type="hidden" name="np_save" value="1">
<?php if ($msg !== '') { echo lightning_mold($np_t_msg_ok, array('msg' => lightning_h($msg))); } ?>

<div class="np-pane is-on" data-pane="overview">
  <div class="np-g"><h3>概览</h3><div class="np-c">
    <p class="np-il-aca529">当前主题：<b>闪电 Lightning v<?php echo lightning_h($version); ?></b>，启用中。左边按「首页 / 列表与卡片 / 文章页 / 互动内容 / 优化与推广 / 工具」分成几组，每组就是一个页面上能看到的区域，点进去后同一件事的设置都框在一个彩色框里；一时找不到就用上面的搜索框，改完点底部「保存设置」。</p>
    <div class="np-setup" id="npSetup">
      <div class="np-setup-h"><b>第一次用？先把这三件事做掉</b><button type="button" class="np-setup-x" id="npSetupClose">不再显示</button></div>
      <div class="np-setup-steps">
        <button type="button" class="np-step" data-tab="basic"><i>1</i><b>换掉默认 LOGO</b><span>上传透明底 PNG，或只改品牌文字</span></button>
        <button type="button" class="np-step" data-tab="home"><i>2</i><b>选首页显示哪些栏目</b><span>下拉添加，顺序就是前台从上到下</span></button>
        <button type="button" class="np-step" data-tab="seo"><i>3</i><b>填首页标题和描述</b><span>搜索结果里显示的那两行字</span></button>
      </div>
    </div>
    <table class="np-table">
      <tr><th class="np-il-957822">分组</th><th>包含</th></tr>
      <tr><td>开始</td><td>概览</td></tr>
      <tr><td>首页</td><td>基础设置（LOGO、搜索框、登录注册、夜间模式、悬浮按钮、页脚全部）· 首页头图（幻灯、小图文、热点推荐）· 首页板块（栏目区块、栏目大卡、精选区、今日速览、介绍条、最新更新、排行）</td></tr>
      <tr><td>列表与卡片</td><td>卡片显示（卡片上显示哪些信息、缩略图、日期块）· 栏目页设置（每页篇数、页码数、视图切换）</td></tr>
      <tr><td>文章页</td><td>封面与标题信息 · 正文排版 · 正文图片 · 文末（上下篇、相关、评论）· 右侧栏</td></tr>
      <tr><td>互动内容</td><td>标签云 · 留言本（含留言与评论的验证方式）· 友情链接</td></tr>
      <tr><td>优化与推广</td><td>SEO（进去后按「基础设置 / 栏目页 / 内容页 / 标签页 / 搜索页 / 归档页 / 关键词与分享」横向分栏）· 广告位（六个位置各一块）</td></tr>
      <tr><td>工具</td><td>站点地图 · 缓存与维护</td></tr>
    </table>
    <p class="np-verline np-il-002535">版本：v<?php echo lightning_h($version); ?> · 更新时间见 theme.xml</p>

    <h3 class="np-il-b89a77">运行环境建议</h3>
    <p class="np-il-2c0bd1">下列几项是主题正常显示与速度的前提，装好站点后建议逐项核对一遍；多数是服务器 / 面板设置，不归主题管。</p>
    <table class="np-table">
      <tr><th class="np-il-729192">项目</th><th class="np-il-291674">建议</th><th>说明</th></tr>
      <tr><td>PHP 版本</td><td>≥ 7.2，推荐 7.4 / 8.0 / 8.1</td><td>低于 7.2 无法运行；PHP 8 已测试通过。内存建议 128M 以上</td></tr>
      <tr><td>页面压缩</td><td>Nginx <code>gzip on;</code><br><code>gzip_types text/css application/javascript application/json image/svg+xml;</code></td><td>HTML 默认就压缩。开启后首页 HTML 实测从 57KB 降到 14KB（省 75%），CSS 同样受益。宝塔面板在「网站 → 设置 → 配置文件」里加</td></tr>
      <tr><td>伪静态</td><td>走 Z-Blog 规则：<code>if (!-f $request_filename){ rewrite (.*) /index.php; }</code></td><td>不配则文章、分类等地址 404。宝塔选「zblog」伪静态即可</td></tr>
      <tr><td>404 页面</td><td>注释掉 <code>error_page 404 /404.html;</code></td><td>不注释的话，主题的 404 页会被服务器默认页替换掉。Apache 无需设置</td></tr>
      <tr><td>目录权限</td><td>运行用户（www / apache）可写：<code>zb_users/cache</code>、<code>zb_users/data</code>、<code>zb_users/theme</code>、<code>zb_users/upload</code></td><td>缓存、缩略图、图片上传、后台保存设置都依赖这几个目录</td></tr>
      <tr><td>图片格式</td><td>内置配图已用 WebP（11 张合计 526KB，原 JPEG 1.54MB）</td><td>Chrome / Edge / Firefox / Safari 14+ 均支持；如挂 CDN，建议开自动 WebP / AVIF 转换。老版本浏览器会看不到内置配图，但不影响文字与功能</td></tr>
    </table>
  </div></div>
</div>

<?php
$np_ad_demo = array(
    'ad_head'       => array('c' => '#ff6a00', 'bg' => '#fff1e8', 'h' => 90,  'name' => '顶部横幅 · 全站',            'size' => '1200×90'),
    'ad_hero'       => array('c' => '#1677ff', 'bg' => '#eaf2ff', 'h' => 90,  'name' => '首页头图下方 · 首页第1页',    'size' => '1168×90'),
    'ad_list'       => array('c' => '#00a870', 'bg' => '#e8f7f0', 'h' => 90,  'name' => '列表页插入 · 首页第2页起/栏目页', 'size' => '1168×90'),
    'ad_art_top'    => array('c' => '#722ed1', 'bg' => '#f3edff', 'h' => 250, 'name' => '文章顶部 · 文章页',            'size' => '800×250'),
    'ad_art_bottom' => array('c' => '#eb2f96', 'bg' => '#ffeaf5', 'h' => 250, 'name' => '文章底部 · 文章页',            'size' => '800×250'),
    'ad_foot'       => array('c' => '#d48806', 'bg' => '#fff8e6', 'h' => 90,  'name' => '页脚上方 · 全站',              'size' => '1200×90'),
);
$np_t_ad_demo = <<<'HTML'
<div class="np-il-87f40b"><span class="np-il-dbe070">{name} · {size}</span><span class="np-il-04b6ab">占位示例，可直接替换为真实广告代码</span></div>
HTML;
$np_ad_demo_code = array();
foreach ($np_ad_demo as $dk => $dm) {
    $np_ad_demo_code[$dk] = lightning_mold($np_t_ad_demo, array('name' => $dm['name'], 'size' => $dm['size']));
}
?>
<?php foreach ($tabs as $tk => $tab) { ?>
<div class="np-pane" data-pane="<?php echo $tk; ?>">
  <div class="np-g">
    <h3><?php echo lightning_h($tab['title']); ?></h3>
    <div class="np-desc"><?php echo lightning_h($tab['desc']); ?></div>
    <div class="np-c">
    <?php if ($tk === 'maint') {
        $np_cs = lightning_cache_stat(lightning_cache_dir('cover'));
        $np_ts = lightning_cache_stat(lightning_cache_dir('thumb'));
        $np_ps = lightning_cache_stat(lightning_cache_dir('compiled'));
        $np_hsize = function ($b) {
            $b = (float) $b;
            if ($b >= 1048576) {
                return round($b / 1048576, 1) . ' MB';
            }
            if ($b >= 1024) {
                return round($b / 1024, 1) . ' KB';
            }
            return (int) $b . ' B';
        };
    ?>
      <div class="np-r">
        <div class="np-l">缓存占用</div>
        <div class="np-f">
          <table class="np-table np-il-d03123">
            <tr><th class="np-il-957822">类型</th><th class="np-il-c78f49">文件数</th><th class="np-il-ee0435">占用</th><th>说明</th></tr>
            <tr><td>文章封面</td><td id="npCsCoverN"><?php echo (int) $np_cs['n']; ?></td><td id="npCsCoverS"><?php echo lightning_h($np_hsize($np_cs['size'])); ?></td><td>正文首图裁成的文章页大图</td></tr>
            <tr><td>卡片缩略图</td><td id="npCsThumbN"><?php echo (int) $np_ts['n']; ?></td><td id="npCsThumbS"><?php echo lightning_h($np_hsize($np_ts['size'])); ?></td><td>列表、首页、相关文章的小图</td></tr>
            <tr><td>模板编译缓存</td><td id="npCsTplN"><?php echo (int) $np_ps['n']; ?></td><td id="npCsTplS"><?php echo lightning_h($np_hsize($np_ps['size'])); ?></td><td>模板编译结果，改动模板后可清理；清空后会立即自动重建，所以数量不会归零</td></tr>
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
    <?php } ?>
    <?php
    $np_adv = isset($tab['adv']) ? (array) $tab['adv'] : array();
    $np_adv_open = false;
    $np_adv_closed = false;
    $np_subs = isset($tab['sub']) ? (array) $tab['sub'] : array();
    $np_sub_cur = '';
    if ($np_subs) {
        $np_sub_items = '';
        $np_sub_i = 0;
        foreach ($np_subs as $sk => $sv) {
            $np_sub_items .= lightning_mold($np_t_sub_btn, array(
                'on'    => $np_sub_i === 0 ? ' is-on' : '',
                'key'   => lightning_h($sk),
                'title' => lightning_h($sv['title']),
                'dot'   => $sk === 'base' ? '' : '<i class="np-subdot"></i>',
            ));
            $np_sub_i++;
        }
        echo lightning_mold($np_t_subs_box, array('items' => $np_sub_items));
    }
    foreach ($tab['fields'] as $k => $f) {
        $t = $f['t'];
        if ($t === 'pages') {
            $np_tone = !empty($f['tone']) ? ' np-grp-' . preg_replace('/[^a-z]/', '', (string) $f['tone']) : '';
            $np_grp_help = !empty($f['help']) ? lightning_mold($np_t_grp_help, array('help' => lightning_h($f['help']))) : '';
            echo lightning_mold($np_t_grp_head, array('tone' => $np_tone, 'label' => lightning_h($f['label']), 'help' => $np_grp_help));
            ?>
          <ul class="np-pages-list">
            <?php foreach (lightning_footer_page_defs() as $np_nm => $np_al) { $np_pg = lightning_footer_find_page($np_al, $np_nm); ?>
            <li>
              <span class="np-pg-name"><?php echo lightning_h($np_nm); ?></span>
              <?php if ($np_pg) { ?>
                <span class="np-pg-ok">已生成</span>
                <a class="np-pg-link" href="<?php echo lightning_h($np_pg->Url); ?>" target="_blank" rel="noopener"><?php echo lightning_h($np_pg->Url); ?></a>
                <button type="button" class="np-copy" data-copy="<?php echo lightning_h($np_pg->Url); ?>">复制</button>
              <?php } else { ?>
                <span class="np-pg-no">未生成</span>
              <?php } ?>
            </li>
            <?php } ?>
          </ul>
          <div class="rowline np-il-3bb4f8">
            <button type="button" class="np-btn solid" id="npPageSeed">生成缺失页面</button>
            <span class="np-help np-il-1386d5" id="npPageSeedLog"></span>
          </div>
            <?php
            echo $np_t_div_end;
            continue;
        }
        if ($t === 'seed') {
            ?>
      <div class="np-r">
        <div class="np-l"><?php echo lightning_h($f['label']); ?></div>
        <div class="np-f">
          <div class="rowline np-il-72fafc">
            <button type="button" class="np-btn solid" data-np-seed>给空摘要的文章补一次</button>
            <span class="np-help np-il-1386d5" id="npSeedLog"></span>
          </div>
          <div class="np-help"><?php echo lightning_h($f['help']); ?></div>
        </div>
      </div>
            <?php
            continue;
        }
        // 分组框：把同一组开关框起来，和上面的字段区分开
        if ($t === 'group_begin') {
            $np_tone = !empty($f['tone']) ? ' np-grp-' . preg_replace('/[^a-z]/', '', (string) $f['tone']) : '';
            $np_grp_help = !empty($f['help']) ? lightning_mold($np_t_grp_help, array('help' => lightning_h($f['help']))) : '';
            echo lightning_mold($np_t_grp_head, array('tone' => $np_tone, 'label' => lightning_h($f['label']), 'help' => $np_grp_help));
            continue;
        }
        if ($t === 'group_end') {
            echo $np_t_div_end;
            continue;
        }
        $val = lightning_v($cfg, $def, $k);
        $np_sub_g = isset($f['g']) ? $f['g'] : '';
        if ($np_subs && $np_sub_g !== '' && $np_sub_g !== $np_sub_cur) {
            if ($np_sub_cur !== '') {
                echo $np_t_div_end;
            }
            $np_sv = isset($np_subs[$np_sub_g]) ? $np_subs[$np_sub_g] : array('title' => $np_sub_g, 'tip' => '');
            echo lightning_mold($np_t_subpane, array(
                'on'  => $np_sub_cur === '' ? ' is-on' : '',
                'sub' => lightning_h($np_sub_g),
            ));
            if ($np_sub_g !== 'base' && !empty($np_sv['tip'])) {
                echo lightning_mold($np_t_subtip, array('tip' => lightning_h($np_sv['tip'])));
            }
            $np_sub_cur = $np_sub_g;
        }
        $np_is_adv = in_array($k, $np_adv, true);
        if ($np_is_adv && !$np_adv_open) {
            echo lightning_mold($np_t_adv_open, array('n' => count($np_adv)));
            $np_adv_open = true;
        }
        if (!$np_is_adv && $np_adv_open && !$np_adv_closed) {
            echo $np_t_details_end;
            $np_adv_closed = true;
        }
        ?>
      <div class="np-r">
        <div class="np-l"><?php echo lightning_h($f['label']); ?></div>
        <div class="np-f">
        <?php if ($t === 'switch') { ?>
          <input type="hidden" name="np_<?php echo $k; ?>" value="0">
          <label class="np-sw"><input type="checkbox" name="np_<?php echo $k; ?>" value="1" data-np-cb="<?php echo $k; ?>"<?php echo $val === '1' ? ' checked' : ''; ?>> 开启</label>
        <?php } elseif ($t === 'select') { ?>
          <select class="np-in" name="np_<?php echo $k; ?>">
            <?php foreach ($f['options'] as $ov => $ol) { echo lightning_mold($np_t_option, array('v' => lightning_h($ov), 'sel' => $val === $ov ? ' selected' : '', 'label' => lightning_h($ol))); } ?>
          </select>
        <?php } elseif ($t === 'urls') { ?>
          <div class="np-il-6d5673" id="npSubRows">
            <input type="hidden" name="np_sub_has" value="1">
            <?php
            $cur_urls = preg_split('/\r\n|\r|\n/', (string) ($val === '' ? '' : $val));
            $np_sub_pairs = array();
            for ($si = 0; $si < 2; $si++) {
                $cu = isset($cur_urls[$si]) ? trim($cur_urls[$si]) : '';
                $cp = '';
                if (strpos($cu, '|') !== false) {
                    $kv = explode('|', $cu, 2);
                    $cu = $kv[0];
                    $cp = $kv[1];
                }
                $np_sub_pairs[$si] = array($cu, $cp);
            }
            for ($si = 0; $si < 2; $si++) {
                $cu = $np_sub_pairs[$si][0];
                $cp = $np_sub_pairs[$si][1]; ?>
            <div class="np-rep">
              <div class="rowline">
                <span class="np-il-30888a">第 <?php echo $si + 1; ?> 条</span>
                <span class="np-thumb" data-np-sub-thumb="<?php echo $si; ?>" style="<?php echo $cp !== '' ? 'background-image:url(' . lightning_h(lightning_sub_prev_url($cp, $theme_url)) . ')' : ''; ?>"></span>
                <input class="np-il-890011" type="text" name="np_sub_url[]" value="<?php echo lightning_h($cu); ?>" placeholder="网址，如 /post/5356.html 或 /about.html">
                <input class="np-il-07f6e7" type="text" name="np_sub_img[]" value="<?php echo lightning_h($cp); ?>" data-np-sub-img="<?php echo $si; ?>" placeholder="封面图（可选，留空自动取首图）">
                <button type="button" class="np-btn" data-np-up="sub_new">上传</button>
                <button type="button" class="np-btn ghost" data-np-clearsub>清空封面</button>
              </div>
              <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="sub_new">
            </div>
            <?php } ?>
          </div>
        <?php } elseif ($t === 'catrows') { ?>
          <div class="np-il-6d5673" id="npCatRows">
            <input type="hidden" name="np_cat_has" value="1">
            <?php foreach ($cat_rows as $r) { ?>
            <div class="np-rep">
              <div class="rowline">
                <span class="np-ord np-il-ced524">≡</span>
                <select class="np-il-ad96b6" name="np_cat_id[]">
                  <option value="0">选择分类…</option>
                  <?php foreach ($cate_options as $cid => $clabel) { echo lightning_mold($np_t_option, array('v' => $cid, 'sel' => (int) $r['id'] === $cid ? ' selected' : '', 'label' => lightning_h($clabel))); } ?>
                </select>
                <input class="np-il-168e84" type="text" name="np_cat_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="自定义标题（留空用分类名）">
                <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
                <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddCat">+ 添加栏目</button>
          </div>
        <?php } elseif ($t === 'links') { ?>
          <div class="np-il-6d5673" id="npFootRows">
            <input type="hidden" name="np_foot_has" value="1">
            <?php foreach ($foot_rows as $r) { ?>
            <div class="np-rep rowline np-foot-row">
              <input type="text" name="np_foot_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="名称，如「关于我们」">
              <input type="text" name="np_foot_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="网址，如 /about.html（可留空）">
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddFoot">+ 添加一行</button>
          </div>
        <?php } elseif ($t === 'hoturls') { ?>
          <div class="np-il-6d5673" id="npHotRows">
            <input type="hidden" name="np_hot_has" value="1">
            <?php foreach ($hot_rows as $hi => $hu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-7b62ef" type="text" name="np_hot_url[]" value="<?php echo lightning_h($hu); ?>" placeholder="文章网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddHot">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($hot_rows, 'strlen')); ?> 条；全部删除后恢复为按阅读量自动取。</div>
          </div>
        <?php } elseif ($t === 'todayrows') { ?>
          <div class="np-il-6d5673" id="npTodayRows">
            <input type="hidden" name="np_today_has" value="1">
            <?php foreach ($today_rows as $tu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-7b62ef" type="text" name="np_today_url[]" value="<?php echo lightning_h($tu); ?>" placeholder="文章或页面网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddToday">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($today_rows, 'strlen')); ?> 条，最多 9 条；全部删除后自动取今天最新发布。</div>
          </div>
        <?php } elseif ($t === 'pickrows') { ?>
          <div class="np-il-6d5673" id="npPickRows">
            <input type="hidden" name="np_pick_has" value="1">
            <?php foreach ($pick_rows as $pu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-57f686" type="text" name="np_pick_url[]" value="<?php echo lightning_h($pu); ?>" placeholder="文章或页面网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddPick">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($pick_rows, 'strlen')); ?> 条，最多 8 条；全部删除后首页不显示精选区。</div>
          </div>
        <?php } elseif ($t === 'leadrows') { ?>
          <div class="np-il-6d5673" id="npLeadRows">
            <input type="hidden" name="np_lead_has" value="1">
            <?php foreach ($lead_rows as $r) {
                $np_lc = $r['cover'] !== '' ? (preg_match('#^(https?:)?//#i', $r['cover']) ? $r['cover'] : $theme_url . ltrim($r['cover'], '/')) : '';
            ?>
            <div class="np-rep np-lead-row">
              <div class="rowline">
                <span class="np-thumb" style="<?php echo $np_lc !== '' ? 'background-image:url(' . lightning_h($np_lc) . ')' : ''; ?>"></span>
                <select class="np-il-d757dd" name="np_lead_zone[]">
                  <option value="">选择区块…</option>
                  <?php foreach ($lead_zone_opts as $zk => $zl) { echo lightning_mold($np_t_option, array('v' => lightning_h($zk), 'sel' => $r['zone'] === $zk ? ' selected' : '', 'label' => lightning_h($zl))); } ?>
                </select>
                <input class="np-il-3658d0" type="text" name="np_lead_aid[]" value="<?php echo $r['aid'] > 0 ? (int) $r['aid'] : ''; ?>" placeholder="文章 ID">
                <input class="np-il-83713f" type="text" name="np_lead_cover[]" value="<?php echo lightning_h($r['cover']); ?>" placeholder="封面地址（可空）" data-np-lead-cover>
                <button type="button" class="np-btn" data-np-up="lead_new">上传封面</button>
                <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="lead_new">
              </div>
              <div class="rowline np-il-d43169">
                <input type="text" name="np_lead_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="自定义标题（可空，空着用文章标题）">
                <input type="text" name="np_lead_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="自定义链接（可空，如 /post/5356.html）">
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddLead">+ 添加一个区块的大卡</button>
            <div class="np-help np-il-9e3c4c">同一区块只保留一行，后填的覆盖前面的；全部删除则所有大卡都按默认取第一篇。</div>
          </div>
        <?php } elseif ($t === 'textarea') { ?>
          <textarea name="np_<?php echo $k; ?>" rows="4"><?php echo lightning_h($val); ?></textarea>
        <?php } elseif ($t === 'code') { ?>
          <textarea name="np_<?php echo $k; ?>" rows="4" spellcheck="false"><?php echo lightning_h($val); ?></textarea>
          <?php if (isset($np_ad_demo[$k])) { $dm = $np_ad_demo[$k]; ?>
          <div class="np-adfill">
            <span class="np-adsw" style="background:<?php echo lightning_h($dm['c']); ?>" title="该广告位的示例色"></span>
            <button type="button" class="np-btn" data-np-fillad="<?php echo $k; ?>">一键填充示例色块</button>
            <span class="np-admeta"><?php echo lightning_h($dm['name']); ?> · <?php echo lightning_h($dm['size']); ?></span>
          </div>
          <?php } ?>
        <?php } elseif ($t === 'logorows') { ?>
          <div class="np-il-6d5673" id="npLogoRows">
            <input type="hidden" name="np_flogo_has" value="1">
            <?php foreach ($logo_rows as $r) { ?>
            <?php $rimg_url = $r['img'] === '' ? '' : (strpos($r['img'], 'http') === 0 ? $r['img'] : $theme_url . ltrim($r['img'], '/')); ?>
            <div class="np-rep rowline np-logo-row">
              <span class="np-logo-pick"><span class="np-logo-box<?php echo $rimg_url === '' ? ' is-empty' : ''; ?>" data-np-logo-thumb title="点击换图"><?php if ($rimg_url !== '') { ?><img src="<?php echo lightning_h($rimg_url); ?>" alt="" /><?php } ?></span></span>
              <input type="hidden" name="np_flogo_img[]" value="<?php echo lightning_h($r['img']); ?>" data-np-logo-path>
              <input type="text" name="np_flogo_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="名称（可空）">
              <input type="text" name="np_flogo_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="链接，如 https://example.com">
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="logo_new">
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddLogo">+ 添加 LOGO</button>
          </div>
        <?php } elseif ($t === 'image') { ?>
          <div class="np-imgrow">
            <span class="np-thumb" data-np-thumb="<?php echo $k; ?>" style="<?php echo $val !== '' ? 'background-image:url(' . lightning_h(strpos($val, 'http') === 0 ? $val : $theme_url . ltrim($val, '/')) . ')' : ''; ?>"></span>
            <input class="np-in" type="text" name="np_<?php echo $k; ?>" value="<?php echo lightning_h($val); ?>" data-np-val="<?php echo $k; ?>" placeholder="上传后自动填入，也可手填 URL">
            <button type="button" class="np-btn" data-np-up="<?php echo $k; ?>">上传图片</button>
            <button type="button" class="np-btn danger" data-np-del="<?php echo $k; ?>">删除</button>
            <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="<?php echo $k; ?>">
          </div>
        <?php } else { ?>
          <input class="np-in" type="<?php echo $t === 'number' ? 'number' : 'text'; ?>" <?php echo $t === 'number' ? 'min="0"' : ''; ?> name="np_<?php echo $k; ?>" value="<?php echo lightning_h($val); ?>">
        <?php } ?>
        <?php if (!empty($f['help'])) { ?><div class="np-help"><?php echo lightning_h($f['help']); ?></div><?php } ?>
        </div>
      </div>
    <?php if ($tk === 'hero' && $k === 'slider_count') { ?>
      <div class="np-r">
        <div class="np-l">幻灯图片（可上传 / 增删）</div>
        <div class="np-f">
          <div id="npSliderRows">
            <?php foreach ($sl_rows as $idx => $r) {
                $np_sl_img = '';
                if ($r['path'] !== '') {
                    $np_sl_img = strpos($r['path'], 'http') === 0 ? $r['path'] : $theme_url . ltrim(lightning_webp_swap($r['path']), '/');
                }
            ?>
            <div class="np-rep np-slider-row">
              <div class="rowline">
                <span class="np-thumb" data-np-thumb="slider<?php echo $idx; ?>" style="<?php echo $np_sl_img !== '' ? 'background-image:url(' . lightning_h($np_sl_img) . ')' : ''; ?>"></span>
                <input type="text" name="np_slider_path[]" value="<?php echo lightning_h($r['path']); ?>" placeholder="图片地址（上传后自动填）" data-np-slider-path>
                <button type="button" class="np-btn" data-np-up="slider_new">上传</button>
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
              <div class="rowline np-il-d43169">
                <input type="text" name="np_slider_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="标题（留空不显示）">
                <input type="text" name="np_slider_link[]" value="<?php echo lightning_h($r['link']); ?>" placeholder="链接（留空回首页）">
              </div>
              <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="slider_new">
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddSlide">+ 添加一张幻灯</button>
          </div>
          <div class="np-help">每行：图片 + 标题 + 点击链接；留空全部删除则自动抓取最新带封面文章。上传后自动写入该行图片地址。<br>图片建议 1600×840（约 1.9:1），主体居中、四周留 5–10% 余量；手机端左右会被裁，重点别放边上。</div>
        </div>
      </div>
    <?php } ?>
    <?php }
    if ($np_subs && $np_sub_cur !== '') {
        echo $np_t_div_end;
    }
    if ($np_adv_open && !$np_adv_closed) {
        echo $np_t_details_end;
    } ?>
<?php if ($tk === 'tags') { ?>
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
<?php } ?>
<?php if ($tk === 'seo') {
    $np_seo_sep_v = lightning_v($cfg, $def, 'seo_sep');
    if (trim($np_seo_sep_v) === '') { $np_seo_sep_v = '-'; }
    $np_seo_sep_v = ' ' . trim($np_seo_sep_v) . ' ';
    ?>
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
<?php } ?>
    </div>
  </div>
</div>
<?php } ?>

<div class="np-pane" data-pane="friends">
  <div class="np-g">
    <h3>友情链接</h3>
    <div class="np-desc">直接填名称和链接，点「添加一行」增加，删除行即删除该友链。保存后在页脚上方生成独立友链区块（橙色标题 + 浅灰标签块），与页脚链接行各自独立，互不影响。显示范围可选「全站」或「仅首页」，交换友链一般要求全站可见。</div>
    <div class="np-c">
      <div class="np-r"><div class="np-l">区块标题</div><div class="np-f">
        <input class="np-in" type="text" name="np_friend_title" value="<?php echo lightning_h(lightning_v($cfg, $def, 'friend_title')); ?>">
        <div class="np-help">留空且没有友链时，前台不显示友链区块</div>
      </div></div>
      <div class="np-r"><div class="np-l">显示范围</div><div class="np-f">
        <select class="np-in" name="np_friend_scope">
          <?php $fs = lightning_v($cfg, $def, 'friend_scope'); foreach (array('all' => '全站（每页都有）', 'index' => '仅首页') as $sv => $sl) { echo lightning_mold($np_t_option, array('v' => $sv, 'sel' => $fs === $sv ? ' selected' : '', 'label' => $sl)); } ?>
        </select>
        <div class="np-help">选「全站」时，文章页、栏目页、单页底部都会输出同一块友链</div>
      </div></div>
      <div class="np-r"><div class="np-l">网站图标</div><div class="np-f">
        <input type="hidden" name="np_friend_icon" value="0">
        <label class="np-sw"><input type="checkbox" name="np_friend_icon" value="1" data-np-cb="friend_icon"<?php echo lightning_v($cfg, $def, 'friend_icon') === '1' ? ' checked' : ''; ?>> 显示</label>
        <div class="np-help">在友链文字前显示对方网站图标；开启后会向对方域名（或下面指定的接口）请求一张图片，介意加载速度可保持关闭</div>
      </div></div>
      <div class="np-r"><div class="np-l">图标来源</div><div class="np-f">
        <input class="np-in" type="text" name="np_friend_icon_api" value="<?php echo lightning_h(lightning_v($cfg, $def, 'friend_icon_api')); ?>" placeholder="留空 = 直连对方网站的 /favicon.ico">
        <div class="np-help">{host} 会替换成对方域名；留空则直连对方网站的 /favicon.ico，也可以填自己搭的图标服务地址</div>
      </div></div>
      <div class="np-r"><div class="np-l">取不到时</div><div class="np-f">
        <select class="np-in" name="np_friend_icon_fb">
          <?php $np_fb = lightning_v($cfg, $def, 'friend_icon_fb'); foreach (array('letter' => '显示域名首字母（推荐）', 'none' => '什么都不显示，只留文字') as $fv => $fl) { echo lightning_mold($np_t_option, array('v' => $fv, 'sel' => $np_fb === $fv ? ' selected' : '', 'label' => $fl)); } ?>
        </select>
        <div class="np-help">首字母方块按域名生成固定颜色，同一网站在任何页面颜色一致</div>
      </div></div>
      <div class="np-r"><div class="np-l">友链列表</div><div class="np-f" id="npFriendRows">
        <?php foreach ($fl_rows as $r) { ?>
        <div class="np-rep np-fl-row rowline">
          <input type="text" name="np_fl_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="网站名称">
          <input type="text" name="np_fl_link[]" value="<?php echo lightning_h($r['link']); ?>" placeholder="https://…">
          <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
        </div>
        <?php } ?>
        <button type="button" class="np-btn ghost" id="npAddFriend">+ 添加一行</button>
        <div class="np-help">名称和链接都填才会保存；每行生成一个友链按钮</div>
      </div></div>
    </div>
  </div>
</div>

<div class="np-pane" data-pane="sitemap">
  <div class="np-g">
    <h3>站点地图生成</h3>
    <div class="np-desc">选择范围后点生成，站点根目录只保留这一套：全站不分片，一份 sitemap.xml 装下全部文章（超过 sitemap 协议上限 50000 条才分片）；最近 1/7/30 天每份最多 2000 条，超出才分片并生成 sitemap.xml 总索引。上一次生成的其它范围文件会被清掉。</div>
    <div class="np-c">
      <div class="np-r"><div class="np-l">生成范围</div><div class="np-f">
        <select class="np-in" id="npSmSpan" name="np_sm_span">
          <?php $sp = lightning_v($cfg, $def, 'sm_span'); foreach (array('day' => '最近 1 天', 'week' => '最近 7 天', 'month' => '最近 30 天', 'all' => '全站全部生成') as $ov => $ol) { echo lightning_mold($np_t_option, array('v' => $ov, 'sel' => $sp === $ov ? ' selected' : '', 'label' => $ol)); } ?>
        </select>
        <div class="np-help">建议日常生成「最近 1 天」，每周一次「最近 7 天」，内容多时定期跑「全站全部生成」</div>
      </div></div>
      <div class="np-r"><div class="np-l">站点地址</div><div class="np-f">
        <input class="np-in" type="text" name="np_site_host" value="<?php $sh = trim((string) lightning_v($cfg, $def, 'site_host')); echo lightning_h($sh === '0' ? '' : $sh); ?>" placeholder="https://your-domain.com/">
        <div class="np-help">生成 sitemap 与后台预览用的完整地址，第一次保存会自动填好；换域名后记得改这里</div>
      </div></div>
      <div class="np-r"><div class="np-l">生成</div><div class="np-f">
        <button type="button" class="np-btn solid" id="npBuildSitemap">生成站点地图</button>
        <span class="np-help" id="npSmStatus">一份就是 sitemap.xml，超出上限才分片；生成结果见下方。</span>
      </div></div>
      <div class="np-il-d43169" id="npSmResult"></div>
      <div class="np-r np-il-5371db"><div class="np-l">当前地址</div><div class="np-f">
        <div class="np-help np-il-53896a" id="npSmLinks">
          <?php
          /* 站点根目录同一时间只会有一套：要么单个 sitemap.xml，要么分片 + sitemap.xml 索引 */
          $sm_shards = array();
          foreach (glob(ZBP_PATH . 'sitemap-*.xml') as $f) {
              if (basename($f) !== 'sitemap.xml') {
                  $sm_shards[] = $f;
              }
          }
          natsort($sm_shards);
          $sm_entry = '';
          if ($sm_shards) {
              $sm_entry = 'sitemap.xml';
          } elseif (is_file(ZBP_PATH . 'sitemap.xml')) {
              $c = (string) @file_get_contents(ZBP_PATH . 'sitemap.xml');
              if (strpos($c, '<urlset') !== false) {
                  $sm_shards = array(ZBP_PATH . 'sitemap.xml');
              }
          }
          if ($sm_shards) {
              if ($sm_entry !== '') {
                  $u = lightning_site_host() . $sm_entry;
                  echo lightning_mold($np_t_sm_entry, array('u' => lightning_h($u)));
              }
              foreach ($sm_shards as $sf) {
                  $u = lightning_site_host() . basename($sf);
                  echo lightning_mold($np_t_sm_shard, array('u' => lightning_h($u)));
              }
          } else {
              echo $np_t_sm_note;
          }
          ?>
        </div>
        <div class="np-help">每次生成只保留当前这一套：全站或没超过 2000 条的 1/7/30 天，只有一份 /sitemap.xml；超过上限才出现 sitemap-all-2.xml 之类的分片，并自动建索引。</div>
      </div></div>
    </div>
  </div>

  <div class="np-g">
    <h3>搜索引擎验证码</h3>
    <div class="np-desc">在这里填各平台给的验证值，主题会自动输出到前台 &lt;head&gt; 的验证 meta 标签。五家流程几乎一样：先在平台里添加站点 → 选「HTML 标签 / Meta 标记」验证 → 复制 content 值 → 粘到下面这里 → 保存设置 → 回平台点「验证」。验证通过后，再去下面的「提交到搜索引擎」提交 sitemap。</div>
    <div class="np-c">
      <div class="np-help np-il-a1e601">三条通用注意：① 只复制 content 后面引号里的那一串值，不要把整行 &lt;meta&gt; 标签一起粘进来；② 保存设置后必须回平台手动点一次「验证」，它不会自动通过；③ 验证要求站点能从公网访问——内网 IP、localhost、还没绑域名的新站都验不过，要等域名解析生效、外网能打开页面之后再验。</div>
      <?php foreach (array(
          'verify_baidu' => array('百度验证码', '① 打开 ziyuan.baidu.com 用百度账号登录 → ② 用户中心 → 站点管理 → 添加网站，填完整网址（要带 http:// 或 https://）→ ③ 验证方式选「HTML 标签验证」→ ④ 弹窗里会给出 content 值（形如 codeva-xxxxxx），复制引号中间那一串 → ⑤ 粘到上面，保存设置，回百度点「完成验证」。'),
          'verify_google' => array('Google 验证码', '① 打开 search.google.com/search-console 登录 Google 账号 → ② 添加资源时选「网址前缀」，不要选「网域」（网域验证要改 DNS 记录，主题帮不上）→ ③ 输入完整网址 → ④ 验证方式展开「HTML 标记」，复制 content 值（一长串字母数字）→ ⑤ 粘到上面，保存设置，回 Search Console 点「验证」。'),
          'verify_bing' => array('Bing 验证码', '① 打开 bing.com/webmasters 登录（微软账号或 Google 账号都行）→ ② 添加站点，填完整网址 → ③ 验证方式选「HTML Meta 标记」，复制 content 值（形如 msvalidate.01 后面那串 32 位字符）→ ④ 粘到上面，保存设置，回 Bing 点「验证」。如果站点已经在 Google Search Console 验证过，Bing 支持一键导入，可以连验证带站点一起搬过来，省掉这步。'),
          'verify_sogou' => array('搜狗验证码', '① 打开 zhanzhang.sogou.com 登录（QQ / 微信 / 邮箱都行）→ ② 网站管理 → 添加网站，填完整网址 → ③ 验证方式选「HTML 标签」，复制 content 值 → ④ 粘到上面，保存设置，回搜狗点「验证」。搜狗对原创内容权重给得比较足，值得花两分钟验一下。'),
          'verify_360' => array('360 验证码', '① 打开 zhanzhang.so.com 登录 → ② 站点管理 → 添加站点，填完整网址 → ③ 验证方式选「HTML 标签验证」，复制 content 值 → ④ 粘到上面，保存设置，回 360 点「验证」。360 搜索份额不高，优先级可以排在百度和必应之后。'),
      ) as $k => $f) { ?>
      <div class="np-r"><div class="np-l"><?php echo lightning_h($f[0]); ?></div><div class="np-f">
        <input class="np-in" type="text" name="np_<?php echo $k; ?>" value="<?php echo lightning_h(lightning_v($cfg, $def, $k)); ?>">
        <div class="np-help"><?php echo lightning_h($f[1]); ?></div>
      </div></div>
      <?php } ?>
    </div>
  </div>

  <div class="np-g">
    <h3>提交到搜索引擎</h3>
    <div class="np-desc">把 sitemap 地址提交到各站长平台；百度还支持主动推送，可在下方复制待推送链接。</div>
    <div class="np-c">
      <table class="np-table">
        <tr><th class="np-il-66ee75">平台</th><th>入口</th><th class="np-il-3447b2">用途</th></tr>
        <?php foreach ($submit_sites as $s) { ?>
        <tr><td><?php echo lightning_h($s[0]); ?></td><td><a href="<?php echo lightning_h($s[1]); ?>" target="_blank" rel="noopener"><?php echo lightning_h($s[1]); ?></a></td><td><?php echo lightning_h($s[2]); ?></td></tr>
        <?php } ?>
      </table>
      <div class="np-r"><div class="np-l">百度推送 token</div><div class="np-f">
        <input class="np-in" type="text" name="np_baidu_token" value="<?php echo lightning_h(lightning_v($cfg, $def, 'baidu_token')); ?>" placeholder="百度搜索资源平台 → 普通收录 → API 提交里的 token">
        <div class="np-help">获取路径：百度搜索资源平台 → 左侧「普通收录」→ 选「API 提交」→ 复制里面那串 token（形如 32 位字母数字）。填好后不用先保存，下面推送按钮会直接用输入框里的值去请求，省一步。</div>
      </div></div>
      <div class="np-r"><div class="np-l">主动推送</div><div class="np-f">
        <div class="rowline np-il-b1732b">
          <button type="button" class="np-btn solid" id="npPushRun">按今日配额推送</button>
          <span class="np-help np-il-1386d5" id="npPushLog"></span>
        </div>
        <div class="np-help">点一下，主题先问百度今天还剩多少条配额，再按剩余数量挑最新发布的文章推过去，推完直接告诉你成功几条、还剩几条。新站配额通常一天只有 10 条上下，推完就等明天；同一批文章重复推百度会直接忽略，白占配额。</div>
      </div></div>
      <div class="np-r"><div class="np-l">链接清单（手动提交用）</div><div class="np-f">
        <div class="rowline np-il-36eedc">
          <button type="button" class="np-btn ghost" id="npGetPush">生成最近 500 条链接</button>
          <button type="button" class="np-btn ghost" data-copy-target="npPushBox">复制全部</button>
        </div>
        <textarea class="np-il-d43169" id="npPushBox" rows="6" placeholder="点上方按钮生成，每行一条 URL" readonly></textarea>
        <div class="np-help">给不想用接口、想手动提交的人准备的：生成后复制走，粘到百度「普通收录 → 手动提交」或其他站长平台。</div>
      </div></div>
    </div>
  </div>
</div>

<div class="np-savebar">
  <button type="submit" class="np-btn solid np-il-f086a2">保存设置</button>
  <span class="np-verline">图片上传 / 删除、站点地图生成即时生效；其余改动保存后前台刷新可见。</span>
</div>
</form>
  </div>
</div>
<script>
let NP_AD_DEMO = <?php echo json_encode($np_ad_demo_code, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
(function () {
  let form = document.getElementById('npForm');
  let csrf = form.querySelector('input[name=csrfToken]').value;
  let ajaxUrl = location.href.split('#')[0];

  function post(data) {
    let fd = new FormData();
    fd.append('csrfToken', csrf);
    for (let k in data) { if (k !== 'file') fd.append(k, data[k]); }
    if (data.file) fd.append('file', data.file);
    return fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.text(); })
      .then(function (t) {
        try { return JSON.parse(t); } catch (e) { throw new Error('服务器返回异常：' + t.replace(/\s+/g, ' ').slice(0, 90)); }
      });
  }
  function fail(e) { alert((e && e.message) ? e.message : '上传失败，请稍后重试'); }
  function fmtSize(b) {
    b = Number(b) || 0;
    if (b >= 1048576) return (b / 1048576).toFixed(1) + ' MB';
    if (b >= 1024) return (b / 1024).toFixed(1) + ' KB';
    return Math.round(b) + ' B';
  }
  function applyCacheStat(st) {
    if (!st) return;
    let map = { cover: ['npCsCoverN', 'npCsCoverS'], thumb: ['npCsThumbN', 'npCsThumbS'], compiled: ['npCsTplN', 'npCsTplS'] };
    for (let k in map) {
      if (!st[k]) continue;
      let n = document.getElementById(map[k][0]), s = document.getElementById(map[k][1]);
      if (n) n.textContent = st[k].n;
      if (s) s.textContent = fmtSize(st[k].size);
    }
  }
  function setThumb(field, url) {
    let t = document.querySelector('[data-np-thumb="' + field + '"]');
    if (t) t.style.backgroundImage = url ? 'url(' + url + ')' : '';
  }
  /* 页签 */
  let tabs = document.querySelectorAll('.np-tab');
  let panes = document.querySelectorAll('.np-pane');
  let curTab = 'overview';
  function showTab(name) {
    curTab = name;
    tabs.forEach(function (b) { b.classList.toggle('is-on', b.getAttribute('data-tab') === name); });
    panes.forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-pane') === name); });
    try { localStorage.setItem('np-set-tab', name); } catch (e) {}
  }
  tabs.forEach(function (b) { b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); try { window.scrollTo(0, 0); } catch (e) {} }); });

  /* 页内二级分栏（如 SEO 的基础设置 / 栏目页 / 内容页 …） */
  document.querySelectorAll('.np-sub').forEach(function (b) {
    b.addEventListener('click', function () {
      let pane = b.closest('.np-pane');
      if (!pane) return;
      pane.querySelectorAll('.np-sub').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      let key = b.getAttribute('data-sub');
      pane.querySelectorAll('.np-subpane').forEach(function (p) { p.classList.toggle('is-on', p.getAttribute('data-sub') === key); });
    });
  });
  let saved = null;
  try { saved = localStorage.getItem('np-set-tab'); } catch (e) {}
  if (saved) showTab(saved);

  /* 设置搜索：跨页签统计命中数，当前页没命中就跳到第一个有命中的页签 */
  let searchBox = document.getElementById('npSetSearch');
  let searchEmpty = document.getElementById('npSearchEmpty');
  function lightningScan(q) {
    let counts = {}, order = [], total = 0;
    panes.forEach(function (p) {
      let name = p.getAttribute('data-pane'), n = 0;
      p.querySelectorAll('.np-r').forEach(function (r) {
        let hit = !q || r.textContent.toLowerCase().indexOf(q) >= 0;
        r.style.display = hit ? '' : 'none';
        if (q && hit) n++;
      });
      if (q && n) { counts[name] = n; order.push(name); total += n; }
      else if (q) counts[name] = 0;
    });
    tabs.forEach(function (b) {
      let k = b.getAttribute('data-tab'), badge = b.querySelector('.np-tb-n');
      if (badge) {
        if (q && counts[k]) { badge.textContent = counts[k]; badge.hidden = false; }
        else { badge.hidden = true; }
      }
      b.classList.toggle('is-dim', !!q && !counts[k]);
    });
    return { counts: counts, order: order, total: total };
  }
  if (searchBox) {
    searchBox.addEventListener('input', function () {
      let q = searchBox.value.trim().toLowerCase();
      document.querySelectorAll('.np-adv').forEach(function (d) { d.open = !!q; });
      document.querySelectorAll('.np-pane').forEach(function (p) { p.classList.toggle('is-search', !!q); });
      let r = lightningScan(q);
      if (searchEmpty) searchEmpty.style.display = (q && !r.total) ? '' : 'none';
      if (q && !r.counts[curTab] && r.order.length) showTab(r.order[0]);
    });
  }

  /* 首次使用引导：关掉后记住 */
  let setup = document.getElementById('npSetup');
  try { if (setup && localStorage.getItem('np-setup-hide') === '1') setup.style.display = 'none'; } catch (e) {}
  let setupClose = document.getElementById('npSetupClose');
  if (setupClose) setupClose.addEventListener('click', function () {
    if (setup) setup.style.display = 'none';
    try { localStorage.setItem('np-setup-hide', '1'); } catch (e) {}
  });

  /* 图片上传 */
  document.addEventListener('click', function (e) {
    let st = e.target.closest('.np-step');
    if (st) {
      showTab(st.getAttribute('data-tab'));
      try { window.scrollTo(0, 0); } catch (er) {}
      return;
    }
    let cc = e.target.closest('[data-np-cache]');
    if (cc) {
      let ct = cc.getAttribute('data-np-cache');
      let cname = { cover: '封面缓存', thumb: '缩略图缓存', compiled: '模板编译缓存', all: '全部缓存' }[ct] || '缓存';
      if (ct === 'all' && !confirm('清空全部缓存？原图和文章内容不受影响。')) return;
      cc.disabled = true;
      post({ np_ajax: 'cacheclear', type: ct }).then(function (r) {
        cc.disabled = false;
        if (!r.ok) { alert(r.msg || '清理失败'); return; }
        applyCacheStat(r.stat);
        let log = document.getElementById('npCacheLog');
        let msg = '已清理' + cname + ' ' + r.deleted + ' 个文件';
        if (r.rebuilt > 0) msg += '；模板编译缓存已自动重建 ' + r.rebuilt + ' 个，所以上面数量不是 0，属正常';
        if (log) log.textContent = msg;
      }).catch(function (err) { cc.disabled = false; fail(err); });
      return;
    }
    let sd = e.target.closest('[data-np-seed]');
    if (sd) {
      let slog = document.getElementById('npSeedLog');
      let total = 0, round = 0, t0 = Date.now();
      let step = function () {
        round++;
        post({ np_ajax: 'seedintro' }).then(function (r) {
          if (!r.ok) { sd.disabled = false; alert(r.msg || '补摘要失败'); return; }
          total += r.done;
          if (r.left > 0 && round < 30 && (Date.now() - t0) < 120000) {
            if (slog) slog.textContent = '进行中：已补 ' + total + ' 篇，还剩 ' + r.left + ' 篇…';
            step();
            return;
          }
          sd.disabled = false;
          let msg = '这次补了 ' + total + ' 篇';
          if (r.left > 0) msg += '；还剩 ' + r.left + ' 篇，隔一会儿再点一次（每次最多跑 30 批，避免长时间占服务器）';
          else msg += '；空摘要已全部补完';
          if (slog) slog.textContent = msg;
        }).catch(function (err) { sd.disabled = false; fail(err); });
      };
      sd.disabled = true;
      step();
      return;
    }
    let up = e.target.closest('[data-np-up]');
    if (up) {
      let field = up.getAttribute('data-np-up');
      let row = up.closest('.np-rep');
      let input = row ? row.querySelector('[data-np-file]') : document.querySelector('[data-np-file="' + field + '"]');
      if (input) {
        input.value = '';
        input.click();
      } else { alert('没有找到文件选择框，请刷新页面重试'); }
      return;
    }
    let del = e.target.closest('[data-np-del]');
    if (del) {
      let f = del.getAttribute('data-np-del');
      if (!confirm('删除这张图片？本地文件会一起删除并恢复默认值。')) return;
      post({ np_ajax: 'delete', np_field: f }).then(function (r) {
        if (r.ok) {
          let inp = document.querySelector('[data-np-val="' + f + '"]');
          if (inp) inp.value = '';
          setThumb(f, '');
        } else { alert(r.msg || '删除失败'); }
      }).catch(fail);
      return;
    }
    let cs = e.target.closest('[data-np-clearsub]');
    if (cs) {
      let srow = cs.closest('.np-rep');
      if (!srow) return;
      let sInp = srow.querySelector('[data-np-sub-img]');
      let sPath = sInp ? sInp.value.trim() : '';
      let sDone = function () {
        if (sInp) sInp.value = '';
        let st = srow.querySelector('[data-np-sub-thumb]');
        if (st) st.style.backgroundImage = '';
      };
      if (sPath && sPath.indexOf('img/custom/') !== -1) {
        if (!confirm('清空这一行的封面？本地图片文件会一起删除，网址保留。')) return;
        post({ np_ajax: 'deletefile', path: sPath }).then(sDone).catch(fail);
        return;
      }
      sDone();
      return;
    }
    let lu = e.target.closest('[data-np-logo-up], [data-np-logo-thumb]');
    if (lu) {
      let lrow = lu.closest('.np-rep');
      let lfi = lrow ? lrow.querySelector('[data-np-file="logo_new"]') : null;
      if (lfi) lfi.click();
      return;
    }
    let rm = e.target.closest('[data-np-rmrow]');
    if (rm) {
      let row = rm.closest('.np-rep');
      if (!row) return;
      let sp = row.querySelector('[data-np-slider-path]');
      let val = sp ? sp.value.trim() : '';
      if (val && val.indexOf('img/custom/') !== -1) {
        if (!confirm('删除这一行？本地图片文件也会一起删除。')) return;
        post({ np_ajax: 'deletefile', path: val }).then(function () { row.parentNode.removeChild(row); });
        return;
      }
      row.parentNode.removeChild(row);
    }
  });
  document.addEventListener('change', function (e) {
    let inp = e.target.closest('[data-np-file]');
    if (!inp || !inp.files || !inp.files[0]) return;
    let field = inp.getAttribute('data-np-file');
    let row = inp.closest('.np-rep');
    let file = inp.files[0];
    let ext = (file.name.split('.').pop() || '').toLowerCase();
    inp.value = '';
    let fr = new FileReader();
    fr.onload = function () {
      post({ np_ajax: 'upload64', np_field: field, data: fr.result, ext: ext }).then(function (r) {
        if (!r.ok) { alert(r.msg || '上传失败'); return; }
        if (field === 'slider_new') {
          if (row) {
            let p = row.querySelector('[data-np-slider-path]');
            if (p) p.value = r.path;
          }
        } else if (field === 'sub_new') {
          if (row) {
            let si = row.querySelector('[data-np-sub-img]');
            if (si) si.value = r.path;
          }
        } else if (field === 'logo_new') {
          if (row) {
            let lp = row.querySelector('[data-np-logo-path]');
            if (lp) lp.value = r.path;
            let lt = row.querySelector('[data-np-logo-thumb]');
            if (lt) {
              lt.classList.remove('is-empty');
              lt.innerHTML = '<img src="' + r.url + '" alt="" />';
            }
          }
        } else if (field === 'lead_new') {
          if (row) {
            let lc = row.querySelector('[data-np-lead-cover]');
            if (lc) lc.value = r.path;
          }
        } else {
          let v = document.querySelector('[data-np-val="' + field + '"]');
          if (v) v.value = r.path;
        }
        setThumb(field === 'slider_new' ? 'slider' : field, r.url);
        if (field === 'slider_new' && row) {
          let th = row.querySelector('.np-thumb');
          if (th) th.style.backgroundImage = 'url(' + r.url + ')';
        }
        if (field === 'lead_new' && row) {
          let thL = row.querySelector('.np-thumb');
          if (thL) thL.style.backgroundImage = 'url(' + r.url + ')';
        }
        if (field === 'sub_new' && row) {
          let th2 = row.querySelector('[data-np-sub-thumb]');
          if (th2) th2.style.backgroundImage = 'url(' + r.url + ')';
        }
      }).catch(fail);
    };
    fr.onerror = function () { alert('读取本地图片失败，请换一张试试'); };
    fr.readAsDataURL(file);
  });

  let addLogo = document.getElementById('npAddLogo');
  if (addLogo) addLogo.addEventListener('click', function () {
    document.getElementById('npLogoRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline np-logo-row"><span class="np-logo-pick"><span class="np-logo-box is-empty" data-np-logo-thumb title="点击换图"></span></span><input type="hidden" name="np_flogo_img[]" value="" data-np-logo-path><input type="text" name="np_flogo_name[]" placeholder="名称（可空）"><input type="text" name="np_flogo_url[]" placeholder="链接，如 https://example.com"><button type="button" class="np-btn danger" data-np-rmrow>删除</button><input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="logo_new"></div>');
  });

  let addToday = document.getElementById('npAddToday');
  if (addToday) addToday.addEventListener('click', function () {
    document.getElementById('npTodayRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline"><span class="np-ord np-il-ced524">≡</span><input class="np-il-7b62ef" type="text" name="np_today_url[]" placeholder="文章或页面网址，如 /post/5356.html"><button type="button" class="np-btn ghost" data-np-up-row>上移</button><button type="button" class="np-btn ghost" data-np-down-row>下移</button><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  let addLead = document.getElementById('npAddLead');
  if (addLead) addLead.addEventListener('click', function () {
    let zones = <?php echo json_encode((object) $lead_zone_opts, JSON_UNESCAPED_UNICODE); ?>;
    let opts = '<option value="">选择区块…</option>';
    for (let zk in zones) { opts += '<option value="' + zk + '">' + zones[zk] + '</option>'; }
    let html = '<div class="np-rep np-lead-row">' +
      '<div class="rowline"><span class="np-thumb"></span>' +
      '<select class="np-il-d757dd" name="np_lead_zone[]">' + opts + '</select>' +
      '<input class="np-il-3658d0" type="text" name="np_lead_aid[]" placeholder="文章 ID">' +
      '<input class="np-il-83713f" type="text" name="np_lead_cover[]" placeholder="封面地址（可空）" data-np-lead-cover>' +
      '<button type="button" class="np-btn" data-np-up="lead_new">上传封面</button>' +
      '<input class="np-il-cb4589" type="file" accept="image/*" data-np-file="lead_new"></div>' +
      '<div class="rowline np-il-d43169"><input type="text" name="np_lead_title[]" placeholder="自定义标题（可空，空着用文章标题）"><input type="text" name="np_lead_url[]" placeholder="自定义链接（可空，如 /post/5356.html）"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div></div>';
    document.getElementById('npLeadRows').insertAdjacentHTML('beforeend', html);
  });

  /* 幻灯 / 友链 增行 */
  let addSlide = document.getElementById('npAddSlide');
  if (addSlide) addSlide.addEventListener('click', function () {
    let html = '<div class="np-rep np-slider-row">' +
      '<div class="rowline"><span class="np-thumb"></span><input type="text" name="np_slider_path[]" placeholder="图片地址（上传后自动填）" data-np-slider-path><button type="button" class="np-btn" data-np-up="slider_new">上传</button><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>' +
      '<div class="rowline np-il-d43169"><input type="text" name="np_slider_title[]" placeholder="标题（留空不显示）"><input type="text" name="np_slider_link[]" placeholder="链接（留空回首页）"></div>' +
      '<input class="np-il-cb4589" type="file" accept="image/*" data-np-file="slider_new"></div>';
    document.getElementById('npSliderRows').insertAdjacentHTML('beforeend', html);
  });
  let addFriend = document.getElementById('npAddFriend');
  if (addFriend) addFriend.addEventListener('click', function () {
    document.getElementById('npFriendRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep np-fl-row rowline"><input type="text" name="np_fl_name[]" placeholder="网站名称"><input type="text" name="np_fl_link[]" placeholder="https://…"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  let addFoot = document.getElementById('npAddFoot');
  if (addFoot) addFoot.addEventListener('click', function () {
    document.getElementById('npFootRows').insertAdjacentHTML('beforeend',
      '<div class="np-rep rowline np-foot-row"><input type="text" name="np_foot_name[]" placeholder="名称，如「关于我们」"><input type="text" name="np_foot_url[]" placeholder="网址，如 /about.html（可留空）"><button type="button" class="np-btn danger" data-np-rmrow>删除</button></div>');
  });

  /* 首页栏目区块：添加栏目 / 上移 / 下移 */
  let addHot = document.getElementById('npAddHot');
  if (addHot) addHot.addEventListener('click', function () {
    let box = document.getElementById('npHotRows');
    let btn = document.getElementById('npAddHot');
    let html = '<div class="np-rep rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<input class="np-il-7b62ef" type="text" name="np_hot_url[]" placeholder="文章网址，如 /post/5356.html">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  let addPick = document.getElementById('npAddPick');
  if (addPick) addPick.addEventListener('click', function () {
    let box = document.getElementById('npPickRows');
    let btn = document.getElementById('npAddPick');
    let html = '<div class="np-rep rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<input class="np-il-57f686" type="text" name="np_pick_url[]" placeholder="文章或页面网址，如 /post/5356.html">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  let addCat = document.getElementById('npAddCat');
  if (addCat) addCat.addEventListener('click', function () {
    let opts = '<option value="0">选择分类…</option>';
    let list = <?php $o = array();
        $opt_tpl = '<option value="%s">%s</option>';
        foreach ($cate_options as $cid => $clabel) {
            $o[] = sprintf($opt_tpl, $cid, lightning_h($clabel));
        }
        echo json_encode(implode('', $o), JSON_UNESCAPED_UNICODE); ?>;
    let box = document.getElementById('npCatRows');
    let btn = document.getElementById('npAddCat');
    let html = '<div class="np-rep"><div class="rowline">' +
      '<span class="np-ord np-il-ced524">≡</span>' +
      '<select class="np-il-ad96b6" name="np_cat_id[]">' + opts + list + '</select>' +
      '<input class="np-il-168e84" type="text" name="np_cat_title[]" placeholder="自定义标题（留空用分类名）">' +
      '<button type="button" class="np-btn ghost" data-np-up-row>上移</button>' +
      '<button type="button" class="np-btn ghost" data-np-down-row>下移</button>' +
      '<button type="button" class="np-btn danger" data-np-rmrow>删除</button>' +
      '</div></div>';
    if (btn) { btn.insertAdjacentHTML('beforebegin', html); }
    else if (box) { box.insertAdjacentHTML('beforeend', html); }
  });
  document.addEventListener('click', function (e) {
    let up = e.target.closest('[data-np-up-row]');
    let dn = e.target.closest('[data-np-down-row]');
    if (!up && !dn) return;
    let row = e.target.closest('.np-rep');
    if (!row) return;
    let rows = row.parentNode.querySelectorAll('.np-rep');
    let idx = Array.prototype.indexOf.call(rows, row);
    if (up && idx > 0) {
      row.parentNode.insertBefore(row, rows[idx - 1]);
    } else if (dn && idx >= 0 && idx < rows.length - 1) {
      row.parentNode.insertBefore(rows[idx + 1], row);
    }
  });

  /* 标签库清理 */
  let tagAuditBox = document.getElementById('npTagAudit');
  function tagAuditRender(a) {
    if (!tagAuditBox) return;
    tagAuditBox.innerHTML = '当前共 <b>' + a.total + '</b> 个标签：0 篇 <b>' + a.zero + '</b> 个，仅 1 篇 <b>' + a.solo + '</b> 个，疑似乱码 <b>' + a.garbled + '</b> 个。';
    document.getElementById('npTagNZero').textContent = a.zero;
    document.getElementById('npTagNSolo').textContent = a.solo;
    document.getElementById('npTagNGarbled').textContent = a.garbled;
    let g = document.getElementById('npTagLog');
    if (g && a.sample_garbled.length) g.textContent = '乱码样例：' + a.sample_garbled.join('、');
  }
  function tagAudit() {
    if (!tagAuditBox) return;
    post({ np_ajax: 'tagaudit' }).then(function (r) {
      if (r.ok) { tagAuditRender(r.audit); } else { tagAuditBox.textContent = '统计失败'; }
    }).catch(function () { tagAuditBox.textContent = '统计失败，请刷新重试'; });
  }
  if (tagAuditBox) tagAudit();
  let tagScan = document.getElementById('npTagScan');
  if (tagScan) tagScan.addEventListener('click', function () { tagAuditBox.textContent = '正在统计…'; tagAudit(); });
  let tagRun = document.getElementById('npTagRun');
  let tagConfirm = document.getElementById('npTagConfirm');
  let tagPhrase = '删除后无法恢复';
  function tagGate() {
    let ok = !!tagConfirm && tagConfirm.value.trim() === tagPhrase;
    if (tagRun) tagRun.disabled = !ok;
    if (tagConfirm) tagConfirm.classList.toggle('is-ok', ok);
    return ok;
  }
  if (tagConfirm) tagConfirm.addEventListener('input', tagGate);
  if (tagRun) tagGate();
  if (tagRun) tagRun.addEventListener('click', function () {
    if (!tagGate()) { alert('请先输入「' + tagPhrase + '」再执行清理'); return; }
    let modes = [];
    document.querySelectorAll('[data-tagmode]').forEach(function (c) { if (c.checked) modes.push(c.getAttribute('data-tagmode')); });
    if (!modes.length) { alert('请先勾选要清理的项目'); return; }
    let names = { zero: '0 篇标签', solo: '仅 1 篇标签', garbled: '疑似乱码标签' };
    let nums = { zero: 'npTagNZero', solo: 'npTagNSolo', garbled: 'npTagNGarbled' };
    let desc = modes.map(function (m) {
      let n = document.getElementById(nums[m]);
      return names[m] + ' ' + (n ? n.textContent : '?') + ' 个';
    }).join('、');
    let log = document.getElementById('npTagLog');
    if (!confirm('即将删除：' + desc + '。\n删除后无法恢复，被删标签会从标签云、文章页标签胶囊和标签链接中消失（文章本身不删）。\n确定继续？')) return;
    tagRun.disabled = true;
    let total = 0;
    if (log) log.textContent = '开始清理…';
    (function step() {
      post({ np_ajax: 'tagpurge', modes: modes.join(','), confirm: tagPhrase }).then(function (r) {
        if (!r.ok) { tagRun.disabled = false; if (log) log.textContent = r.msg || '清理失败'; return; }
        total += r.deleted;
        if (log) log.textContent = '已删除 ' + total + ' 个标签，队列中还有 ' + r.left + ' 个…';
        if (r.left > 0) { setTimeout(step, 60); }
        else {
          tagRun.disabled = false;
          if (log) log.textContent = '清理完成，共删除 ' + total + ' 个标签。前台标签云刷新即可看到结果。';
          if (tagConfirm) { tagConfirm.value = ''; tagGate(); }
          tagAudit();
        }
      }).catch(function () { tagRun.disabled = false; if (log) log.textContent = '清理中断，请重试（已删除的部分不会回滚）'; });
    })();
  });

  /* SEO 预览（栏目页 / 内容页） */
  (function () {
    let catBox = document.getElementById('npPrevCatT');
    if (!catBox) return;
    let siteName = <?php echo json_encode((string) $zbp->name); ?>;
    let siteHost = <?php echo json_encode((string) lightning_site_host()); ?>;
    let sepTpl = <?php echo json_encode($np_seo_sep_v); ?>;
    function fv(name, fb) {
      let el = document.querySelector('[name="np_' + name + '"]');
      if (!el) return fb;
      let v = (el.value || '').trim();
      return v === '' ? fb : v;
    }
    function fill(tpl, map) {
      if (!tpl) return '';
      return tpl.replace(/\{(site|sep|cate|title|tags|tag|q|author|date|count|n)\}/g, function (m, k) { return map[k] === undefined ? '' : map[k]; }).replace(/\s+/g, ' ').trim();
    }
    function elv(id) { let e = document.getElementById(id); return e ? (e.value || '').trim() : ''; }
    function setTxt(id, s) { let e = document.getElementById(id); if (e) e.textContent = s; }
    function meta(id, t, d, tl, dl) {
      let e = document.getElementById(id);
      if (!e) return;
      function seg(name, s, limit) {
        let over = s.length > limit;
        return name + ' <b class="' + (over ? 'is-over' : '') + '">' + s.length + '</b> 字' + (over ? '（建议 ≤ ' + limit + '）' : '');
      }
      e.innerHTML = seg('标题', t, tl) + ' · ' + seg('描述', d, dl);
    }
    function render() {
      let cate = elv('npPrevCatName') || '栏目名';
      let catT = fill(fv('seo_cat_title', '{cate}{sep}{site}'), { cate: cate, site: siteName, sep: sepTpl });
      let catD = fill(fv('seo_cat_desc', '{cate}栏目的最新内容与更新。'), { cate: cate, site: siteName, sep: sepTpl });
      setTxt('npPrevCatT', catT || cate);
      setTxt('npPrevCatU', siteHost + 'category-8.html');
      setTxt('npPrevCatD', catD || (cate + '栏目的最新内容与更新。'));
      meta('npPrevCatM', catT || cate, catD || (cate + '栏目的最新内容与更新。'), 30, 80);
      let artT = elv('npPrevArtTitle') || '文章标题';
      let intro = elv('npPrevArtIntro');
      let mode = fv('seo_art_desc_mode', 'auto');
      let len = parseInt(fv('seo_art_desc_len', '120'), 10); if (!len || len <= 0) len = 120;
      let artDesc = '';
      if (mode === 'content' || (mode === 'auto' && (!intro || intro.length < 10))) {
        artDesc = intro ? intro : '（无摘要时截取正文前 ' + len + ' 字）';
      } else {
        artDesc = intro;
      }
      artDesc = artDesc.slice(0, len);
      let artTitleTpl = fill(fv('seo_art_title', '{title}{sep}{site}'), { title: artT, site: siteName, sep: sepTpl, cate: cate });
      setTxt('npPrevArtT', artTitleTpl || artT);
      setTxt('npPrevArtU', siteHost + 'post-1234.html');
      setTxt('npPrevArtD', artDesc || '—');
      meta('npPrevArtM', artTitleTpl || artT, artDesc || '—', 30, 80);
      let tagN = elv('npPrevTagName') || '标签名';
      let tagT = fill(fv('seo_tag_title', '{tag}{sep}{site}'), { tag: tagN, site: siteName, sep: sepTpl });
      let tagD = fill(fv('seo_tag_desc', '{tag}标签下的最新内容与更新。'), { tag: tagN, site: siteName, sep: sepTpl });
      setTxt('npPrevTagT', tagT || tagN);
      setTxt('npPrevTagU', siteHost + 'tags-88.html');
      setTxt('npPrevTagD', tagD || (tagN + '标签下的最新内容与更新。'));
      meta('npPrevTagM', tagT || tagN, tagD || (tagN + '标签下的最新内容与更新。'), 30, 80);
      let q = elv('npPrevSearchQ') || '关键词';
      let sT = fill(fv('seo_search_title', '搜索「{q}」{sep}{site}'), { q: q, site: siteName, sep: sepTpl });
      let sD = fill(fv('seo_search_desc', '关于「{q}」的搜索结果。'), { q: q, site: siteName, sep: sepTpl });
      setTxt('npPrevSearchT', sT || ('搜索「' + q + '」'));
      setTxt('npPrevSearchU', siteHost + 'search.php?q=' + encodeURIComponent(q));
      setTxt('npPrevSearchD', sD || ('关于「' + q + '」的搜索结果。'));
      meta('npPrevSearchM', sT || ('搜索「' + q + '」'), sD || ('关于「' + q + '」的搜索结果。'), 30, 80);
    }
    ['npPrevCatName', 'npPrevArtTitle', 'npPrevArtIntro', 'npPrevTagName', 'npPrevSearchQ'].forEach(function (id) {
      let e = document.getElementById(id);
      if (e) e.addEventListener('input', render);
    });
    ['seo_cat_title', 'seo_cat_desc', 'seo_art_title', 'seo_art_desc_mode', 'seo_art_desc_len', 'seo_tag_title', 'seo_tag_desc', 'seo_search_title', 'seo_search_desc', 'seo_search_noindex'].forEach(function (n) {
      let e = document.querySelector('[name="np_' + n + '"]');
      if (e) { e.addEventListener('input', render); e.addEventListener('change', render); }
    });
    render();
  })();

  /* 三页独立页面 */
  let seedBtn = document.getElementById('npPageSeed');
  if (seedBtn) seedBtn.addEventListener('click', function () {
    let log = document.getElementById('npPageSeedLog');
    seedBtn.disabled = true;
    if (log) log.textContent = '正在创建…';
    post({ np_ajax: 'pageseed' }).then(function (r) {
      seedBtn.disabled = false;
      if (!r.ok) { if (log) log.textContent = r.msg || '创建失败'; return; }
      let msg = '创建 ' + r.created.length + ' 个，已存在 ' + r.exists.length + ' 个。';
      if (r.created.length) msg += ' 页面已建好，正文可在「页面管理」里继续改。';
      if (log) log.textContent = msg;
      setTimeout(function () { location.reload(); }, 900);
    }).catch(function () { seedBtn.disabled = false; if (log) log.textContent = '请求失败，请重试'; });
  });

  /* 站点地图 */
  let build = document.getElementById('npBuildSitemap');
  if (build) build.addEventListener('click', function () {
    build.disabled = true;
    let sel = document.getElementById('npSmSpan');
    let span = sel ? sel.value : 'all';
    let st = document.getElementById('npSmStatus');
    if (st) st.textContent = '正在生成，文章较多时需要几十秒…';
    post({ np_ajax: 'sitemap', span: span }).then(function (r) {
      build.disabled = false;
      let box = document.getElementById('npSmResult');
      if (!r.ok) { box.innerHTML = '<div class="np-note">生成失败</div>'; return; }
      let rows = '';
      r.files.forEach(function (f) {
        rows += '<tr><td>' + f.file + '</td><td>' + (f.ok ? '<b class="np-il-5ef9f8">已生成</b>' : '<b class="np-il-a69329">写入失败</b>') + '</td><td>' + f.count + '</td><td><a href="' + f.url + '" target="_blank">' + f.url + '</a></td></tr>';
      });
      box.innerHTML = '<table class="np-table"><tr><th class="np-il-1dfda9">文件</th><th class="np-il-ee0435">状态</th><th class="np-il-8db8d8">URL 数</th><th>地址</th></tr>' + rows + '</table>';
      /* 当前地址区：分片逐条列出，多份时额外给出唯一入口 sitemap.xml */
      let links = document.getElementById('npSmLinks');
      let total = 0, nfile = 0, html = '';
      if (links) {
        let mine = r.files.filter(function (f) { return f.file.indexOf('sitemap-' + span + '-') === 0; });
        let entry = r.files.filter(function (f) { return f.file === 'sitemap.xml'; })[0];
        let list = mine.length ? mine : (entry ? [entry] : []);
        nfile = list.length;
        if (mine.length && entry) {
          html += '<div><b>入口</b> <a href="' + entry.url + '" target="_blank">' + entry.url + '</a> <button type="button" class="np-copy" data-copy="' + entry.url + '">复制</button></div>';
        }
        html += list.map(function (f) {
          return '<div><a href="' + f.url + '" target="_blank">' + f.url + '</a> <button type="button" class="np-copy" data-copy="' + f.url + '">复制</button></div>';
        }).join('');
        links.innerHTML = html || '<div class="np-note">还没有生成过站点地图</div>';
        total = list.reduce(function (s, f) { return s + f.count; }, 0);
      }
      /* robots.txt 只在已有该文件且有 Sitemap 行时跟随更新，结果顺带提示 */
      let rbText = '';
      if (r.robots === 'updated') rbText = '；robots.txt 的 Sitemap 行已同步为新地址';
      else if (r.robots === 'same') rbText = '；robots.txt 已是最新，无需改动';
      else if (r.robots === 'norule') rbText = '；robots.txt 里没有 Sitemap 行，按约定未改动';
      else if (r.robots === 'local') rbText = '；站点地址解析为本地地址，robots.txt 未改动';
      else if (r.robots === 'fail') rbText = '；robots.txt 写入失败，请检查文件权限';
      document.getElementById('npSmStatus').textContent = '生成时间：' + new Date().toLocaleString() + '，共 ' + nfile + ' 个文件 / ' + total + ' 条' + rbText;
    });
  });
  let getPush = document.getElementById('npGetPush');
  if (getPush) getPush.addEventListener('click', function () {
    getPush.disabled = true;
    post({ np_ajax: 'pushurls' }).then(function (r) {
      getPush.disabled = false;
      if (r.ok) document.getElementById('npPushBox').value = r.text;
    });
  });
  /* 百度主动推送：先用输入框里的 token 查配额，再按配额推最新文章 */
  let pushRun = document.getElementById('npPushRun');
  if (pushRun) pushRun.addEventListener('click', function () {
    let tk = document.querySelector('input[name=np_baidu_token]');
    let log = document.getElementById('npPushLog');
    pushRun.disabled = true;
    if (log) log.textContent = '正在向百度查询今日配额…';
    post({ np_ajax: 'pushrun', token: tk ? tk.value.trim() : '' }).then(function (r) {
      pushRun.disabled = false;
      if (!log) return;
      if (r.ok) {
        log.textContent = '成功推送 ' + r.success + ' 条（共发出 ' + r.sent + ' 条），今日剩余 ' + r.remain + ' 条';
      } else {
        log.textContent = r.msg || '推送失败';
      }
    }).catch(function (e) {
      pushRun.disabled = false;
      if (log) log.textContent = (e && e.message) ? e.message : '请求失败，请稍后重试';
    });
  });
  /* 复制到剪贴板：http 下的 IP 访问拿不到 navigator.clipboard，退回 execCommand */
  function lightningCopy(text, btn) {
    let old = btn ? btn.textContent : '';
    function done(ok) {
      if (!btn) { return; }
      btn.textContent = ok ? '已复制' : '复制失败，请手动选中';
      setTimeout(function () { btn.textContent = old; }, ok ? 1200 : 2200);
    }
    function fallback() {
      let ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.cssText = 'position:fixed;top:-1000px;left:-1000px;opacity:0';
      document.body.appendChild(ta);
      ta.select();
      ta.setSelectionRange(0, text.length);
      let ok = false;
      try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
      document.body.removeChild(ta);
      done(ok);
    }
    if (window.isSecureContext && navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () { done(true); }).catch(fallback);
    } else {
      fallback();
    }
  }

  document.addEventListener('click', function (e) {
    let c = e.target.closest('[data-copy]');
    if (c) {
      lightningCopy(c.getAttribute('data-copy'), c);
      return;
    }
    let fa = e.target.closest('[data-np-fillad]');
    if (fa) {
      let key = fa.getAttribute('data-np-fillad');
      let ta = document.querySelector('textarea[name="np_' + key + '"]');
      if (ta && NP_AD_DEMO[key]) {
        ta.value = NP_AD_DEMO[key];
        ta.focus();
        let oldTxt = fa.textContent;
        fa.textContent = '已填充 ✓';
        setTimeout(function () { fa.textContent = oldTxt; }, 1600);
      }
      return;
    }
    let ct = e.target.closest('[data-copy-target]');
    if (ct) {
      let t = document.getElementById(ct.getAttribute('data-copy-target'));
      if (t && t.value) { lightningCopy(t.value, ct); alert('已复制 ' + t.value.split('\n').length + ' 行'); }
    }
  });
})();
</script>
<script>ActiveLeftMenu("aLightningSet");</script>
<?php require ZBP_PATH . 'zb_system/admin/admin_footer.php'; ?>

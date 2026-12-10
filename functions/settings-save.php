<?php

if (!defined('ZBP_PATH')) {
    exit;
}


/** Lightning 后台 · 表单保存（统一 SaveConfig + SetHint + Redirect） */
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

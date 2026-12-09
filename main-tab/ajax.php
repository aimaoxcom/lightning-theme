<?php

/** Lightning 后台 · AJAX 接口（图片上传/删除、缓存清理、sitemap、推送等） */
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

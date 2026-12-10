<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · seo
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
/** 生成 sitemap：$span = day|week|month|all
 *  all：按全部文章数生成，一份装完（仅受 sitemap 协议上限 50000 条约束）
 *  day/week/month：每份最多 2000 条，超出自动分片
 *  文章按 500 条一批读取，内存占用与文章总量无关
 */
function lightning_sitemap_build($span = 'all')
{
    global $zbp;
    $file_chunk_all = 50000;
    $file_chunk_date = 2000;
    $batch = 500;
    $host = lightning_site_host();
    $freq = 'daily';
    $prio = '0.8';
    $spans = array('day' => 86400, 'week' => 604800, 'month' => 2592000, 'all' => 0);
    if (!isset($spans[$span])) {
        $span = 'all';
    }
    $file_chunk = ($span === 'all') ? $file_chunk_all : $file_chunk_date;
    $where = $spans[$span] > 0 ? array(array('>', 'log_PostTime', time() - $spans[$span])) : null;

    /* 统一把链接里的旧 host（如 CLI 下的 localhost）替换成站点地址 */
    $old_host = rtrim((string) $zbp->host, '/');
    $func_url = function ($u) use ($host, $old_host) {
        $u = (string) $u;
        if ($old_host !== '' && strpos($u, $old_host) === 0) {
            return $host . ltrim(substr($u, strlen($old_host)), '/');
        }
        return $u;
    };

    /* 文件头：全站第 1 份额外输出首页与全部分类 */
    $head = function ($page) use ($span, $host, $freq, $func_url, $zbp) {
        $rows = array();
        $url_tpl = <<<'XML'
<url><loc>%s</loc><lastmod>%s</lastmod><changefreq>%s</changefreq><priority>%s</priority></url>
XML;
        $url_nomod_tpl = <<<'XML'
<url><loc>%s</loc><changefreq>%s</changefreq><priority>%s</priority></url>
XML;
        if ($page === 1 && $span === 'all') {
            $rows[] = sprintf($url_tpl, htmlspecialchars($host), date('c'), $freq, '1.0');
            foreach ($zbp->categorys as $c) {
                if ((int) $c->ID > 0) {
                    $rows[] = sprintf($url_nomod_tpl, htmlspecialchars($func_url($c->Url)), $freq, '0.6');
                }
            }
            if (lightning_on('tags_on')) {
                $rows[] = sprintf($url_tpl, htmlspecialchars($host . 'tags.html'), date('c'), $freq, '0.7');
            }
            /* 独立页面（关于我们 / 联系我们 / 免责声明 / 留言本等） */
            foreach ($zbp->GetPageList() as $pg) {
                if ((int) $pg->ID > 0 && (int) $pg->Status === 0) {
                    $rows[] = sprintf($url_nomod_tpl, htmlspecialchars($func_url($pg->Url)), 'monthly', '0.5');
                }
            }
        }
        $head_tpl = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
%s
XML;

        return sprintf($head_tpl, $rows !== array() ? implode("\n", $rows) . "\n" : '');
    };

    /* 分批读取 + 实时写入，避免一次性把所有文章对象装进内存 */
    $out = array();
    $i = 1;
    $file_count = 0;
    $buf_head = $head(1);
    $buf_rows = array();
    $urlset_close_tpl = <<<'XML'
%s%s</urlset>
XML;
    $art_url_tpl = <<<'XML'
<url><loc>%s</loc><lastmod>%s</lastmod><changefreq>%s</changefreq><priority>%s</priority></url>

XML;
    $offset = 0;
    while (true) {
        /* Z-Blog 的 limit 数组顺序是 array(offset, count) */
        $arts = $zbp->GetArticleList('*', $where, array('log_PostTime' => 'DESC'), array($offset, $batch), null, false);
        if (empty($arts)) {
            break;
        }
        foreach ($arts as $a) {
            $age = time() - (int) $a->PostTime;
            if ($age <= 2592000) {            /* 30 天内 */
                $af = 'daily';
                $ap = '0.8';
            } elseif ($age <= 15552000) {     /* 180 天内 */
                $af = 'weekly';
                $ap = '0.7';
            } elseif ($age <= 63072000) {     /* 2 年内 */
                $af = 'monthly';
                $ap = '0.6';
            } else {                          /* 更早 */
                $af = 'yearly';
                $ap = '0.5';
            }
            $buf_rows[] = sprintf($art_url_tpl, htmlspecialchars($func_url($a->Url)), date('c', (int) $a->PostTime), $af, $ap);
            $file_count++;
            if ($file_count >= $file_chunk) {
                $file = ZBP_PATH . 'sitemap-' . $span . '-' . $i . '.xml';
                $ok = @file_put_contents($file, sprintf($urlset_close_tpl, $buf_head, implode('', $buf_rows)));
                $out[] = array('file' => basename($file), 'url' => $host . basename($file), 'count' => $file_count, 'ok' => $ok !== false);
                $i++;
                $file_count = 0;
                $buf_head = $head($i);
                $buf_rows = array();
            }
        }
        $offset += count($arts);
        if (count($arts) < $batch) {
            break;
        }
    }
    /* 收尾：没有写满的最后一份（空站时也要落一份空 urlset） */
    if ($file_count > 0 || count($out) === 0) {
        $file = ZBP_PATH . 'sitemap-' . $span . '-' . $i . '.xml';
        $ok = @file_put_contents($file, sprintf($urlset_close_tpl, $buf_head, implode('', $buf_rows)));
        $out[] = array('file' => basename($file), 'url' => $host . basename($file), 'count' => $file_count, 'ok' => $ok !== false);
    }
    $pages = $i;

    /* 只有一份时，这份就是入口 sitemap.xml；多于一份才另建索引 */
    $keep = array();
    $single = false;
    if ($pages === 1 && count($out) === 1) {
        $one = ZBP_PATH . 'sitemap-' . $span . '-1.xml';
        if (@rename($one, ZBP_PATH . 'sitemap.xml')) {
            $out = array(array('file' => 'sitemap.xml', 'url' => $host . 'sitemap.xml', 'count' => $out[0]['count'], 'ok' => true));
            $keep[] = 'sitemap.xml';
            $single = true;
        }
    }
    if (!$single) {
        foreach ($out as $row) {
            $keep[] = $row['file'];
        }
        $index_rows = array();
        $sitemap_item_tpl = <<<'XML'
<sitemap><loc>%s</loc><lastmod>%s</lastmod></sitemap>

XML;
        foreach ($keep as $bn) {
            $index_rows[] = sprintf($sitemap_item_tpl, htmlspecialchars($host . $bn), date('c'));
        }
        $index_tpl = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
%s</sitemapindex>
XML;
        $index = sprintf($index_tpl, implode('', $index_rows));
        $ok = @file_put_contents(ZBP_PATH . 'sitemap.xml', $index);
        array_unshift($out, array('file' => 'sitemap.xml', 'url' => $host . 'sitemap.xml', 'count' => count($keep), 'ok' => $ok !== false));
        $keep[] = 'sitemap.xml';
    }

    /* 站点根目录只保留本次生成的这一套，其它范围的旧文件全部清掉 */
    foreach (glob(ZBP_PATH . 'sitemap-*.xml') as $old) {
        if (!in_array(basename($old), $keep, true)) {
            @unlink($old);
        }
    }
    return $out;
}

/** 站点地图生成后同步 robots.txt 里的 Sitemap 行
 *  只在已有 robots.txt 且含 Sitemap: 行时替换该行，其余规则原样保留；
 *  没有文件、或文件里没有 Sitemap 行，都不创建也不追加。
 *  返回：updated | same | nofile | norule | fail
 */
function lightning_robots_sync()
{
    $path = ZBP_PATH . 'robots.txt';
    if (!is_file($path) || !is_readable($path)) {
        return 'nofile';
    }
    $raw = @file_get_contents($path);
    if ($raw === false) {
        return 'fail';
    }
    if (!preg_match('/^Sitemap\s*:/mi', $raw)) {
        return 'norule';
    }
    $host = lightning_site_host();
    /* 命令行或未绑定域名时拿到的是 localhost，写进去会把线上 robots 写坏，直接不动 */
    if (stripos($host, 'localhost') !== false || stripos($host, '127.0.0.1') !== false) {
        return 'local';
    }
    $line = 'Sitemap: ' . $host . 'sitemap.xml';
    /* 只替换第一处，避免把分片 sitemap 的其它声明一起冲掉 */
    $new = preg_replace('/^Sitemap\s*:\s*[^\r\n]*/mi', $line, $raw, 1);
    if ($new === null || $new === $raw) {
        return 'same';
    }
    if (@file_put_contents($path, $new) === false) {
        return 'fail';
    }
    return 'updated';
}

/** 取最近文章链接（每行一条），供站长平台主动推送复制 */
function lightning_push_urls($limit = 500)
{
    global $zbp;
    $arts = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), (int) $limit, null);
    $lines = array(lightning_site_host());
    foreach ($arts as $a) {
        $lines[] = $a->Url;
    }
    return implode("\n", $lines);
}

/** 抓取远程内容：统一走 Z-BlogPHP 自带 Network 组件，不自建 curl / stream */
function lightning_http_fetch($url, $body = null, $timeout = 15)
{
    $ajax = class_exists('Network') ? Network::Create() : null;
    if (!$ajax) {
        return array('code' => 0, 'body' => '', 'err' => '服务器没有可用的网络组件');
    }
    try {
        $ajax->open($body === null ? 'GET' : 'POST', $url);
        $ajax->enableGzip();
        $ajax->setTimeOuts((int) $timeout, 8, 0, 0);
        $ajax->setRequestHeader('User-Agent', 'Lightning-Theme/2.1.1');
        if ($body !== null) {
            $ajax->setRequestHeader('Content-Type', 'text/plain; charset=utf-8');
        }
        $ajax->send($body === null ? '' : (string) $body);
    } catch (Exception $e) {
        return array('code' => 0, 'body' => '', 'err' => $e->getMessage());
    }
    $code = (int) $ajax->status;
    return array('code' => $code, 'body' => (string) $ajax->responseText, 'err' => $code > 0 ? '' : '请求失败');
}

/** 把百度接口的错误码翻成人话 */
function lightning_baidu_err_text($code, $msg)
{
    $msg = strtolower(trim((string) $msg));
    if (strpos($msg, 'over quota') !== false) {
        return '今日配额已用完，明天再推';
    }
    if (strpos($msg, 'token is not valid') !== false) {
        return 'token 无效，请回百度搜索资源平台重新复制';
    }
    if (strpos($msg, 'site init fail') !== false || strpos($msg, 'not verified') !== false) {
        return '站点还没在百度验证通过，先把上面的百度验证码验证掉';
    }
    if (strpos($msg, 'site is not valid') !== false) {
        return '站点地址和百度那边登记的不一致，检查站点域名设置';
    }
    return '百度返回错误：' . ($msg !== '' ? $msg : ('code ' . (int) $code));
}

/**
 * 百度主动推送：先查今日剩余配额，再按配额推最新文章
 * @param string $token 百度 API token
 * @param string $site  站点根地址（http:// 或 https:// 开头）
 * @param int    $max   单次最多推几条，默认 100
 */
function lightning_baidu_push($token, $site, $max = 100)
{
    global $zbp;
    $token = trim((string) $token);
    $site = rtrim(trim((string) $site), '/');
    if ($token === '') {
        return array('ok' => 0, 'msg' => '还没有填百度推送 token');
    }
    if ($site === '' || !preg_match('#^https?://#i', $site)) {
        return array('ok' => 0, 'msg' => '站点地址不合法，请先在「品牌与顶部」里填好站点地址');
    }
    $api = 'https://data.zz.baidu.com/urls?site=' . rawurlencode($site) . '&token=' . rawurlencode($token);

    $q = lightning_http_fetch($api, null, 12);
    $qj = json_decode($q['body'], true);
    if (!is_array($qj)) {
        $hint = $q['code'] > 0 ? ('百度返回了非 JSON 内容（HTTP ' . $q['code'] . '）') : '连不上百度接口';
        return array('ok' => 0, 'msg' => $hint . ($q['err'] !== '' ? '：' . $q['err'] : '，检查服务器能否访问 data.zz.baidu.com'));
    }
    if (isset($qj['error'])) {
        return array('ok' => 0, 'msg' => lightning_baidu_err_text($qj['error'], isset($qj['message']) ? $qj['message'] : ''));
    }
    if ($q['code'] !== 200) {
        return array('ok' => 0, 'msg' => '百度接口返回 HTTP ' . $q['code'] . '，稍后再试');
    }
    $remain = isset($qj['remain']) ? (int) $qj['remain'] : 0;
    if ($remain <= 0) {
        return array('ok' => 0, 'msg' => '今日配额已用完，明天再推');
    }
    $n = min($remain, (int) $max);
    $arts = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n, null);
    if (!$arts) {
        return array('ok' => 0, 'msg' => '站点里还没有文章可推');
    }
    $urls = array();
    foreach ($arts as $a) {
        $urls[] = $a->Url;
    }
    $p = lightning_http_fetch($api, implode("\n", $urls), 20);
    $pj = json_decode($p['body'], true);
    if (!is_array($pj)) {
        return array('ok' => 0, 'msg' => '推送发出后没拿到有效响应（HTTP ' . $p['code'] . '）');
    }
    if (isset($pj['error'])) {
        return array('ok' => 0, 'msg' => lightning_baidu_err_text($pj['error'], isset($pj['message']) ? $pj['message'] : ''));
    }
    return array(
        'ok' => 1,
        'sent' => count($urls),
        'success' => isset($pj['success']) ? (int) $pj['success'] : 0,
        'remain' => isset($pj['remain']) ? (int) $pj['remain'] : 0,
    );
}

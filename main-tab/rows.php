<?php

if (!defined('ZBP_PATH')) {
    exit;
}


/** Lightning 后台 · 表单回显数据预处理（友链/页脚/幻灯/精选等编辑行） */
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

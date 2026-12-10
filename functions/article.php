<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · article
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
/** GD 缩略图（按需生成，缓存到 zb_users/cache/lightning_thumb/） */
function lightning_thumb($article, $w = 400, $h = 250)
{
    global $zbp;
    if (lightning_get('thumb_on') !== '1') {
        return '';
    }
    $imgs = $article->AllImages;
    if (empty($imgs)) {
        $imgs = GetImagesFromHtml($article->Intro);
    }
    if (empty($imgs)) {
        return '';
    }
    $src = $imgs[0];

    $dir = $zbp->usersdir . 'cache/lightning_thumb/';
    $file = md5($src) . '-' . $w . 'x' . $h . '.jpg';
    $url = $zbp->host . 'zb_users/cache/lightning_thumb/' . $file;
    if (is_file($dir . $file)) {
        return $url;
    }
    if (!function_exists('imagecreatetruecolor')) {
        return $src;
    }
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $local = strpos($src, 'http') === 0 ? $zbp->path . str_replace($zbp->host, '', $src) : $zbp->path . ltrim($src, '/');
    if (!is_file($local)) {
        return $src;
    }
    $info = @getimagesize($local);
    if (!$info) {
        return $src;
    }
    switch ($info[2]) {
        case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($local);
            break;
        case IMAGETYPE_PNG:  $im = @imagecreatefrompng($local);
            break;
        case IMAGETYPE_GIF:  $im = @imagecreatefromgif($local);
            break;
        default: $im = false;
    }
    if (!$im) {
        return $src;
    }
    $ow = imagesx($im);
    $oh = imagesy($im);
    // 等比缩小到能装进目标框，且绝不放大原图；显示时的裁切交给前端 object-fit:cover
    $scale = min($w / $ow, $h / $oh);
    if ($scale > 1) {
        $scale = 1;
    }
    $nw = max(1, (int) round($ow * $scale));
    $nh = max(1, (int) round($oh * $scale));
    $dst = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($dst, $im, 0, 0, 0, 0, $nw, $nh, $ow, $oh);
    @imagejpeg($dst, $dir . $file, 82);
    imagedestroy($dst);
    imagedestroy($im);
    return is_file($dir . $file) ? $url : $src;
}

/** 读取本地图片的固有宽高，用于给 <img> 补 width/height（避免布局跳动） */
function lightning_img_wh($url)
{
    static $cache = array();
    global $zbp;
    $url = (string) $url;
    if ($url === '') {
        return false;
    }
    if (array_key_exists($url, $cache)) {
        return $cache[$url];
    }
    if (strpos($url, 'http') === 0) {
        if (strpos($url, (string) $zbp->host) !== 0) {
            return $cache[$url] = false;
        }
        $local = $zbp->path . substr($url, strlen((string) $zbp->host));
    } else {
        $local = $zbp->path . ltrim($url, '/');
    }
    $q = strpos($local, '?');
    if ($q !== false) {
        $local = substr($local, 0, $q);
    }
    if (!is_file($local)) {
        return $cache[$url] = false;
    }
    $s = @getimagesize($local);
    if (!$s || (int) $s[0] < 1 || (int) $s[1] < 1) {
        return $cache[$url] = false;
    }
    return $cache[$url] = array((int) $s[0], (int) $s[1]);
}

/** 文章页封面：取正文首图按比例缩小，不裁剪（限制在 maxw×maxh 内等比适配） */
function lightning_cover_img($article, $maxw = 1200, $maxh = 560)
{
    global $zbp;
    if (lightning_get('thumb_on') !== '1' || !is_object($article)) {
        return '';
    }
    $imgs = $article->AllImages;
    if (empty($imgs)) {
        $imgs = GetImagesFromHtml($article->Intro);
    }
    if (empty($imgs)) {
        return '';
    }
    $src = $imgs[0];
    if (!function_exists('imagecreatetruecolor')) {
        return $src;
    }
    $dir = $zbp->usersdir . 'cache/lightning_cover/';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $local = strpos($src, 'http') === 0 ? $zbp->path . str_replace($zbp->host, '', $src) : $zbp->path . ltrim($src, '/');
    if (!is_file($local)) {
        return $src;
    }
    $info = @getimagesize($local);
    if (!$info) {
        return $src;
    }
    $ow = (int) $info[0];
    $oh = (int) $info[1];
    if ($ow < 1 || $oh < 1) {
        return $src;
    }
    $scale = min($maxw / $ow, $maxh / $oh);
    $w = (int) round($ow * $scale);
    $h = (int) round($oh * $scale);
    $file = md5($src) . '-cover-' . $w . 'x' . $h . '.jpg';
    $url = $zbp->host . 'zb_users/cache/lightning_cover/' . $file;
    if (is_file($dir . $file)) {
        return $url;
    }
    switch ($info[2]) {
        case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($local);
            break;
        case IMAGETYPE_PNG:  $im = @imagecreatefrompng($local);
            break;
        case IMAGETYPE_GIF:  $im = @imagecreatefromgif($local);
            break;
        default: $im = false;
    }
    if (!$im) {
        return $src;
    }
    if ($info[2] === IMAGETYPE_PNG) {
        imagealphablending($im, false);
        imagesavealpha($im, true);
    }
    $dst = imagecreatetruecolor($w, $h);
    $white = imagecolorallocate($dst, 255, 255, 255);
    imagefilledrectangle($dst, 0, 0, $w, $h, $white);
    imagecopyresampled($dst, $im, 0, 0, 0, 0, $w, $h, $ow, $oh);
    @imagejpeg($dst, $dir . $file, 86);
    imagedestroy($dst);
    imagedestroy($im);
    return is_file($dir . $file) ? $url : $src;
}

/** 从正文里摘掉第一张图（避免与封面重复），并清掉因此变空的段落 */
function lightning_strip_first_image($html)
{
    $html = (string) $html;
    if (stripos($html, '<img') === false) {
        return $html;
    }
    $html = preg_replace('/<img\b[^>]*>/i', '', $html, 1);
    $html = preg_replace('/<p\b[^>]*>(?:\s|&nbsp;)*<\/p>/iu', '', $html);
    $html = preg_replace('/<figure\b[^>]*>(?:\s|&nbsp;)*<\/figure>/iu', '', $html);
    $html = preg_replace('/<a\b[^>]*>(?:\s|&nbsp;)*<\/a>/iu', '', $html);
    return $html;
}

/** 取带封面图的最新文章 */
function lightning_cover_articles($count = 5, $where = null, $skip = 0)
{
    global $zbp;
    $list = array();
    $seen = 0;
    $arts = $zbp->GetArticleList('*', $where, array('log_PostTime' => 'DESC'), ((int) $count + (int) $skip) * 4, null);
    foreach ($arts as $a) {
        $imgs = $a->AllImages;
        if (!empty($imgs)) {
            $seen++;
            if ($seen > $skip) {
                $list[] = $a;
            }
        }
        if (count($list) >= $count) {
            break;
        }
    }
    return $list;
}

/** 单张卡片 */
/**
 * 大卡自定义：lead_custom 每行「区块|文章ID|封面|标题|链接」
 * 区块：home = 首页「最新更新」；c数字 = 该栏目（首页区块与栏目页共用）
 */
function lightning_lead_map()
{
    static $map = null;
    if ($map !== null) {
        return $map;
    }
    $map = array();
    $raw = trim((string) lightning_get('lead_custom'));
    if ($raw === '') {
        return $map;
    }
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $p = array_pad(explode('|', $line), 5, '');
        $zone = trim($p[0]);
        if ($zone === '') {
            continue;
        }
        $map[$zone] = array(
            'aid' => (int) $p[1],
            'cover' => trim($p[2]),
            'title' => trim($p[3]),
            'url' => trim($p[4]),
        );
    }
    return $map;
}

/** 取某个区块的大卡自定义（没有返回 null） */
function lightning_lead_ov($zone)
{
    $map = lightning_lead_map();
    return isset($map[$zone]) ? $map[$zone] : null;
}

/** 封面地址：站内绝对路径原样用，其余按主题目录拼 */
function lightning_lead_media($p)
{
    global $zbp;
    $p = trim((string) $p);
    if ($p === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $p) || $p[0] === '/') {
        return $p;
    }
    return $zbp->host . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($p, '/');
}

/**
 * 篇数对齐：4 列网格里，大卡占 2 列 × 2 行（等于 4 格）
 * 无大卡时把篇数补到 4 的倍数，有大卡时补到 4 的倍数 + 1
 * 这样不管开不开大卡，最后一行都是满的，不用手动改数字
 */
function lightning_fill_count($num, $lead = false)
{
    $num = (int) $num;
    if ($num < 1) {
        return $num;
    }
    $r = $num % 4;
    if ($lead) {
        return $r === 1 ? $num : $num + ((1 - $r + 4) % 4);
    }
    return $r === 0 ? $num : $num + (4 - $r);
}

/**
 * 归档页「首条放大」是否生效
 * 标签页、搜索页固定走小卡网格，不受后台「栏目页首条放大」开关影响
 * 模板渲染与分页条数计算必须共用这一个口径，否则每页条数会对不上
 */
function lightning_lead_on($type)
{
    if ($type === 'index') {
        return lightning_on('lead_index');
    }
    if ($type === 'tag' || $type === 'search') {
        return false;
    }
    return lightning_on('lead_list');
}

/** 列表分页：每页文章数 + 页码按钮个数（后台可控） */
function lightning_viewlist_core(&$type, &$page, &$category, &$author, &$datetime, &$tag, &$w, &$pagebar)
{
    if (!is_object($pagebar)) {
        return;
    }
    if ($type === 'index') {
        $per = (int) lightning_get('home_count');
        $pager = (int) lightning_get('home_pager');
    } else {
        $per = (int) lightning_get('cate_count');
        $pager = (int) lightning_get('cate_pager');
    }
    if ($per > 0) {
        $np_lead_per = lightning_lead_on($type);
        $pagebar->PageCount = lightning_fill_count($per, $np_lead_per);
    }
    if ($pager > 2) {
        $pagebar->PageBarCount = $pager;
    }
}

/** 缩略图 URL（已转义，可直接写给模板） */
function lightning_thumb_url($article, $w = 480, $h = 300)
{
    return lightning_esc(lightning_thumb($article, $w, $h));
}

/** 按后台指定的文章 ID 列表取文章（顺序与填写一致，跳过无效 ID） */
function lightning_articles_by_ids($raw, $limit = 0)
{
    global $zbp;
    $ids = array();
    foreach (preg_split('/[,\s]+/', (string) $raw) as $one) {
        $one = (int) trim($one);
        if ($one > 0 && !in_array($one, $ids, true)) {
            $ids[] = $one;
        }
    }
    if (empty($ids)) {
        return array();
    }
    $out = array();
    foreach ($ids as $id) {
        $one = $zbp->GetArticleList('*', array(array('=', 'log_ID', $id)), null, 1, null);
        if (!empty($one)) {
            $out[] = $one[0];
        }
        if ($limit > 0 && count($out) >= $limit) {
            break;
        }
    }
    return $out;
}

/** 用文章网址（或纯 ID）反查到文章对象；识别 /post/5356.html、?id=5356、别名网址三种形式 */
function lightning_article_by_url($url)
{
    global $zbp;
    $url = trim((string) $url);
    if ($url === '') {
        return null;
    }
    if (preg_match('/^[0-9]+$/', $url)) {
        $one = $zbp->GetArticleList('*', array(array('=', 'log_ID', (int) $url)), null, 1, null);
        return empty($one) ? null : $one[0];
    }
    $id = 0;
    if (preg_match('/[?&]id=([0-9]+)/i', $url, $m)) {
        $id = (int) $m[1];
    } elseif (preg_match('#/([0-9]+)\.html?$#i', $url, $m)) {
        $id = (int) $m[1];
    }
    if ($id > 0) {
        $one = $zbp->GetArticleList('*', array(array('=', 'log_ID', $id)), null, 1, null);
        if (!empty($one)) {
            return $one[0];
        }
    }
    $path = (string) parse_url($url, PHP_URL_PATH);
    if ($path === '') {
        $path = $url;
    }
    $seg = basename(rtrim($path, '/'));
    $seg = preg_replace('/\.html?$/i', '', $seg);
    if ($seg !== '' && !ctype_digit($seg)) {
        $one = $zbp->GetArticleList('*', array(array('=', 'log_Alias', $seg)), null, 1, null);
        if (!empty($one)) {
            return $one[0];
        }
    }
    // 兜底：逐条比对文章 Url（大小写/协议/域名差异都忽略）
    $norm = function ($u) {
        $p = (string) parse_url((string) $u, PHP_URL_PATH);
        return strtolower(trim($p !== '' ? $p : (string) $u, '/'));
    };
    $key = $norm($url);
    if ($key === '') {
        return null;
    }
    $list = $zbp->GetArticleList('*', array(array('=', 'log_Status', '0')), array('log_PostTime' => 'DESC'), 500, null);
    foreach ($list as $a) {
        if ($norm($a->Url) === $key) {
            return $a;
        }
    }
    return null;
}

/** 老配置兼容：主题目录内 .jpg 若已有同名 .webp，自动换成 webp（升级不改用户已存的图片路径） */
function lightning_webp_swap($rel)
{
    $rel = trim((string) $rel);
    if ($rel === '' || preg_match('#^(https?:)?//#i', $rel) || strpos($rel, 'data:') === 0) {
        return $rel;
    }
    $len = strlen($rel);
    if ($len < 4 || strtolower(substr($rel, -4)) !== '.jpg') {
        return $rel;
    }
    $base = defined('LIGHTNING_PATH') ? LIGHTNING_PATH : dirname(dirname(__FILE__)) . '/';
    $file = $base . ltrim(str_replace('\\', '/', $rel), '/');
    $webp = substr($file, 0, -4) . '.webp';
    if (is_file($webp)) {
        return substr($rel, 0, -4) . '.webp';
    }
    return $rel;
}

/** 把配置里的图片路径转成前台可用的绝对地址 */
function lightning_img_url($v)
{
    global $zbp;
    $v = lightning_webp_swap($v);
    $v = trim((string) $v);
    if ($v === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $v) || strpos($v, 'data:') === 0) {
        return $v;
    }
    return lightning_site_host() . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($v, '/');
}

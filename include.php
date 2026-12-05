<?php
/**
 * 闪电 Lightning 内容门户主题
 * 作者：無訫
 *
 * 说明：本文件负责主题配置读取、缩略图生成、首页各区块 HTML 生成，
 * 以及列表分页（每页文章数 / 页码按钮个数）的接管。
 */

if (!defined('ZBP_PATH')) {
    exit;
}

RegisterPlugin('Lightning', 'ActivePlugin_Lightning', 'UninstallPlugin_Lightning');

/** 主题默认配置 */
function newspro_defaults()
{
    return array(
        'logo_text'         => '闪电',
        'logo_img'          => '',
        'favicon'           => '',
        'search_ph'         => '输入关键词搜索…',
        'auth_on'           => '1',
        'login_text'        => '登录',
        'login_url'         => 'zb_system/login.php',
        'reg_text'          => '注册',
        'reg_url'           => 'zb_system/login.php',
        'show_slider'       => '1',
        'slider_images'     => "img/slider-1.webp|示例幻灯一 · 在后台替换这里\nimg/slider-2.webp|示例幻灯二 · 在后台替换这里\nimg/slider-3.webp|示例幻灯三 · 在后台替换这里\nimg/slider-4.webp|示例幻灯四 · 在后台替换这里\nimg/slider-5.webp|示例幻灯五 · 在后台替换这里",
        'show_sub'          => '1',
        'sub_ids'           => '',     // 兼容旧配置：小图文指定文章 ID
        'sub_urls'          => '',     // 小图文指定文章网址，每行一条（可填完整 URL 或 /post/xx.html）
        'hot_lead_id'       => '',     // 兼容旧配置：主推指定文章 ID
        'hot_lead_url'      => '',     // 主推指定文章网址
        'hot_list_urls'     => '',     // 热点列表指定文章网址，每行一条；留空自动取热门
        'show_picks'        => '1',    // 首页最新更新上方的精选卡片
        'picks_title'       => '编辑精选', // 精选卡片区标题
        'picks_urls'        => '',     // 精选卡片：每行一个文章或页面网址
        'cat_list'          => '',     // 首页栏目区块：每行「分类ID|自定义标题」，顺序即前台顺序
        'show_hot'          => '1',
        'hot_lead'          => '1',
        'show_cats'         => '1',
        'show_latest'       => '1',
        'show_ranks'        => '1',
        'slider_height'     => '420',
        'dark_enable'       => '1',
        'dark_default'      => '0',
        'backtop_style'     => 'rocket',
        'backtop_down'      => '1',    // 悬浮按钮能上能下：滚动过半显示向下，到底变向上
        'dock_chat'         => '1',    // 悬浮组显示「去留言本」气泡按钮
        'dock_chat_url'     => '',     // 留空自动取带留言本模板的页面
        'cmt_verify'        => 'click', // 评论/留言验证：click=点击确认 / core=系统图片验证码 / off=不验证
        'date_block'        => '1',    // 列表里的日期显示成日期块
        'icp'               => '',
        'home_count'        => '12',   // 首页每页文章数
        'home_pager'        => '7',    // 首页页码按钮个数
        'cate_count'        => '16',   // 列表页每页文章数
        'cate_pager'        => '7',    // 列表页页码按钮个数
        'slider_count'      => '5',    // 头图张数
        'slider_interval'   => '5',    // 轮播秒数
        'cat_sections'      => '4',    // 首页分类栏目数量
        'cat_section_num'   => '4',    // 每个栏目显示文章数
        'hot_count'         => '8',    // 热点推荐列表条数
        'hot_title'         => '热点推荐', // 右侧热点区块标题（可改）
        'rank_count'        => '10',   // 排行条数
        'thumb_on'          => '1',
        'friend_title'      => '友情链接',
        'friend_links'      => '',
        'friend_scope'      => 'all',  // 显示范围：all=全站 / index=仅首页
        'friend_icon'       => '0',    // 友链显示对方网站图标（默认关，避免引用外站资源）
        'friend_icon_api'   => '',     // 图标接口，{host} 会被替换成域名；留空则直连对方 /favicon.ico
        'friend_icon_fb'    => 'letter', // 取不到图标时：letter=域名首字母 / none=不显示
        'footer_about'      => '',
        'footer_nav'        => '',
        'footer_links'      => '',
        'footer_stat'       => '',
        'footer_notice'     => '',
        'footer_biz'        => '',
        'copyright'         => '',
        'foot_power'        => '1',    // 页脚 Z-Blog 版权（上架审核需要）
        'foot_contact'      => '',     // 页脚联系方式
        'seo_home_title'    => '',
        'seo_home_desc'     => '',
        'seo_sep'           => '-',   // 标题分隔符，模板里两侧自动补空格
        'seo_home_keys'     => '',
        'seo_robots'        => 'index,follow',
        'seo_canonical'     => '1',
        'seo_jsonld'        => '1',
        'seo_art_desc_len'  => '120',
        'seo_cat_title'     => '{cate}{sep}{site}',
        'seo_cat_desc'      => '{cate}栏目的最新内容与更新。',
        'seo_cat_keys'      => '{cate},{cate}最新内容',
        'seo_art_title'     => '{title}{sep}{site}',
        'seo_art_desc_mode' => 'auto',
        'seo_art_keys'      => '',
        'seo_tag_title'     => '{tag}{sep}{site}',
        'seo_tag_desc'      => '{tag}标签下的最新内容与更新。',
        'seo_tag_keys'      => '{tag},{tag}相关内容',
        'seo_search_title'  => '搜索「{q}」{sep}{site}',
        'seo_search_desc'   => '关于「{q}」的搜索结果。',
        'seo_search_keys'   => '{q}',
        'seo_search_noindex' => '1',   // 搜索页输出 noindex
        'seo_pager_title'   => '第{n}页',
        'seo_pager_desc'    => '',
        'seo_author_title'  => '{author}{sep}{site}',
        'seo_author_desc'   => '{author}发布的全部内容。',
        'seo_author_keys'   => '{author}',
        'seo_date_title'    => '{date}{sep}{site}',
        'seo_date_desc'     => '{date}归档的内容列表。',
        'seo_date_keys'     => '{date}',
        'seo_keys_max'      => '0',    // 0=不限
        'seo_keys_dedup'    => '1',
        'seo_keys_skip_len' => '0',    // 跳过超过 N 字的词，0=不跳
        'seo_desc_len'      => '160',
        'seo_og'            => '1',
        'seo_twitter'       => '1',
        'seo_breadcrumb'    => '1',
        'verify_baidu'      => '',
        'verify_google'     => '',
        'verify_bing'       => '',
        'verify_sogou'      => '',
        'verify_360'        => '',
        'card_show_cat'     => '1',
        'card_show_date'    => '1',
        'card_show_intro'   => '1',
        'card_show_views'   => '1',
        'card_excerpt_len'  => '60',
        'art_show_cat'      => '1',
        'art_show_date'     => '1',
        'art_show_views'    => '1',
        'art_show_tags'     => '1',
        'art_show_related'  => '1',
        'art_show_nav'      => '1',
        'art_nav_dir'       => 'time',  // time=上一篇更早（主流）/ list=上一篇更新（与列表左右一致）
        'cache_flush_on_save' => '1',   // 保存主题设置时自动清图片缓存
        'art_show_comment'  => '1',
        'art_cover'         => '1',
        'art_img_shadow'    => '1',
        'art_img_lightbox'  => '1',
        'ad_head_on'        => '0',
        'ad_head'           => '',
        'ad_hero_on'        => '0',
        'ad_hero'           => '',
        'ad_list_on'        => '0',
        'ad_list'           => '',
        'ad_art_top_on'     => '0',
        'ad_art_top'        => '',
        'ad_art_bottom_on'  => '0',
        'ad_art_bottom'     => '',
        'ad_foot_on'        => '0',
        'ad_foot'           => '',
        'ad_head_moff'      => '0',   // 手机端隐藏该位置
        'ad_hero_moff'      => '0',
        'ad_list_moff'      => '0',
        'ad_art_top_moff'   => '0',
        'ad_art_bottom_moff' => '0',
        'ad_foot_moff'      => '0',
        'sm_full'           => '1',
        'sm_day'            => '1',
        'sm_week'           => '1',
        'sm_month'          => '1',
        'sm_limit'          => '2000',
        'sm_freq'           => 'daily',
        'sm_priority'       => '0.8',
        'sm_span'           => 'day',
        'site_host'         => '',
        'sm_include_tag'    => '0',
        'baidu_token'       => '',
        // 标签云独立页面（装上即用，无需后台建页面）
        'tags_on'           => '1',    // 总开关
        'tags_nav'          => '1',    // 顶部导航显示「标签云」入口
        'tags_title'        => '',     // 留空用「标签云」
        'tags_desc'         => '',     // 留空用默认说明
        'tags_min'          => '2',    // 只列被 N 篇以上文章使用的标签，1 = 全部
        // 留言本独立页面（页面 + 评论，套用「留言本」模板即生效）
        'gb_on'             => '1',             // 总开关
        'gb_title'          => '',              // 留空用页面标题
        'gb_desc'           => '',              // 留空用默认说明
        'gb_nick_mode'      => 'optional',      // required / optional / hidden
        'gb_nick_default'   => '路过的朋友',     // 昵称留空 / 隐藏时使用
        'gb_mail_mode'      => 'hidden',        // required / optional / hidden
        'gb_avatar'         => 'initial',       // initial 昵称首字牌 / builtin 内置头像
        'gb_notice'         => '',              // 留言须知（多行文本）
        'gb_no_external'    => '1',             // 禁止外链，只允许站内链接
        'gb_like'           => '1',             // 卡片点赞（仅存本地）
        'gb_max'            => '500',           // 单条字数上限
        'gb_per'            => '12',            // 每页留言条数
        'gb_verify'         => 'inherit',       // inherit 跟随系统 / off 留言本不要验证码
    );
}

/** 开关型配置：返回 true / false */
function np_on($key)
{
    return newspro_get($key) === '1';
}

function newspro_get($key)
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    if (isset($cfg->$key) && $cfg->$key !== '') {
        return $cfg->$key;
    }
    $def = newspro_defaults();
    return isset($def[$key]) ? $def[$key] : '';
}

/**
 * SEO 模板占位符替换：把 {site} {sep} {cate} {title} {tags} 换掉
 * 模板为空时返回空串，调用方据此走默认逻辑
 */
function np_seo_tpl($tpl, $map)
{
    $tpl = trim((string) $tpl);
    if ($tpl === '') {
        return '';
    }
    $repl = array();
    foreach ((array) $map as $k => $v) {
        $repl['{' . $k . '}'] = trim((string) $v);
    }
    $out = trim(strtr($tpl, $repl));
    return preg_replace('/\s{2,}/u', ' ', $out);
}

/**
 * 关键词收尾过滤：去空、去重、按字数跳过过长词、按数量上限截断
 */
function np_kw_final($kw)
{
    $kw = trim((string) $kw);
    if ($kw === '') {
        return '';
    }
    $max   = (int) newspro_get('seo_keys_max');
    $dedup = (string) newspro_get('seo_keys_dedup') === '1';
    $skip  = (int) newspro_get('seo_keys_skip_len');
    $arr   = explode(',', $kw);
    $out   = array();
    foreach ($arr as $w) {
        $w = trim($w);
        if ($w === '') {
            continue;
        }
        if ($skip > 0 && mb_strlen($w, 'UTF-8') > $skip) {
            continue;
        }
        if ($dedup && in_array($w, $out, true)) {
            continue;
        }
        $out[] = $w;
        if ($max > 0 && count($out) >= $max) {
            break;
        }
    }
    return mb_substr(implode(',', $out), 0, 180, 'UTF-8');
}

function newspro_esc($s)
{    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function newspro_date($article)
{
    return date('Y-m-d', (int) $article->PostTime);
}

/**
 * 日期块（2.0.7）
 * 列表里把日期做成一个视觉块，比一行灰字更醒目，也更有节奏。
 * $style = 'a' 竖块（带边框，用于榜单/列表）；'c' 无框（用于窄侧栏）
 */
function newspro_dateblock($article, $style = 'a')
{
    if (!np_on('date_block')) {
        return '';
    }
    $t = (int) $article->PostTime;
    $day = (int) date('j', $t);
    $month = (int) date('n', $t);
    $year = date('Y', $t);
    $dstr = $day < 10 ? '0' . $day : (string) $day;
    if ($style === 'c') {
        return '<span class="np-db np-db-c"><b>' . $dstr . '</b><em>' . $month . '月</em></span>';
    }
    $extra = $year !== date('Y') ? '<u>' . $year . '</u>' : '';
    $today = date('Y-m-d') === date('Y-m-d', $t) ? ' is-today' : '';
    return '<span class="np-db np-db-a' . $today . '"><b>' . $dstr . '</b><em>' . $month . '月</em>' . $extra . '</span>';
}

function newspro_cat_name($article)
{
    global $zbp;
    if (!is_object($article)) {
        return '';
    }
    if (isset($article->Category) && is_object($article->Category) && $article->Category->Name !== '') {
        return $article->Category->Name;
    }
    $cid = (int) $article->CateID;
    if ($cid > 0 && isset($zbp->categorys[$cid]) && $zbp->categorys[$cid]->Name !== '') {
        return $zbp->categorys[$cid]->Name;
    }
    return '';
}

/** GD 缩略图（按需生成，缓存到 zb_users/cache/newspro_thumb/） */
function newspro_thumb($article, $w = 400, $h = 250)
{
    global $zbp;
    if (newspro_get('thumb_on') !== '1') {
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

    $dir = $zbp->usersdir . 'cache/newspro_thumb/';
    $file = md5($src) . '-' . $w . 'x' . $h . '.jpg';
    $url = $zbp->host . 'zb_users/cache/newspro_thumb/' . $file;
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
        case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($local); break;
        case IMAGETYPE_PNG:  $im = @imagecreatefrompng($local); break;
        case IMAGETYPE_GIF:  $im = @imagecreatefromgif($local); break;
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
function newspro_img_wh($url)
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
function newspro_cover_img($article, $maxw = 1200, $maxh = 560)
{
    global $zbp;
    if (newspro_get('thumb_on') !== '1' || !is_object($article)) {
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
    $dir = $zbp->usersdir . 'cache/newspro_cover/';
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
    $url = $zbp->host . 'zb_users/cache/newspro_cover/' . $file;
    if (is_file($dir . $file)) {
        return $url;
    }
    switch ($info[2]) {
        case IMAGETYPE_JPEG: $im = @imagecreatefromjpeg($local); break;
        case IMAGETYPE_PNG:  $im = @imagecreatefrompng($local); break;
        case IMAGETYPE_GIF:  $im = @imagecreatefromgif($local); break;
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
function newspro_strip_first_image($html)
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
function newspro_cover_articles($count = 5, $where = null, $skip = 0)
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

/** 首页头图（优先用后台配置的图片，其次自动取最新带封面文章） */
function newspro_slider_html()
{
    if (!np_on('show_slider')) {
        return '';
    }
    $custom = trim((string) newspro_get('slider_images'));
    if ($custom !== '') {
        $items = '';
        $i = 0;
        foreach (preg_split('/\r\n|\r|\n/', $custom) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $img = isset($parts[0]) ? $parts[0] : '';
            if ($img === '') {
                continue;
            }
            $img = np_webp_swap($img);
            if (strpos($img, 'http') !== 0) {
                $img = $GLOBALS['zbp']->host . 'zb_users/theme/' . $GLOBALS['zbp']->theme . '/' . ltrim($img, '/');
            }
            $title = isset($parts[1]) ? $parts[1] : '';
            $link = isset($parts[2]) ? trim($parts[2]) : '';
            $i++;
            $items .= '<a class="np-slide' . ($i === 1 ? ' is-active' : '') . '"'
                . ($link !== '' ? ' href="' . newspro_esc($link) . '"' : '')
                . ' style="background-image:url(' . newspro_esc($img) . ')">'
                . '<span class="np-slide-shade"></span>'
                . '<span class="np-slide-body">'
                . '<span class="np-slide-title">' . newspro_esc($title) . '</span>'
                . '</span></a>';
        }
        if ($i > 0) {
            return '<div class="np-slider" data-slider data-interval="' . (int) newspro_get('slider_interval') . '">' . $items . '</div>';
        }
    }
    $count = (int) newspro_get('slider_count');
    if ($count <= 0) {
        return '';
    }
    $arts = newspro_cover_articles($count);
    if (empty($arts)) {
        return '';
    }
    $items = '';
    $i = 0;
    foreach ($arts as $a) {
        $img = newspro_thumb($a, 1200, 675);
        if ($img === '') {
            continue;
        }
        $i++;
        $items .= '<a class="np-slide' . ($i === 1 ? ' is-active' : '') . '" href="' . newspro_esc($a->Url) . '"'
            . ' style="background-image:url(' . newspro_esc($img) . ')">'
            . '<span class="np-slide-shade"></span>'
            . '<span class="np-slide-body">'
            . (newspro_cat_name($a) !== '' ? '<span class="np-slide-tag">' . newspro_esc(newspro_cat_name($a)) . '</span>' : '')
            . '<span class="np-slide-title">' . newspro_esc($a->Title) . '</span>'
            . '<span class="np-slide-meta">' . newspro_date($a) . ' · 阅读 ' . (int) $a->ViewNums . '</span>'
            . '</span></a>';
    }
    if ($i === 0) {
        return '';
    }
    return '<div class="np-slider" data-slider data-interval="' . (int) newspro_get('slider_interval') . '">' . $items . '</div>';
}

/** 热点推荐：1 条主推 + N 条紧凑列表 */
function newspro_hot_html()
{
    global $zbp;
    if (!np_on('show_hot')) {
        return '';
    }
    $n = (int) newspro_get('hot_count');
    if ($n <= 0) {
        $n = 8;
    }
    // 后台指定了列表文章：按填写顺序输出，填几条显示几条（最多 20），留空则自动取热门
    $custom = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) newspro_get('hot_list_urls')) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $one = newspro_article_by_url($line);
        if ($one) {
            $custom[] = $one;
        }
        if (count($custom) >= 20) {
            break;
        }
    }
    if ($custom) {
        $arts = $custom;
    } else {
        $arts = $zbp->GetArticleList('*', null, array('log_ViewNums' => 'DESC'), $n + 1, null);
        if (empty($arts)) {
            $arts = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n + 1, null);
        }
    }
    if (empty($arts)) {
        return '';
    }
    $lead = null;
    // 顶部主推：后台填了文章网址就用它，否则取阅读最高的第一篇
    $lead_url = trim((string) newspro_get('hot_lead_url'));
    if ($lead_url === '') {
        $legacy = trim((string) newspro_get('hot_lead_id'));
        if ($legacy !== '' && (int) $legacy > 0) {
            $lead_url = (string) (int) $legacy;
        }
    }
    if ($lead_url !== '' && np_on('hot_lead')) {
        $found = newspro_article_by_url($lead_url);
        if ($found) {
            $lead = $found;
            $rest = array();
            foreach ($arts as $a) {
                if ((int) $a->ID !== (int) $lead->ID) {
                    $rest[] = $a;
                }
            }
            if (!$custom && count($rest) < $n) {
                $more = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n + 5, null);
                foreach ($more as $a) {
                    if ((int) $a->ID === (int) $lead->ID) {
                        continue;
                    }
                    $dup = false;
                    foreach ($rest as $r) {
                        if ((int) $r->ID === (int) $a->ID) {
                            $dup = true;
                            break;
                        }
                    }
                    if (!$dup) {
                        $rest[] = $a;
                    }
                    if (count($rest) >= $n) {
                        break;
                    }
                }
            }
            $arts = $custom ? $rest : array_slice($rest, 0, $n);
        }
    }
    if ($lead === null && np_on('hot_lead')) {
        $lead = array_shift($arts);
    }

    $rows = '';
    foreach ($arts as $a) {
        $rows .= '<li><a href="' . newspro_esc($a->Url) . '">'
            . (newspro_cat_name($a) !== '' ? '<em class="np-tag">' . newspro_esc(newspro_cat_name($a)) . '</em>' : '')
            . '<span class="np-hot-t">' . newspro_esc($a->Title) . '</span>'
            . '<span class="np-hot-d">' . (np_on('date_block') ? newspro_dateblock($a, 'c') : newspro_date($a)) . '</span></a></li>';
    }

    $lead_html = '';
    if ($lead) {
        $lead_html = '<a class="np-hot-lead" href="' . newspro_esc($lead->Url) . '">'
            . '<h3 class="np-lead-title">' . newspro_esc($lead->Title) . '</h3>'
            . '<p class="np-lead-desc">' . newspro_esc($lead->Intro) . '</p>'
            . '<span class="np-lead-meta">' . (newspro_cat_name($lead) !== '' ? newspro_esc(newspro_cat_name($lead)) . ' · ' : '') . newspro_date($lead) . '</span>'
            . '</a>';
    }

    $np_hot_t = trim((string) newspro_get('hot_title'));
    if ($np_hot_t === '') {
        $np_hot_t = '热点推荐';
    }

    return '<section class="np-hot">'
        . '<header class="np-block-head"><h2 class="np-block-title">' . newspro_esc($np_hot_t) . '</h2><span class="np-block-sub">HOT</span></header>'
        . $lead_html
        . ($rows !== '' ? '<ul class="np-hot-list">' . $rows . '</ul>' : '')
        . '</section>';
}

/** 无配图时的备用封面（img/fallback-1..6.webp，按文章 ID 轮换） */
function newspro_fallback_img($article)
{
    global $zbp;
    $n = 6;
    $id = isset($article->ID) ? (int) $article->ID : 0;
    $idx = ($id % $n) + 1;
    return $zbp->host . 'zb_users/theme/' . $zbp->theme . '/img/fallback-' . $idx . '.webp';
}

/** 单张卡片 */
function newspro_card_html($article, $tag = false)
{
    $img = newspro_thumb($article, 480, 300);
    if ($img === '') {
        $img = newspro_fallback_img($article);
    }
    $raw_title = (string) $article->Title;
    if (stripos($raw_title, '<strong>') !== false) {
        $title_html = newspro_esc(strip_tags($raw_title, '<strong>'));
        $title_html = str_replace(array('&lt;strong&gt;', '&lt;/strong&gt;'), array('<strong class="np-kw">', '</strong>'), $title_html);
    } else {
        $title_html = newspro_esc($raw_title);
    }
    $img_dim = '';
    $wh = newspro_img_wh($img);
    if ($wh) {
        $img_dim = ' width="' . $wh[0] . '" height="' . $wh[1] . '"';
    }
    $thumb = '<span class="np-card-thumb"><img src="' . newspro_esc($img) . '" alt="' . newspro_esc(strip_tags($raw_title)) . '" loading="lazy" decoding="async"' . $img_dim . ' />'
        . ($tag && np_on('card_show_cat') && newspro_cat_name($article) !== '' ? '<span class="np-card-tag">' . newspro_esc(newspro_cat_name($article)) . '</span>' : '')
        . '</span>';

    $meta = '';
    if (!$tag && np_on('card_show_cat') && newspro_cat_name($article) !== '') {
        $meta .= '<em class="np-card-cat">' . newspro_esc(newspro_cat_name($article)) . '</em>';
    }
    if (np_on('card_show_date')) {
        $meta .= '<time>' . newspro_date($article) . '</time>';
    }
    if (np_on('card_show_views')) {
        $meta .= '<em class="np-card-views">阅读 ' . (int) $article->ViewNums . '</em>';
    }

    $intro = '';
    if (np_on('card_show_intro')) {
        $len = (int) newspro_get('card_excerpt_len');
        if ($len <= 0) {
            $len = 60;
        }
        $txt = trim(strip_tags((string) $article->Intro));
        if ($txt === '') {
            $txt = trim(strip_tags((string) $article->Content));
        }
        $txt = trim(preg_replace('/\s+/u', ' ', $txt));
        $full = $txt;
        if (function_exists('mb_substr')) {
            $txt = mb_substr($txt, 0, $len, 'UTF-8');
        } else {
            $txt = substr($txt, 0, $len);
        }
        if ($txt !== '' && $txt !== $full) {
            $txt = rtrim($txt, " \t\n\r\x0B,，、;；:：。.") . '…';
        }
        if ($txt !== '') {
            $intro = '<span class="np-card-intro">' . newspro_esc($txt) . '</span>';
        }
    }

    return '<article class="np-card"><a class="np-card-link" href="' . newspro_esc($article->Url) . '">'
        . $thumb
        . '<span class="np-card-body"><span class="np-card-title">' . $title_html . '</span>'
        . $intro
        . ($meta !== '' ? '<span class="np-card-meta">' . $meta . '</span>' : '')
        . '</span></a></article>';
}

/** 首页：分类栏目（后台可自由指定分类、顺序与自定义标题；留空按顶级分类自动取） */
function newspro_cat_sections_html()
{
    global $zbp;
    if (!np_on('show_cats')) {
        return '';
    }
    $num = (int) newspro_get('cat_section_num');
    if ($num <= 0) {
        $num = 4;
    }
    $raw = trim((string) newspro_get('cat_list'));
    $rows = array();
    if ($raw === '-') {
        return '';
    }
    if ($raw !== '') {
        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $p = array_pad(explode('|', $line, 2), 2, '');
            $cid = (int) trim($p[0]);
            if ($cid <= 0) {
                continue;
            }
            $rows[] = array('id' => $cid, 'title' => trim($p[1]));
        }
    }
    if (empty($rows)) {
        $max = (int) newspro_get('cat_sections');
        if ($max <= 0) {
            $max = 4;
        }
        $done = 0;
        foreach ($zbp->categorys as $cate) {
            if ((int) $cate->ID <= 0) {
                continue;
            }
            $rows[] = array('id' => (int) $cate->ID, 'title' => '');
            $done++;
            if ($done >= $max) {
                break;
            }
        }
    }

    $html = '';
    foreach ($rows as $r) {
        $cid = (int) $r['id'];
        if (!isset($zbp->categorys[$cid])) {
            continue;
        }
        $cate = $zbp->categorys[$cid];
        $arts = $zbp->GetArticleList('*', array(array('=', 'log_CateID', $cid)), array('log_PostTime' => 'DESC'), $num, null);
        if (empty($arts)) {
            continue;
        }
        $cards = '';
        foreach ($arts as $a) {
            $cards .= newspro_card_html($a, true);
        }
        $title = $r['title'] !== '' ? $r['title'] : $cate->Name;
        $html .= '<section class="np-sec">'
            . '<header class="np-block-head">'
            . '<h2 class="np-block-title"><a href="' . newspro_esc($cate->Url) . '">' . newspro_esc($title) . '</a></h2>'
            . '<span class="np-block-sub">' . (int) $cate->Count . ' 篇</span>'
            . '<a class="np-block-more" href="' . newspro_esc($cate->Url) . '">查看更多 ›</a>'
            . '</header>'
            . '<div class="np-grid np-grid-4">' . $cards . '</div>'
            . '</section>';
    }
    return $html;
}

/** 榜单：热门阅读 / 最新发布 / 栏目总览 */
function newspro_rank_html()
{
    global $zbp;
    if (!np_on('show_ranks')) {
        return '';
    }
    $n = (int) newspro_get('rank_count');
    if ($n <= 0) {
        $n = 10;
    }

    $hot = $zbp->GetArticleList('*', null, array('log_ViewNums' => 'DESC'), $n, null);
    $new = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n, null);

    $col = function ($title, $sub, $items, $mode) {
        $rows = '';
        $i = 0;
        foreach ($items as $a) {
            $i++;
            $no = '<span class="np-rank-no' . ($i <= 3 ? ' is-top' : '') . '">' . $i . '</span>';
            $link = '<a href="' . newspro_esc($a->Url) . '">' . newspro_esc($a->Title) . '</a>';
            $vw = (int) $a->ViewNums;
            $vs = $vw >= 10000 ? (round($vw / 10000, 1) . '万') : (string) $vw;
            if (np_on('date_block')) {
                // 2.0.8：热门阅读也带日期块；阅读数做成和日期块同一套的小方块，数字下面写「阅」
                $vw_html = $mode === 'hot'
                    ? '<span class="np-db np-db-a np-db-vw" title="阅读 ' . $vw . '"><b>' . $vs . '</b><em>阅</em></span>'
                    : '';
                $rows .= '<li class="has-db">' . $no . $link
                    . newspro_dateblock($a, 'a') . $vw_html . '</li>';
            } else {
                $rows .= '<li>' . $no . $link
                    . '<span class="np-rank-tip">' . ($mode === 'hot' ? $vs : newspro_date($a)) . '</span></li>';
            }
        }
        return '<div class="np-rank-col"><header class="np-block-head"><h2 class="np-block-title">' . $title . '</h2>'
            . '<span class="np-block-sub">' . $sub . '</span></header><ol class="np-rank-list">' . $rows . '</ol></div>';
    };

    $cate_rows = '';
    $ci = 0;
    foreach ($zbp->categorys as $cate) {
        if ((int) $cate->ID <= 0) {
            continue;
        }
        $ci++;
        $cnt = (int) $cate->Count;
        $cnt_s = $cnt >= 10000 ? (round($cnt / 10000, 1) . '万') : (string) $cnt;
        $cate_rows .= '<li class="has-db"><span class="np-rank-no' . ($ci <= 3 ? ' is-top' : '') . '">' . $ci . '</span>'
            . '<a href="' . newspro_esc($cate->Url) . '">' . newspro_esc($cate->Name) . '</a>'
            . '<span class="np-db np-db-a np-db-vw" title="' . $cnt . ' 条"><b>' . $cnt_s . '</b><em>条</em></span></li>';
        if ($ci >= $n) {
            break;
        }
    }

    return '<section class="np-ranks">'
        . $col('热门阅读', 'VIEWS', $hot, 'hot')
        . $col('最新发布', 'NEW', $new, 'new')
        . '<div class="np-rank-col"><header class="np-block-head"><h2 class="np-block-title">栏目总览</h2>'
        . '<span class="np-block-sub">CHANNEL</span></header><ol class="np-rank-list">' . $cate_rows . '</ol></div>'
        . '</section>';
}

/**
 * 友链图标（2.0.7 / 2.1.0 起默认关闭）
 * 默认不显示图标，需要时可在后台开启，并可指定图标接口；
 * 接口留空则直连对方站点，加载失败时按设置回退成「域名首字母」彩色方块，避免红叉。
 */
function newspro_favicon_html($url)
{
    if (!np_on('friend_icon')) {
        return '';
    }
    $host = strtolower((string) parse_url(trim((string) $url), PHP_URL_HOST));
    if ($host === '') {
        $host = strtolower(trim((string) $url));
    }
    $host = preg_replace('~^www\.~', '', $host);
    $host = preg_replace('~[/:?#].*$~', '', $host);
    if ($host === '' || strpos($host, '.') === false) {
        return '';
    }
    $palette = array('#ff6a00', '#2f6fed', '#12a594', '#7c5cff', '#e8447a', '#d99a00');
    $color = $palette[abs((int) crc32($host)) % 6];
    $letter = strtoupper(function_exists('mb_substr') ? mb_substr($host, 0, 1, 'UTF-8') : substr($host, 0, 1));
    $keep_letter = newspro_get('friend_icon_fb') !== 'none';

    $html = '<span class="np-flink-ic" style="--np-ic:' . $color . '">';
    if ($keep_letter) {
        $html .= '<i>' . newspro_esc($letter) . '</i>';
    }
    $api = trim((string) newspro_get('friend_icon_api'));
    $src = '';
    if ($api !== '') {
        $src = str_replace(array('{host}', '{domain}'), rawurlencode($host), $api);
    } else {
        $src = 'https://' . $host . '/favicon.ico';
    }
    $onerr = $keep_letter ? "this.remove()" : "this.parentNode.remove()";
    $html .= '<img src="' . newspro_esc($src) . '" alt="" width="16" height="16" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="' . $onerr . '">';
    $html .= '</span>';

    return $html;
}

/** 友情链接：每行「名称|链接」 */
function newspro_friend_html()
{
    $raw = trim((string) newspro_get('friend_links'));
    if ($raw === '') {
        return '';
    }
    $items = '';
    $lines = preg_split('/\r\n|\r|\n/', $raw);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        if (strpos($line, '|') !== false) {
            list($name, $url) = array_pad(explode('|', $line, 2), 2, '');
            $u = trim($url);
            $items .= '<a class="np-flink" href="' . newspro_esc($u) . '" target="_blank" rel="nofollow noopener">'
                . newspro_favicon_html($u) . '<span class="np-flink-n">' . newspro_esc(trim($name)) . '</span></a>';
        } else {
            $items .= '<span class="np-flink">' . newspro_esc($line) . '</span>';
        }
    }
    if ($items === '') {
        return '';
    }
    return '<section class="np-friends"><header class="np-block-head"><h2 class="np-block-title">' . newspro_esc(newspro_get('friend_title')) . '</h2></header>'
        . '<div class="np-flinks">' . $items . '</div></section>';
}

/** 三个固定单页：标题 => 别名 */
function np_footer_page_defs()
{
    return array(
        '关于我们' => 'about',
        '联系我们' => 'contact',
        '免责声明' => 'disclaimer',
    );
}

/** 按别名或标题查找已发布的单页，找不到返回 null */
function np_footer_find_page($alias, $title)
{
    global $zbp;
    foreach ($zbp->GetPageList() as $pg) {
        if ((int) $pg->Status !== 0) {
            continue;
        }
        if ($alias !== '' && strcasecmp(trim((string) $pg->Alias), $alias) === 0) {
            return $pg;
        }
        if (trim((string) $pg->Title) === $title) {
            return $pg;
        }
    }
    return null;
}

/** 信息单页：给正文 h2 加锚点，并返回目录数组 */
function np_pageinfo_prepare($content)
{
    $toc = array();
    $html = preg_replace_callback('#<h2([^>]*)>(.*?)</h2>#is', function ($m) use (&$toc) {
        $text = trim(strip_tags($m[2]));
        if ($text === '') {
            return $m[0];
        }
        $id = 'sec-' . (count($toc) + 1);
        $toc[] = array('id' => $id, 'text' => $text);
        $attrs = $m[1];
        if (stripos($attrs, 'id=') === false) {
            $attrs .= ' id="' . $id . '"';
        }
        return '<h2' . $attrs . '>' . $m[2] . '</h2>';
    }, (string) $content);

    $sections = array();
    $lead = '';
    if (preg_match_all('#<h2([^>]*\bid="sec-\d+"[^>]*)>(.*?)</h2>#is', $html, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
        $lead = trim(substr($html, 0, $m[0][0][1]));
        $n = count($m);
        for ($i = 0; $i < $n; $i++) {
            $start = $m[$i][0][1] + strlen($m[$i][0][0]);
            $end = ($i + 1 < $n) ? $m[$i + 1][0][1] : strlen($html);
            $sections[] = array(
                'no' => sprintf('%02d', $i + 1),
                'id' => 'sec-' . ($i + 1),
                'title' => trim(strip_tags($m[$i][2][0])),
                'body' => trim(substr($html, $start, $end - $start)),
            );
        }
    } else {
        $lead = $html;
    }
    return array('html' => $html, 'toc' => $toc, 'lead' => $lead, 'sections' => $sections);
}

/** 三页首次创建时的默认正文（之后在后台「页面管理」里改；不写站名，统一用「我们 / 本站」） */
function np_footer_page_seed($title)
{
    global $zbp;
    $contact = trim((string) newspro_get('foot_contact'));
    $contact_line = $contact === '' ? '邮箱：请在此处填写联系邮箱' : $contact;
    $gb = np_site_host() . '2.html';
    foreach ($zbp->GetPageList() as $pg) {
        if ((string) $pg->Template === 'guestbook') { $gb = $pg->Url; break; }
    }
    $contact_pg = np_footer_find_page('contact', '联系我们');
    $contact_url = $contact_pg ? $contact_pg->Url : '#';
    switch ($title) {
        case '关于我们':
            return '<h2>我们是谁</h2>'
                . '<p>本站是一个以内容分享为主的中文站点，按栏目分类整理，方便按主题浏览。</p>'
                . '<p>我们尽量把该说清楚的写清楚：每篇内容的来源与作者、失效的链接、过时的信息，都会持续回修。</p>'
                . '<h2>我们做什么</h2>'
                . '<ul><li>整理与发布公开内容，尽量标注来源与作者；</li>'
                . '<li>按栏目做聚合与归档，让同一主题的内容能一次看全；</li>'
                . '<li>维护标签体系，支持按标签、按栏目、按时间检索。</li></ul>'
                . '<h2>内容说明</h2>'
                . '<p>站内部分内容来自公开渠道，版权归原作者所有。若你是权利人且不希望内容被展示，可通过<a href="' . newspro_esc($contact_url) . '">「联系我们」</a>告知，我们会尽快处理。</p>';
        case '联系我们':
            return '<h2>联系渠道</h2>'
                . '<ul><li><strong>联系方式</strong>' . newspro_esc($contact_line) . '</li>'
                . '<li><strong>留言本</strong>有想法、有纠错，直接<a href="' . newspro_esc($gb) . '">在留言页说</a>，看到都会回</li>'
                . '<li><strong>版权与下架</strong>请附具体链接与权利证明，便于快速核实</li></ul>'
                . '<h2>回复时间</h2>'
                . '<p>一般 1~3 个工作日内回复。涉及版权下架请求，会在核实后立即删除或调整相关内容，并回信说明处理结果。</p>';
        case '免责声明':
            return '<h2>站点性质</h2>'
                . '<p>本站为非商业性质的内容分享站点，所载内容仅供浏览与交流参考，不构成任何形式的建议或承诺。</p>'
                . '<h2>内容来源与版权</h2>'
                . '<ul><li>站内内容部分来自公开渠道，转载时尽量注明来源与作者；</li>'
                . '<li>版权归原作者及原发布平台所有，本站不主张相关权利；</li>'
                . '<li>如权利人认为内容不宜展示，请通过「联系我们」告知，核实后立即删除或调整。</li></ul>'
                . '<h2>链接与外部内容</h2>'
                . '<p>站内可能包含指向第三方网站的链接，其内容与服务由该第三方负责，本站不对其准确性、合法性作担保。</p>'
                . '<h2>责任限制</h2>'
                . '<p>因使用或无法使用本站内容产生的任何直接或间接损失，本站不承担责任。继续浏览即视为接受本声明。</p>';
    }
    return '<p>' . newspro_esc($title) . '</p>';
}

/** 页脚链接行：仅后台自定义链接（关于我们 / 联系我们 / 免责声明 / 网站地图 …），不再混入友情链接 */
function np_footer_links_html()
{
    $rows = array();
    $raw = trim((string) newspro_get('footer_links'));
    if ($raw === '-') {
        $raw = '';
    }
    if ($raw === '') {
        $raw = '网站地图|' . np_site_host() . 'sitemap.xml';
    }
    $manual = array();
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        list($name, $url) = array_pad(explode('|', $line, 2), 2, '');
        $manual[trim($name)] = trim($url);
    }
    foreach ($manual as $name => $url) {
        if ($name === '') {
            continue;
        }
        if ($url === '') {
            $rows[] = '<span class="np-flink">' . newspro_esc($name) . '</span>';
        } else {
            $rows[] = '<a class="np-flink" href="' . newspro_esc($url) . '">' . newspro_esc($name) . '</a>';
        }
    }
    return implode('<span class="np-fl-sep">|</span>', $rows);
}

/** 页脚声明段落（每行一段） */
function np_footer_notice_html()
{
    $raw = trim((string) newspro_get('footer_notice'));
    if ($raw === '') {
        return '';
    }
    $out = '';
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out .= '<p>' . newspro_esc($line) . '</p>';
        }
    }
    return $out;
}

/** 列表分页：每页文章数 + 页码按钮个数（后台可控） */
function newspro_viewlist_core(&$type, &$page, &$category, &$author, &$datetime, &$tag, &$w, &$pagebar)
{
    if (!is_object($pagebar)) {
        return;
    }
    if ($type === 'index') {
        $per = (int) newspro_get('home_count');
        $pager = (int) newspro_get('home_pager');
    } else {
        $per = (int) newspro_get('cate_count');
        $pager = (int) newspro_get('cate_pager');
    }
    if ($per > 0) {
        $pagebar->PageCount = $per;
    }
    if ($pager > 2) {
        $pagebar->PageBarCount = $pager;
    }
}

/** 缩略图 URL（已转义，可直接写给模板） */
function newspro_thumb_url($article, $w = 480, $h = 300)
{
    return newspro_esc(newspro_thumb($article, $w, $h));
}

/** 按后台指定的文章 ID 列表取文章（顺序与填写一致，跳过无效 ID） */
function newspro_articles_by_ids($raw, $limit = 0)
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
function newspro_article_by_url($url)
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

/** 头图下方两条小图文（后台可填网址，可追加「网址|图片」自定封面，留空取最新带封面的文章） */
function newspro_sub_html()
{
    if (!np_on('show_sub')) {
        return '';
    }
    $picked = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) newspro_get('sub_urls')) as $line) {
        $img = '';
        if (strpos($line, '|') !== false) {
            // 一行两条信息：网址|图片地址
            $kv = explode('|', $line, 2);
            $line = $kv[0];
            $img = newspro_sub_img_url(trim($kv[1]));
        }
        // 先按文章找，找不到再按独立页面找（信息单页也能填进来）
        $a = newspro_pick_by_url($line);
        if ($a) {
            $picked[] = array($a, $img);
        }
        if (count($picked) >= 2) {
            break;
        }
    }
    if (empty($picked)) {
        foreach (newspro_articles_by_ids(newspro_get('sub_ids'), 2) as $one) {
            $picked[] = array($one, '');
        }
    }
    if (empty($picked)) {
        foreach (newspro_cover_articles(2, null, (int) newspro_get('slider_count')) as $one) {
            $picked[] = array($one, '');
        }
    }
    if (count($picked) < 1) {
        return '';
    }
    $out = '';
    $i = 0;
    foreach ($picked as $it) {
        $i++;
        if ($i > 2) {
            break;
        }
        $a = $it[0];
        $img = $it[1] !== '' ? $it[1] : newspro_thumb($a, 360, 220);
        if ($img === '') {
            $img = newspro_fallback_img($a);
        }
        // 独立页面没有分类，标签位直接不输出，避免留一个空胶囊
        $cat = newspro_cat_name($a);
        $tag = $cat !== '' ? '<em class="np-tag">' . newspro_esc($cat) . '</em>' : '';
        $out .= '<a class="np-sub" href="' . newspro_esc($a->Url) . '">'
            . '<span class="np-sub-img"><img src="' . newspro_esc($img) . '" alt="' . newspro_esc($a->Title) . '" loading="lazy" /></span>'
            . '<span class="np-sub-body">' . $tag
            . '<strong class="np-sub-title">' . newspro_esc($a->Title) . '</strong>'
            . '<time class="np-sub-date">' . newspro_date($a) . '</time>'
            . '<span class="np-sub-more">查看详情</span></span>'
            . '</a>';
    }
    return '<div class="np-subrow">' . $out . '</div>';
}

/** 小图文自定封面：补全成完整地址（支持 /zb_users/upload/x.jpg 与直接填文件名） */
function newspro_sub_img_url($u)
{
    global $zbp;
    $u = trim((string) $u);
    if ($u === '') {
        return '';
    }
    if (stripos($u, 'http') === 0 || stripos($u, '//') === 0) {
        return $u;
    }
    return $zbp->host . ltrim($u, '/');
}

/** 精选卡片用：先按文章找，找不到再按独立页面找（Z-Blog 的文章与页面在不同查询入口） */
function newspro_pick_by_url($url)
{
    global $zbp;
    $url = trim((string) $url);
    if ($url === '') {
        return null;
    }
    $one = newspro_article_by_url($url);
    if ($one) {
        return $one;
    }
    $id = 0;
    if (preg_match('/^[0-9]+$/', $url)) {
        $id = (int) $url;
    } elseif (preg_match('/[?&]id=([0-9]+)/i', $url, $m)) {
        $id = (int) $m[1];
    } elseif (preg_match('#/([0-9]+)\.html?$#i', $url, $m)) {
        $id = (int) $m[1];
    }
    if ($id > 0) {
        $page = $zbp->GetPageList('*', array(array('=', 'log_ID', $id)), null, 1, null);
        if (!empty($page)) {
            return $page[0];
        }
    }
    $path = (string) parse_url($url, PHP_URL_PATH);
    if ($path === '') {
        $path = $url;
    }
    $seg = basename(rtrim($path, '/'));
    $seg = preg_replace('/\.html?$/i', '', $seg);
    if ($seg !== '' && !ctype_digit($seg)) {
        $page = $zbp->GetPageList('*', array(array('=', 'log_Alias', $seg)), null, 1, null);
        if (!empty($page)) {
            return $page[0];
        }
    }
    return null;
}

/** 首页「最新更新」上方的精选卡片（后台指定文章或页面，固定展示，空则不显示） */
function newspro_picks_html()
{
    if (!np_on('show_picks')) {
        return '';
    }
    $arts = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) newspro_get('picks_urls')) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $one = newspro_pick_by_url($line);
        if ($one) {
            $arts[] = $one;
        }
        if (count($arts) >= 8) {
            break;
        }
    }
    if (empty($arts)) {
        return '';
    }
    $cards = '';
    foreach ($arts as $a) {
        $cards .= newspro_card_html($a, false);
    }
    $n = count($arts);
    $gcls = 'np-grid np-grid-4';
    if ($n === 1) {
        $gcls = 'np-grid np-grid-single';
    } elseif ($n === 2) {
        $gcls = 'np-grid np-grid-2';
    } elseif ($n === 3) {
        $gcls = 'np-grid np-grid-3';
    }
    $t = trim((string) newspro_get('picks_title'));
    if ($t === '') {
        $t = '编辑精选';
    }
    return '<section class="np-sec np-picks"><header class="np-block-head">'
        . '<h2 class="np-block-title">' . newspro_esc($t) . '</h2><span class="np-block-sub">PICKS</span></header>'
        . '<div class="' . $gcls . '">' . $cards . '</div></section>';
}

/** 文章页：相关阅读（同分类、排除当前篇，最多 3 篇） */
function newspro_related_html($article)
{
    global $zbp;
    if (!is_object($article)) {
        return '';
    }
    $cate = (int) $article->CateID;
    $arts = $zbp->GetArticleList('*', array(array('=', 'log_CateID', $cate)), array('log_PostTime' => 'DESC'), 6, null);
    $cards = '';
    $n = 0;
    foreach ($arts as $a) {
        if ((int) $a->ID === (int) $article->ID) {
            continue;
        }
        $cards .= newspro_card_html($a, true);
        $n++;
        if ($n >= 3) {
            break;
        }
    }
    if ($cards === '') {
        return '';
    }
    return '<section class="np-sec np-related"><header class="np-block-head"><h2 class="np-block-title">相关阅读</h2>'
        . '<span class="np-block-sub">RELATED</span></header><div class="np-grid np-grid-3">' . $cards . '</div></section>';
}

/** 站点根地址（优先真实访问域名，避免缓存成 localhost） */
function np_site_host()
{
    global $zbp;
    $own = trim((string) newspro_get('site_host'));
    if ($own === '0') {
        $own = '';
    }
    if ($own !== '' && preg_match('#^https?://#i', $own) && strpos($own, 'localhost') === false) {
        return rtrim($own, '/') . '/';
    }
    $h = isset($zbp->option['ZC_BLOG_HOST']) ? trim((string) $zbp->option['ZC_BLOG_HOST']) : '';
    if ($h === '' || strpos($h, 'localhost') !== false || strpos($h, '127.0.0.1') !== false) {
        if (!empty($_SERVER['HTTP_HOST'])) {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            $h = ($https ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/';
        }
    }
    if ($h === '') {
        $h = $zbp->host;
    }
    return rtrim($h, '/') . '/';
}

/** 生成 sitemap：$span = day|week|month|all
 *  all：按全部文章数生成，一份装完（仅受 sitemap 协议上限 50000 条约束）
 *  day/week/month：每份最多 2000 条，超出自动分片
 *  文章按 500 条一批读取，内存占用与文章总量无关
 */
function np_sitemap_build($span = 'all')
{
    global $zbp;
    $file_chunk_all = 50000;
    $file_chunk_date = 2000;
    $batch = 500;
    $host = np_site_host();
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
        $x = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        if ($page === 1 && $span === 'all') {
            $x .= '<url><loc>' . htmlspecialchars($host) . '</loc><lastmod>' . date('c') . '</lastmod><changefreq>' . $freq . '</changefreq><priority>1.0</priority></url>' . "\n";
            foreach ($zbp->categorys as $c) {
                if ((int) $c->ID > 0) {
                    $x .= '<url><loc>' . htmlspecialchars($func_url($c->Url)) . '</loc><changefreq>' . $freq . '</changefreq><priority>0.6</priority></url>' . "\n";
                }
            }
            if (np_on('tags_on')) {
                $x .= '<url><loc>' . htmlspecialchars($host . 'tags.html') . '</loc><lastmod>' . date('c') . '</lastmod><changefreq>' . $freq . '</changefreq><priority>0.7</priority></url>' . "\n";
            }
            /* 独立页面（关于我们 / 联系我们 / 免责声明 / 留言本等） */
            foreach ($zbp->GetPageList() as $pg) {
                if ((int) $pg->ID > 0 && (int) $pg->Status === 0) {
                    $x .= '<url><loc>' . htmlspecialchars($func_url($pg->Url)) . '</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>' . "\n";
                }
            }
        }
        return $x;
    };

    /* 分批读取 + 实时写入，避免一次性把所有文章对象装进内存 */
    $out = array();
    $i = 1;
    $file_count = 0;
    $buf = $head(1);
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
            $buf .= '<url><loc>' . htmlspecialchars($func_url($a->Url)) . '</loc><lastmod>' . date('c', (int) $a->PostTime) . '</lastmod><changefreq>' . $af . '</changefreq><priority>' . $ap . '</priority></url>' . "\n";
            $file_count++;
            if ($file_count >= $file_chunk) {
                $file = ZBP_PATH . 'sitemap-' . $span . '-' . $i . '.xml';
                $ok = @file_put_contents($file, $buf . '</urlset>');
                $out[] = array('file' => basename($file), 'url' => $host . basename($file), 'count' => $file_count, 'ok' => $ok !== false);
                $i++;
                $file_count = 0;
                $buf = $head($i);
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
        $ok = @file_put_contents($file, $buf . '</urlset>');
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
        $index = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($keep as $bn) {
            $index .= '<sitemap><loc>' . htmlspecialchars($host . $bn) . '</loc><lastmod>' . date('c') . '</lastmod></sitemap>' . "\n";
        }
        $index .= '</sitemapindex>';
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

/** 取最近文章链接（每行一条），供站长平台主动推送复制 */
function np_push_urls($limit = 500)
{
    global $zbp;
    $arts = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), (int) $limit, null);
    $lines = array(np_site_host());
    foreach ($arts as $a) {
        $lines[] = $a->Url;
    }
    return implode("\n", $lines);
}

/** 极简 HTTP 客户端：优先 curl，没有 curl 退回 stream。$body 为 null 时发 GET */
function np_http_fetch($url, $body = null, $timeout = 15)
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        $opt = array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT => 'Lightning-Theme/1.7',
        );
        if ($body !== null) {
            $opt[CURLOPT_POST] = true;
            $opt[CURLOPT_POSTFIELDS] = $body;
            $opt[CURLOPT_HTTPHEADER] = array('Content-Type: text/plain; charset=utf-8');
        }
        curl_setopt_array($ch, $opt);
        $out = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = (string) curl_error($ch);
        curl_close($ch);
        return array('code' => $code, 'body' => (string) $out, 'err' => $err);
    }
    $ctx = array('http' => array('timeout' => $timeout, 'ignore_errors' => true));
    if ($body !== null) {
        $ctx['http']['method'] = 'POST';
        $ctx['http']['header'] = "Content-Type: text/plain; charset=utf-8\r\n";
        $ctx['http']['content'] = $body;
    }
    $out = @file_get_contents($url, false, stream_context_create($ctx));
    $code = 0;
    if (isset($http_response_header[0]) && preg_match('#\s(\d{3})\s#', $http_response_header[0], $m)) {
        $code = (int) $m[1];
    }
    return array('code' => $code, 'body' => (string) $out, 'err' => $out === false ? '请求失败' : '');
}

/** 把百度接口的错误码翻成人话 */
function np_baidu_err_text($code, $msg)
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
function np_baidu_push($token, $site, $max = 100)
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
    $api = 'http://data.zz.baidu.com/urls?site=' . rawurlencode($site) . '&token=' . rawurlencode($token);

    $q = np_http_fetch($api, null, 12);
    $qj = json_decode($q['body'], true);
    if (!is_array($qj)) {
        $hint = $q['code'] > 0 ? ('百度返回了非 JSON 内容（HTTP ' . $q['code'] . '）') : '连不上百度接口';
        return array('ok' => 0, 'msg' => $hint . ($q['err'] !== '' ? '：' . $q['err'] : '，检查服务器能否访问 data.zz.baidu.com'));
    }
    if (isset($qj['error'])) {
        return array('ok' => 0, 'msg' => np_baidu_err_text($qj['error'], isset($qj['message']) ? $qj['message'] : ''));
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
    $p = np_http_fetch($api, implode("\n", $urls), 20);
    $pj = json_decode($p['body'], true);
    if (!is_array($pj)) {
        return array('ok' => 0, 'msg' => '推送发出后没拿到有效响应（HTTP ' . $p['code'] . '）');
    }
    if (isset($pj['error'])) {
        return array('ok' => 0, 'msg' => np_baidu_err_text($pj['error'], isset($pj['message']) ? $pj['message'] : ''));
    }
    return array(
        'ok' => 1,
        'sent' => count($urls),
        'success' => isset($pj['success']) ? (int) $pj['success'] : 0,
        'remain' => isset($pj['remain']) ? (int) $pj['remain'] : 0,
    );
}

/** 老配置兼容：主题目录内 .jpg 若已有同名 .webp，自动换成 webp（升级不改用户已存的图片路径） */
function np_webp_swap($rel)
{
    $rel = trim((string) $rel);
    if ($rel === '' || preg_match('#^(https?:)?//#i', $rel) || strpos($rel, 'data:') === 0) {
        return $rel;
    }
    $len = strlen($rel);
    if ($len < 4 || strtolower(substr($rel, -4)) !== '.jpg') {
        return $rel;
    }
    $file = dirname(__FILE__) . '/' . ltrim(str_replace('\\', '/', $rel), '/');
    $webp = substr($file, 0, -4) . '.webp';
    if (is_file($webp)) {
        return substr($rel, 0, -4) . '.webp';
    }
    return $rel;
}

/** 把配置里的图片路径转成前台可用的绝对地址 */
function np_img_url($v)
{
    global $zbp;
    $v = np_webp_swap($v);
    $v = trim((string) $v);
    if ($v === '') {
        return '';
    }
    if (preg_match('#^(https?:)?//#i', $v) || strpos($v, 'data:') === 0) {
        return $v;
    }
    return np_site_host() . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($v, '/');
}

/** 生成广告位 HTML：支持「手机端隐藏」与「移动端独立代码」两种窄屏策略 */
function np_ad_box($key, $cls = '')
{
    if (newspro_get($key . '_on') !== '1') {
        return '';
    }
    $desk = trim((string) newspro_get($key));
    // 手机端隐藏：加 np-ad-desk，窄屏（≤768px）CSS 会把这一块隐藏
    $moff = (newspro_get($key . '_moff') === '1');
    return '<div class="' . trim('np-ad ' . $cls . ($moff ? ' np-ad-desk' : '')) . '">' . $desk . '</div>';
}

/** 把配置与各区块注入模板变量 */
function newspro_template_display(&$template, &$entryPage)
{
    global $zbp;
    $img_keys = array('logo_img', 'favicon', 'hero_bg');
    foreach (newspro_defaults() as $k => $v) {
        // 标签云的 tags_* 配置由 np_tags_* 单独注入，这里跳过，避免空值覆盖模板标签
        if (strpos($k, 'tags_') === 0) {
            continue;
        }
        $val = newspro_get($k);
        if (in_array($k, $img_keys, true)) {
            $val = np_img_url($val);
        }
        $template->SetTags('np_' . $k, $val);
    }
    $template->SetTags('np_slider', newspro_slider_html());
    $template->SetTags('np_sub', newspro_sub_html());
    $template->SetTags('np_picks', newspro_picks_html());
    // 广告位：桌面/移动分流后的完整 HTML
    $template->SetTags('np_ad_head_box', np_ad_box('ad_head', 'np-ad-head'));
    $template->SetTags('np_ad_hero_box', np_ad_box('ad_hero', 'np-ad-wide'));
    $template->SetTags('np_ad_list_box', np_ad_box('ad_list', 'np-ad-wide'));
    $template->SetTags('np_ad_art_top_box', np_ad_box('ad_art_top', ''));
    $template->SetTags('np_ad_art_bottom_box', np_ad_box('ad_art_bottom', ''));
    $template->SetTags('np_ad_foot_box', np_ad_box('ad_foot', 'np-ad-foot'));
    $template->SetTags('np_hot', newspro_hot_html());
    $template->SetTags('np_cat_sections', newspro_cat_sections_html());
    $template->SetTags('np_ranks', newspro_rank_html());
    $template->SetTags('np_friends', newspro_friend_html());
    // 友链显示范围：all=全站每页 / index=仅首页
    $template->SetTags('np_friends_all', newspro_get('friend_scope') === 'all');
    // 悬浮组「去留言本」按钮（2.0.7）
    $template->SetTags('np_dock_chat', np_on('dock_chat') && np_guestbook_url() !== '');
    $template->SetTags('np_gb_url', np_guestbook_url());
    $template->SetTags('np_backtop_down', np_on('backtop_down'));
    $template->SetTags('np_footer_links', np_footer_links_html());
    $template->SetTags('np_footer_notice', np_footer_notice_html());
    $template->SetTags('np_footer_stat', trim((string) newspro_get('footer_stat')));
    // 版权文字：留空则自动输出「© 年份 站点名 保留所有权利」（主题包已含 ©，PHP 内不做拼接以避开 Intellisense 误报）
    $np_copy = trim((string) newspro_get('copyright'));
    if ($np_copy === '') {
        $np_copy = '© ' . date('Y') . ' ' . $zbp->name . ' 保留所有权利';
    }
    $template->SetTags('np_copyright', $np_copy);
    // 联系方式：纯文本输出，统一转义，避免粘贴的代码破坏页脚
    $template->SetTags('np_foot_contact', htmlspecialchars(trim((string) newspro_get('foot_contact')), ENT_QUOTES, 'UTF-8'));
    // 标签云入口：装好即用，不需要后台建页面
    $template->SetTags('np_tags_url', np_tags_url());
    $template->SetTags('np_tags_nav', np_on('tags_nav') && np_on('tags_on'));
}

/* ================= 标签云独立页面 =================
 * 访问 /tags.html（或 /tags、/tagcloud.html）直接出标签云，
 * 不依赖后台建页面、不依赖选模板、不额外加伪静态规则。
 * 依赖的只是 Z-Blog 通用伪静态：未命中的路径转发给 index.php。
 */

function np_tags_paths()
{
    return array('/tags.html', '/tags', '/tagcloud.html', '/tag-cloud.html', '/tags/index.html');
}

/** 当前请求路径：去掉站点子目录，统一成 /xxx 形式 */
function np_tags_clean_path()
{
    $path = parse_url(isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    $path = '/' . ltrim((string) $path, '/');
    $base = rtrim((string) parse_url(np_site_host(), PHP_URL_PATH), '/');
    if ($base !== '' && strpos($path, $base . '/') === 0) {
        $path = substr($path, strlen($base));
    }
    return $path === '' ? '/' : $path;
}

/** 标签云地址（可带 p / q / s 参数） */
function np_tags_url($args = array())
{
    $base = np_site_host() . 'tags.html';
    $qs = array();
    if (is_array($args)) {
        foreach ($args as $k => $v) {
            if ((string) $v !== '') {
                $qs[] = rawurlencode($k) . '=' . rawurlencode((string) $v);
            }
        }
    }
    return $qs ? $base . '?' . implode('&', $qs) : $base;
}

/** 收集标签云页面的数据与 HTML 片段 */
function np_tags_payload()
{
    global $zbp;

    $per = 200;
    $page = isset($_GET['p']) ? (int) $_GET['p'] : 1;
    if ($page < 1) {
        $page = 1;
    }
    $q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
    $q = mb_substr($q, 0, 40, 'UTF-8');
    $sort = isset($_GET['s']) ? (string) $_GET['s'] : 'hot';
    if (!in_array($sort, array('hot', 'name'), true)) {
        $sort = 'hot';
    }

    $min = (int) newspro_get('tags_min');
    if ($min < 1) {
        $min = 1;
    }
    $title = trim((string) newspro_get('tags_title'));
    if ($title === '') {
        $title = '标签云';
    }
    $desc = trim((string) newspro_get('tags_desc'));
    if ($desc === '') {
        $desc = '按标签浏览全站内容，找到你关心的主题。标签越热门，字号越大。';
    }

    $where = array(array('>=', 'tag_Count', $min));
    if ($q !== '') {
        $where[] = array('LIKE', 'tag_Name', '%' . $q . '%');
    }
    $order = $sort === 'name' ? array('tag_Name' => 'ASC') : array('tag_Count' => 'DESC');

    $pb = new Pagebar('javascript:;');
    $pb->PageCount = $per;
    $pb->PageNow = $page;
    $list = $zbp->GetTagList('*', $where, $order, array(($page - 1) * $per, $per), array('pagebar' => $pb));
    $total = (int) $pb->Count;
    $page_all = $total > 0 ? (int) ceil($total / $per) : 0;
    if ($page_all > 0 && $page > $page_all) {
        $page = $page_all;
    }

    $esc = function ($s) {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    };

    /* 标签胶囊列表 */
    $list_html = '';
    foreach ($list as $t) {
        $n = (int) $t->Count;
        $list_html .= '<a class="np-chip" href="' . $esc($t->Url) . '" title="' . $esc($t->Name) . ' · ' . $n . ' 篇">'
            . $esc($t->Name) . '<span class="np-chip-n">' . $n . '</span></a>';
    }

    /* 热门标签云：只有没搜索时才出，取前 120 个，按排名分 5 档字号 */
    $cloud_html = '';
    if ($q === '') {
        $hot = $zbp->GetTagList('*', array(array('>=', 'tag_Count', $min)), array('tag_Count' => 'DESC'), array(0, 120), null);
        $i = 0;
        foreach ($hot as $t) {
            if ($i < 10) {
                $w = 5;
            } elseif ($i < 30) {
                $w = 4;
            } elseif ($i < 60) {
                $w = 3;
            } elseif ($i < 90) {
                $w = 2;
            } else {
                $w = 1;
            }
            $cloud_html .= '<a class="np-cloud-a np-w' . $w . '" href="' . $esc($t->Url) . '" title="' . $esc($t->Name) . ' · ' . (int) $t->Count . ' 篇">' . $esc($t->Name) . '</a>';
            $i++;
        }
    }

    /* 分页条 */
    $pager_html = '';
    if ($page_all > 1) {
        $pager_html .= '<nav class="np-pagebar np-tags-pager" aria-label="标签分页">';
        if ($page > 1) {
            $pager_html .= '<a class="np-pg-btn" href="' . $esc(np_tags_url(array('p' => $page - 1, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))) . '">上一页</a>';
        }
        $span = 4;
        $start = max(1, $page - $span);
        $end = min($page_all, $page + $span);
        if ($start > 1) {
            $pager_html .= '<a class="np-pg-btn" href="' . $esc(np_tags_url(array('q' => $q, 's' => $sort === 'hot' ? '' : $sort))) . '">1</a>';
            if ($start > 2) {
                $pager_html .= '<span class="np-pg-dot">…</span>';
            }
        }
        for ($i = $start; $i <= $end; $i++) {
            if ($i === $page) {
                $pager_html .= '<span class="np-pg-now">' . $i . '</span>';
            } else {
                $pager_html .= '<a class="np-pg-btn" href="' . $esc(np_tags_url(array('p' => $i, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))) . '">' . $i . '</a>';
            }
        }
        if ($end < $page_all) {
            if ($end < $page_all - 1) {
                $pager_html .= '<span class="np-pg-dot">…</span>';
            }
            $pager_html .= '<a class="np-pg-btn" href="' . $esc(np_tags_url(array('p' => $page_all, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))) . '">' . $page_all . '</a>';
        }
        if ($page < $page_all) {
            $pager_html .= '<a class="np-pg-btn" href="' . $esc(np_tags_url(array('p' => $page + 1, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))) . '">下一页</a>';
        }
        $pager_html .= '</nav>';
    }

    /* 统计行 */
    $stat = '共 ' . $total . ' 个标签';
    if ($min > 1) {
        $stat .= '（仅列出被 ' . $min . ' 篇以上文章使用的）';
    }
    if ($q !== '') {
        $stat = '「' . $q . '」匹配到 ' . $total . ' 个标签';
    }

    return array(
        'title'        => $title,
        'desc'         => $desc,
        'stat'         => $stat,
        'q'            => $q,
        'sort'         => $sort,
        'page'         => $page,
        'page_all'     => $page_all,
        'total'        => $total,
        'url'          => np_tags_url(),
        'list'         => $list_html,
        'cloud'        => $cloud_html,
        'pager'        => $pager_html,
        'sub'          => $q !== '' ? 'SEARCH' : ($sort === 'name' ? 'A-Z' : 'ALL'),
        'canonical'    => np_tags_url($page > 1 ? array('p' => $page) : array()),
        'sort_hot'     => np_tags_url(array('q' => $q)),
        'sort_name'    => np_tags_url(array('q' => $q, 's' => 'name')),
    );
}

/* ---------------- 标签库清理 ---------------- */

/** 标签名里常见的乱码字符池（GBK/UTF-8 错位解码产物） */
function np_tags_noise_pool()
{
    return array('銆', '锛', '鏂', '鐨', '鍗', '閬', '冨', '鑰', '枃', '鐗', '婕', '斿', '笁', '鏄', '熷', '涓', '夋', '槦', '鍫', '鈥', '鐢', '靛', '彜', '氱', '墿', '棣', '楀', '潃', '憳', '鑺', '傜', '洰', '鍖', '椾', '鍙', '戠', '幇', '淇', '濇', '姢', '闊', '充', '箰', '勫', '闃', '囩', '鑻', '鐣', '闀', '屽', '屾', '屼', '屩', '囧', '囪', '囬', '囷', '囹', '寲', '鎬', '鏈', '鏃', '鍜', '鍚', '鑳', '鍏', '鍏', '閮', '闀', '鍦', '鍐', '鍙', '鐭', '鐮', '鎴', '鐐', '鑸', '鑹', '鏉', '鏋', '瑗', '钘', '鎶', '鎯', '獲', '銇', '锜', '缁', '绮', '缇', '缂', '缃', '缄', '缑', '缒', '缙', '缚', '缛', '缜', '缝', '缞', '缟', '勬', '垜', '粬', '絾', '捣', '娓', '垶', '歌', '鍏', '鏂', '鍙', '璇', '鎴', '鎬', '鐭', '鐨');
}

/** 名称中至少两个乱码字符，或整名由乱码字符拼成，判为疑似乱码标签 */
function np_tags_is_noise($name)
{
    $pool = np_tags_noise_pool();
    $chars = preg_split('//u', (string) $name, -1, PREG_SPLIT_NO_EMPTY);
    if (!$chars) {
        return false;
    }
    $hit = 0;
    foreach ($chars as $ch) {
        if (in_array($ch, $pool, true)) {
            $hit++;
        }
    }
    return $hit >= 2 || ($hit >= 1 && $hit === count($chars));
}

/** 统计标签库：总数、0 篇、仅 1 篇、疑似乱码 */
function np_tags_audit()
{
    global $zbp;
    $tbl = $GLOBALS['table']['Tag'];
    $rows = $zbp->db->Query('SELECT tag_ID, tag_Name, tag_Count FROM ' . $tbl);
    $r = array('total' => 0, 'zero' => 0, 'solo' => 0, 'garbled' => 0,
        'sample_zero' => array(), 'sample_solo' => array(), 'sample_garbled' => array());
    foreach ($rows as $row) {
        $name = (string) $row['tag_Name'];
        $c = (int) $row['tag_Count'];
        $r['total']++;
        if ($c === 0) {
            $r['zero']++;
            if (count($r['sample_zero']) < 12) {
                $r['sample_zero'][] = $name;
            }
        }
        if ($c === 1) {
            $r['solo']++;
            if (count($r['sample_solo']) < 12) {
                $r['sample_solo'][] = $name;
            }
        }
        if (np_tags_is_noise($name)) {
            $r['garbled']++;
            if (count($r['sample_garbled']) < 12) {
                $r['sample_garbled'][] = $name . '（' . $c . ' 篇）';
            }
        }
    }
    return $r;
}

/** 分批删除匹配的标签，返回本批删除数与剩余匹配数 */
function np_tags_clean_batch($modes, $limit = 300)
{
    global $zbp;
    $tbl = $GLOBALS['table']['Tag'];
    $modes = (array) $modes;
    $rows = $zbp->db->Query('SELECT tag_ID, tag_Name, tag_Count FROM ' . $tbl);
    $ids = array();
    $left = 0;
    foreach ($rows as $row) {
        $c = (int) $row['tag_Count'];
        $hit = false;
        if (in_array('zero', $modes, true) && $c === 0) {
            $hit = true;
        }
        if (in_array('solo', $modes, true) && $c === 1) {
            $hit = true;
        }
        if (in_array('garbled', $modes, true) && np_tags_is_noise((string) $row['tag_Name'])) {
            $hit = true;
        }
        if (!$hit) {
            continue;
        }
        if (count($ids) < $limit) {
            $ids[] = (int) $row['tag_ID'];
        } else {
            $left++;
        }
    }
    $done = 0;
    foreach ($ids as $id) {
        $tag = new Tag();
        $tag->LoadInfoByID($id);
        if ((int) $tag->ID === $id) {
            $tag->Del();
            $done++;
        }
    }
    return array('deleted' => $done, 'left' => $left);
}

/* ================= 留言本（页面 + 评论 + 专属模板） =================
 * 数据不新建表：留言就是该页面的评论，审核 / 反垃圾 / 通知全走 Z-Blog 原生能力。
 * 后台页面编辑页「模板」下拉选「留言本」即可启用，不需要伪静态、不需要内置路由。
 */

/** 头像调色板：8 组暖色渐变，按昵称哈希稳定取色 */
function np_gb_palette()
{
    return array(
        array('#ff8a4c', '#ff5b2e'),
        array('#ffb03a', '#ff7a00'),
        array('#4fb6a8', '#2f8f86'),
        array('#6a9be8', '#3f6fd8'),
        array('#a58bdd', '#7a5cc7'),
        array('#e88aa8', '#cf5c82'),
        array('#79b86a', '#4f9346'),
        array('#e0a45c', '#c07a2c'),
    );
}

/** 昵称首字牌头像 HTML */
function np_gb_avatar_html($name, $seed = 0, $size = '')
{
    $name = trim((string) $name);
    $initial = $name === '' ? '客' : mb_substr($name, 0, 1, 'UTF-8');
    $initial = strtoupper($initial);
    $pal = np_gb_palette();
    $i = (int) (abs(crc32($name . '|' . $seed)) % count($pal));
    $c = $pal[$i];
    $cls = 'np-gb-avatar' . ($size === 'sm' ? ' np-gb-avatar-sm' : '');
    return '<span class="' . $cls . '" style="background:linear-gradient(135deg,' . $c[0] . ',' . $c[1] . ')" aria-hidden="true">'
        . htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') . '</span>';
}

/** 相对时间：刚刚 / N 分钟前 / N 小时前 / N 天前 / 年月日 */
function np_gb_ago($ts)
{
    $ts = (int) $ts;
    if ($ts <= 0) {
        return '';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return '刚刚';
    }
    if ($diff < 3600) {
        return (int) floor($diff / 60) . ' 分钟前';
    }
    if ($diff < 86400) {
        return (int) floor($diff / 3600) . ' 小时前';
    }
    if ($diff < 86400 * 30) {
        return (int) floor($diff / 86400) . ' 天前';
    }
    return date('Y-m-d', $ts);
}

/** 留言本：禁止站外链接（提交时拦截）。开启 gb_no_external 后，外链直接拒绝；站内链接放行 */
function np_gb_comment_guard(&$cmt)
{
    global $zbp;
    if (!np_on('gb_no_external')) {
        return;
    }
    $text = (string) $cmt->Content;
    if ($text === '') {
        return;
    }
    $host = strtolower((string) parse_url(np_site_host(), PHP_URL_HOST));
    $bad = false;

    // 带协议或以 www. 开头的链接
    if (preg_match_all('~(?:https?://|www\.)([^\s<>"\']+)~i', $text, $m)) {
        foreach ($m[1] as $rest) {
            $h = strtolower(preg_replace('~^//~', '', (string) $rest));
            $parts = preg_split('~[/?#:]~', $h);
            $h = (string) $parts[0];
            if ($h !== '' && $h !== $host && !preg_match('~\.' . preg_quote($host, '~') . '$~i', $h)) {
                $bad = true;
                break;
            }
        }
    }

    // 裸域名（example.com、xxx.cn/path）
    if (!$bad && preg_match_all('~(?<![\w@.\-])((?:[a-z0-9][a-z0-9\-]{0,30}\.)+(?:com|cn|net|org|top|io|me|xyz|info|biz|tv|cc|co|uk|jp|kr|hk|tw|sg|de|fr|ru|us|ca|au|app|dev|shop|site|online|club|vip|pro|link|tech|store|blog|fun|work|art|wiki|edu|gov|name|mobi|travel|asia|la|in))(?::\d+)?(?:[/?#][^\s]*)?~iu', $text, $m2)) {
        foreach ($m2[1] as $d) {
            if (strtolower((string) $d) !== $host) {
                $bad = true;
                break;
            }
        }
    }

    if ($bad) {
        // 直接给出主题自己的提示，避免被 Totoro 等插件的 error[14] 文案覆盖
        $zbp->lang['error'][14] = '本站禁止发布外部链接，造成的不便敬请谅解！';
        $zbp->ShowError(14, __FILE__, __LINE__);
    }
}

/** 留言内容里把「本站链接」渲染成可点击链接（其余保持纯文本） */
function np_gb_linkify($text)
{
    $text = (string) $text;
    if (stripos($text, 'http') === false && strpos($text, '.html') === false) {
        return $text;
    }
    $host = strtolower((string) parse_url(np_site_host(), PHP_URL_HOST));
    $base = rtrim((string) parse_url(np_site_host(), PHP_URL_PATH), '/');

    // 1) 带本站域名的绝对链接
    if ($host !== '') {
        $text = preg_replace_callback(
            '~https?://' . preg_quote($host, '~') . '([^\s<>"\']*)~i',
            function ($m) {
                $path = $m[1] === '' ? '/' : $m[1];
                $url = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
                return '<a class="np-gb-link" href="' . $url . '">' . htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8') . '</a>';
            },
            $text
        );
    }

    // 2) 站内相对链接（/123.html、/post/123.html、/category-8.html、/tags.html）
    $text = preg_replace_callback(
        '~(?<![\w/">])(/(?:post/)?[0-9]{1,12}\.html|/(?:category|tags|tagcloud)[-a-z0-9_/]*\.html)~i',
        function ($m) use ($base) {
            $url = htmlspecialchars($base . $m[1], ENT_QUOTES, 'UTF-8');
            return '<a class="np-gb-link" href="' . $url . '">' . htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') . '</a>';
        },
        $text
    );
    return $text;
}

function np_gb_wall($article)
{
    global $zbp;
    $per = (int) newspro_get('gb_per');
    $per = $per < 1 ? 12 : ($per > 50 ? 50 : $per);
    $page = isset($_GET['np_gbpage']) ? (int) $_GET['np_gbpage'] : 1;
    if ($page < 1) {
        $page = 1;
    }
    $where = array(array('=', 'comm_LogID', (int) $article->ID), array('=', 'comm_IsChecking', '0'));
    $all = $zbp->GetCommentList('*', $where, array('comm_PostTime' => 'DESC', 'comm_ID' => 'DESC'), null, null);
    if (!is_array($all)) {
        $all = array();
    }

    // 只按顶级留言分页；回复全部挂在父留言下面（只做一层，回复不再允许继续回复）
    $tops = array();
    $kids = array();
    foreach ($all as $c) {
        $root = (int) $c->RootID;
        if ($root === 0) {
            $tops[] = $c;
        } else {
            if (!isset($kids[$root])) {
                $kids[$root] = array();
            }
            $kids[$root][] = $c;
        }
    }
    usort($tops, function ($a, $b) {
        if ((int) $a->PostTime === (int) $b->PostTime) {
            return (int) $b->ID - (int) $a->ID;
        }
        return (int) $b->PostTime - (int) $a->PostTime;
    });
    foreach ($kids as $pid => $rows) {
        usort($kids[$pid], function ($a, $b) {
            if ((int) $a->PostTime === (int) $b->PostTime) {
                return (int) $a->ID - (int) $b->ID;
            }
            return (int) $a->PostTime - (int) $b->PostTime;
        });
    }

    $top_total = count($tops);
    $pages = max(1, (int) ceil($top_total / $per));
    if ($page > $pages) {
        $page = $pages;
    }
    $list = array_slice($tops, ($page - 1) * $per, $per);
    $total = count($all);

    $nick_mode = (string) newspro_get('gb_nick_mode');
    $nick_def = trim((string) newspro_get('gb_nick_default'));
    if ($nick_def === '') {
        $nick_def = '路过的朋友';
    }
    $avatar = (string) newspro_get('gb_avatar');
    $like_on = np_on('gb_like');
    $max = (int) newspro_get('gb_max');
    $max = $max < 20 ? 500 : $max;

    $avatar_html = function ($c, $name, $size) use ($avatar) {
        if ($avatar === 'builtin') {
            return '<span class="np-gb-avatar np-gb-avatar-img' . ($size === 'sm' ? ' np-gb-avatar-sm' : '') . '" aria-hidden="true">✎</span>';
        }
        return np_gb_avatar_html($name, 0, $size === 'sm' ? 'sm' : '');
    };
    $name_of = function ($c) use ($nick_def) {
        // StaticName = 别名优先、无别名回退用户名；访客仍是其自填昵称
        $n = trim((string) $c->Author->StaticName);
        if ($n === '') {
            $n = trim((string) $c->Author->Name);
        }
        return $n === '' ? $nick_def : $n;
    };

    $html = '';
    if (!$list) {
        $html = '<div class="np-gb-empty">'
            . '<div class="np-gb-empty-ico">☕</div>'
            . '<p class="np-gb-empty-t">还没有人留言，来占个沙发</p>'
            . '<p class="np-gb-empty-s">说说你的想法、建议，或者只是打个招呼。</p>'
            . '<a class="np-btn-primary" href="#gbform">我要留言</a>'
            . '</div>';
    } else {
        $html .= '<div class="np-gb-grid">';
        $i = 0;
        foreach ($list as $c) {
            $name = $name_of($c);
            $name_html = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $no = $top_total - (($page - 1) * $per) - $i;
            $html .= '<article class="np-gb-card" id="gb' . (int) $c->ID . '">'
                . '<header class="np-gb-head">'
                . $avatar_html($c, $name, 'lg')
                . '<div class="np-gb-who"><b>' . $name_html . '</b><span>' . np_gb_ago($c->PostTime) . '</span></div>'
                . '<span class="np-gb-no">#' . $no . '</span>'
                . '</header>'
                . '<div class="np-gb-body">' . np_gb_linkify($c->Content) . '</div>';

            if (!empty($kids[(int) $c->ID])) {
                $html .= '<div class="np-gb-replies">';
                foreach ($kids[(int) $c->ID] as $r) {
                    $rn = $name_of($r);
                    $rnh = htmlspecialchars($rn, ENT_QUOTES, 'UTF-8');
                    $html .= '<div class="np-gb-reply" id="gb' . (int) $r->ID . '">'
                        . '<header class="np-gb-reply-head">'
                        . $avatar_html($r, $rn, 'sm')
                        . '<b>' . $rnh . '</b>'
                        . '<span class="np-gb-reply-tag">回复</span>'
                        . '<span class="np-gb-reply-time">' . np_gb_ago($r->PostTime) . '</span>'
                        . '</header>'
                        . '<div class="np-gb-reply-body">' . np_gb_linkify($r->Content) . '</div>'
                        . '</div>';
                }
                $html .= '</div>';
            }

            $html .= '<footer class="np-gb-foot">'
                . '<button type="button" class="np-gb-act np-gb-reply-btn" data-id="' . (int) $c->ID . '"'
                . ' data-name="' . $name_html . '" aria-label="回复这条留言">'
                . '<span class="np-gb-act-ico">↩</span>回复'
                . '</button>';
            if ($like_on) {
                $html .= '<button type="button" class="np-gb-like" data-id="' . (int) $c->ID . '" aria-label="点赞">'
                    . '<span class="np-gb-like-ico">♥</span><span class="np-gb-like-num">0</span>'
                    . '</button>';
            }
            $html .= '</footer></article>';
            $i++;
        }
        $html .= '</div>';

        if ($pages > 1) {
            $base = $article->Url;
            $qs = strpos($base, '?') === false ? '?' : '&';
            $url = function ($p) use ($base, $qs) {
                return $p <= 1 ? $base : $base . $qs . 'np_gbpage=' . $p;
            };
            $html .= '<nav class="np-pagebar np-gb-pager" aria-label="留言分页">';
            if ($page > 1) {
                $html .= '<a class="np-pg-btn" href="' . htmlspecialchars($url($page - 1), ENT_QUOTES, 'UTF-8') . '">上一页</a>';
            }
            $start = max(1, $page - 3);
            $end = min($pages, $start + 6);
            for ($p = $start; $p <= $end; $p++) {
                if ($p === $page) {
                    $html .= '<span class="np-pg-now">' . $p . '</span>';
                } else {
                    $html .= '<a class="np-pg-num" href="' . htmlspecialchars($url($p), ENT_QUOTES, 'UTF-8') . '">' . $p . '</a>';
                }
            }
            if ($page < $pages) {
                $html .= '<a class="np-pg-btn" href="' . htmlspecialchars($url($page + 1), ENT_QUOTES, 'UTF-8') . '">下一页</a>';
            }
            $html .= '</nav>';
        }
    }

    return array(
        'html' => $html,
        'total' => $total,
        'top_total' => $top_total,
        'page' => $page,
        'pages' => $pages,
        'max' => $max,
        'nick_mode' => $nick_mode,
        'nick_default' => $nick_def,
        'mail_mode' => (string) newspro_get('gb_mail_mode'),
        'like_on' => $like_on,
        'avatar' => $avatar,
        'verify_off' => (newspro_get('gb_verify') === 'off'),
    );
}

/** 留言须知：后台留空则给一份通用文案 */
function np_gb_notice_html()
{
    $txt = trim((string) newspro_get('gb_notice'));
    if ($txt === '') {
        $txt = "1. 请文明留言，广告、政治敏感与人身攻击会被删除。\n2. 留言审核通过后才会显示，通常几小时内处理。\n3. 邮箱不会公开，只用于必要时回信。";
        if (np_on('gb_no_external')) {
            $txt .= "\n4. 只允许站内链接（本站地址或 /123.html 这类路径），外链会被拦截。";
        }
    }
    $lines = preg_split('/\r\n|\r|\n/', $txt);
    $out = '';
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $out .= '<p>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    return $out;
}

/** 命中标签云路径时直接渲染，不再走 Z-Blog 默认路由 */
function np_tags_route()
{
    if (PHP_SAPI === 'cli' || empty($_SERVER['REQUEST_URI'])) {
        return;
    }
    if (!in_array(np_tags_clean_path(), np_tags_paths(), true)) {
        return;
    }
    global $zbp;
    if (!np_on('tags_on')) {
        return;
    }

    $d = np_tags_payload();
    $zbp->title = $d['title'];

    $template = &$zbp->GetTemplate();
    $template->SetTags('type', 'tags');
    $template->SetTags('title', $d['title']);
    $template->SetTags('page', $d['page']);
    $template->SetTags('np_tags_title', htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_desc', htmlspecialchars($d['desc'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_stat', htmlspecialchars($d['stat'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_q', htmlspecialchars($d['q'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_url', $d['url']);
    $template->SetTags('np_tags_canonical', $d['canonical']);
    $template->SetTags('np_tags_list', $d['list']);
    $template->SetTags('np_tags_cloud', $d['cloud']);
    $template->SetTags('np_tags_pager', $d['pager']);
    $template->SetTags('np_tags_sub', $d['sub']);
    $template->SetTags('np_tags_page', $d['page']);
    $template->SetTags('np_tags_page_all', $d['page_all']);
    $template->SetTags('np_tags_sort_hot', $d['sort_hot']);
    $template->SetTags('np_tags_sort_name', $d['sort_name']);
    $template->SetTags('np_tags_sort', $d['sort']);

    if (!$template->hasTemplate('tags')) {
        return;
    }
    $template->SetTemplate('tags');
    $template->Display();
    exit;
}

function InstallPlugin_Lightning()
{
    return;
}

function ActivePlugin_Lightning()
{
    np_css_guard();
    Add_Filter_Plugin('Filter_Plugin_ViewList_Core', 'newspro_viewlist_core');
    Add_Filter_Plugin('Filter_Plugin_Template_Display', 'newspro_template_display');
    Add_Filter_Plugin('Filter_Plugin_Admin_ThemeMng_SubMenu', 'np_theme_submenu');
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'np_admin_topmenu');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'np_tags_route');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'np_template_guard');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'np_stat_guard');
    Add_Filter_Plugin('Filter_Plugin_ViewPost_Template', 'np_page_template_guard');
    Add_Filter_Plugin('Filter_Plugin_PostComment_Core', 'np_gb_comment_guard');
    Add_Filter_Plugin('Filter_Plugin_Cmd_Begin', 'np_gb_verify_bypass');
    Add_Filter_Plugin('Filter_Plugin_Post_Prev', 'np_post_prev');
    Add_Filter_Plugin('Filter_Plugin_Post_Next', 'np_post_next');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'np_config_heal');
    Add_Filter_Plugin('Filter_Plugin_Admin_Begin', 'np_config_heal');
    /* 评论验证接管：只在提交评论的请求里注册，登录验证码不受影响 */
    $np_cmt_act = isset($_GET['act']) ? (string) $_GET['act'] : '';
    if ($np_cmt_act === '' && isset($zbp->action)) {
        $np_cmt_act = (string) $zbp->action;
    }
    if ($np_cmt_act === 'cmt' && (string) newspro_get('cmt_verify') !== 'core') {
        Add_Filter_Plugin('Filter_Plugin_Zbp_CheckValidCode', 'newspro_check_captcha');
    }
}

/**
 * 配置自愈：新版新增的配置项若库里还没有，按默认值补写一次。
 * 避免「后台显示开启、一保存却变关闭」——开关的默认值和实际存值必须一致。
 */
function np_config_heal()
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    $def = newspro_defaults();
    $need = false;
    foreach ($def as $k => $v) {
        if (!isset($cfg->$k)) {
            $cfg->$k = $v;
            $need = true;
        }
    }
    if ($need) {
        $zbp->SaveConfig('Lightning');
    }
}

/**
 * 留言本验证码开关（1.5.5）
 * 后台把「留言本验证码」设为“不需要”时，仅对持有本页签名的留言本提交
 * 临时关闭本次请求的验证码校验；不改动系统设置，不影响登录和文章评论的验证码。
 * 签名与日志 ID 绑定，无法被挪用到文章评论上。
 */
function np_gb_verify_token($logid)
{
    global $zbp;
    return md5('np_gb_verify|' . $zbp->guid . '|' . (int) $logid);
}

function np_gb_verify_bypass()
{
    global $zbp;
    if (newspro_get('gb_verify') !== 'off') {
        return;
    }
    $act = isset($zbp->action) ? (string) $zbp->action : '';
    if ($act === '') {
        $act = (string) GetVars('act', 'GET');
    }
    if ($act !== 'cmt') {
        return;
    }
    $token = isset($_POST['npGbNoVerify']) ? (string) $_POST['npGbNoVerify'] : '';
    if ($token === '') {
        return;
    }
    $logid = 0;
    if (isset($_POST['postid'])) {
        $logid = (int) $_POST['postid'];
    } elseif (isset($_POST['LogID'])) {
        $logid = (int) $_POST['LogID'];
    }
    if ($logid <= 0 || !hash_equals(np_gb_verify_token($logid), $token)) {
        return;
    }
    $zbp->option['ZC_COMMENT_VERIFY_ENABLE'] = false;
}

/* ==================== 评论验证（2.0.7） ====================
 * 核心在 CheckValidCode() 里预留了 Filter_Plugin_Zbp_CheckValidCode，
 * 主题注册后即可接管校验，不必改动 zb_system。
 * 只在 act=cmt 的请求里注册，登录页的图片验证码完全不受影响。
 */

/** 生成一次性口令：时间戳 + 与站点、IP 绑定的签名 */
function newspro_cmt_token()
{
    global $zbp;
    $ts = time();
    $sig = substr(hash_hmac('sha256', $ts . '|' . GetGuestIP() . '|cmt', (string) $zbp->guid . '|np'), 0, 24);
    return $ts . '-' . $sig;
}

/** 校验口令：30 分钟内有效、至少 1 秒后提交、签名对得上 */
function newspro_cmt_token_ok($code)
{
    global $zbp;
    if (!preg_match('~^(\d{10})-([0-9a-f]{24})$~', (string) $code, $m)) {
        return false;
    }
    $ts = (int) $m[1];
    $now = time();
    if ($ts > $now + 120 || $now - $ts > 1800) {
        return false;
    }
    if ($now - $ts < 1) {
        return false;
    }
    $sig = substr(hash_hmac('sha256', $ts . '|' . GetGuestIP() . '|cmt', (string) $zbp->guid . '|np'), 0, 24);
    return hash_equals($sig, $m[2]);
}

/** 同 IP 限频：60 秒内最多 3 条，超出退回验证失败 */
function newspro_cmt_rate_ok()
{
    $ip = (string) GetGuestIP();
    $file = rtrim(ZBP_PATH, '/\\') . '/zb_users/cache/np_cmt_rate.php';
    $fp = @fopen($file, 'c+');
    if (!$fp) {
        return true;
    }
    @flock($fp, LOCK_EX);
    $raw = stream_get_contents($fp);
    $data = json_decode((string) $raw, true);
    if (!is_array($data)) {
        $data = array();
    }
    $now = time();
    $list = isset($data[$ip]) && is_array($data[$ip]) ? $data[$ip] : array();
    $keep = array();
    foreach ($list as $t) {
        if ($now - (int) $t < 60) {
            $keep[] = (int) $t;
        }
    }
    $ok = count($keep) < 3;
    $keep[] = $now;
    $data[$ip] = $keep;
    foreach ($data as $k => $v) {
        if ($k !== $ip) {
            $last = is_array($v) && $v ? max($v) : 0;
            if ($last < $now - 3600) {
                unset($data[$k]);
            }
        }
    }
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data));
    fflush($fp);
    @flock($fp, LOCK_UN);
    fclose($fp);
    return $ok;
}

/** 接管评论校验 */
function newspro_check_captcha($code, $id = '', $timecompare = 'hour')
{
    global $zbp;
    if ((string) $id !== 'cmt') {
        return false;
    }
    $mode = (string) newspro_get('cmt_verify');
    if ($mode === 'off') {
        return true;
    }
    if ($mode !== 'click') {
        return false;
    }
    if (isset($zbp->user) && (int) $zbp->user->ID > 0) {
        return true;
    }
    // 蜜罐：正常访客看不见这个字段，填了就是机器人
    if (!empty($_POST['np_mail'])) {
        return false;
    }
    if (!newspro_cmt_token_ok($code)) {
        return false;
    }
    return newspro_cmt_rate_ok();
}

/** 留言本地址：优先取后台填写，其次自动找模板为 guestbook 的页面 */
function np_guestbook_url()
{
    global $zbp;
    $u = trim((string) newspro_get('dock_chat_url'));
    if ($u !== '') {
        return $u;
    }
    if (method_exists($zbp, 'GetPageList')) {
        foreach ($zbp->GetPageList() as $pg) {
            if ((string) $pg->Template === 'guestbook') {
                return $pg->Url;
            }
        }
    }
    return '';
}

/**
 * 样式名兜底（1.4.38）
 * Z-Blog 的样式名取自 ZC_BLOG_CSS，新装站点默认是 default，
 * 而本主题的样式文件叫 style.css。这里自动纠正配置，避免首页无样式。
 */
function np_css_guard()
{
    global $zbp;
    $dir = $zbp->usersdir . 'theme/Lightning/style/';
    $cur = isset($zbp->option['ZC_BLOG_CSS']) ? (string)$zbp->option['ZC_BLOG_CSS'] : '';
    if ($cur !== '' && is_file($dir . $cur . '.css')) {
        return true;
    }
    if (is_file($dir . 'style.css')) {
        $pick = 'style';
    } elseif (is_file($dir . 'default.css')) {
        $pick = 'default';
    } else {
        return false;
    }
    if ($pick === $cur) {
        return true;
    }
    $zbp->option['ZC_BLOG_CSS'] = $pick;
    $zbp->Config('system')->ZC_BLOG_CSS = $pick;
    $zbp->SaveConfig('system');

    return true;
}

/**
 * 页面模板兜底（1.5.0）
 * 站长建页面时「模板」留空是常态，Z-Blog 会退回通用文章页布局：
 * 留言本没有留言墙、三页没有标题区还挂着评论框。
 * 这里在模板落地前按别名/标题自动套用主题内置模板，站长什么都不用选。
 */
function np_page_template_guard($template)
{
    $article = $template->GetTags('article');
    if (!is_object($article) || (int) $article->Type !== 1) {
        return;
    }
    /* Z-Blog 把「模板留空」存成 single（通用文章页），这里一并视为未指定 */
    $cur_tpl = strtolower(trim((string) $article->Template));
    if (!in_array($cur_tpl, array('', 'single', 'page'), true)) {
        return;
    }
    $alias = strtolower(trim((string) $article->Alias));
    $title = trim((string) $article->Title);

    $gb_alias = array('guestbook', 'guest', 'liuyan', 'message');
    if (in_array($alias, $gb_alias, true) || $title === '留言本' || $title === '留言板' || mb_strpos($title, '留言') !== false) {
        $template->SetTemplate('guestbook');
        return;
    }

    $info_alias = array('about', 'contact', 'disclaimer', 'aboutus', 'privacy');
    if (in_array($alias, $info_alias, true) || in_array($title, array('关于我们', '联系我们', '免责声明', '关于本站', '隐私政策'), true)) {
        $template->SetTemplate('pageinfo');
    }
}

/**
 * 数据库统计兜底（1.5.0）
 * 采集插件、SQL 导入、站点迁移都会绕开 Z-Blog 的计数逻辑，
 * 结果就是「文章在库里，但后台文章数、首页分页、栏目/标签计数全是 0 或 1」。
 * 首页访问时对比一次真实条数，发现不一致就整站重算一次（含分类、标签、文章评论数）。
 */
function np_stat_guard()
{
    global $zbp;

    $real_art = np_db_count('Post', array(array('=', 'log_Type', 0), array('=', 'log_IsTop', 0), array('=', 'log_Status', 0)));
    $real_cmt = np_db_count('Comment', array(array('=', 'comm_IsChecking', 0)));

    if ((int) $zbp->cache->normal_article_nums === $real_art && (int) $zbp->cache->all_comment_nums === $real_cmt) {
        return;
    }

    $zbp->cache->normal_article_nums = $real_art;
    $zbp->cache->all_article_nums = np_db_count('Post', array(array('=', 'log_Type', 0)));
    $zbp->cache->all_page_nums = np_db_count('Post', array(array('=', 'log_Type', 1)));
    $zbp->cache->all_comment_nums = $real_cmt;
    $zbp->cache->check_comment_nums = np_db_count('Comment', array(array('=', 'comm_IsChecking', 1)));
    $zbp->cache->all_member_nums = np_db_count('Member', null);
    $zbp->SaveCache();

    np_stat_repair_relations();
}

/** 重算分类 / 标签 / 每篇文章的评论数（只在统计兜底被触发时跑） */
function np_stat_repair_relations()
{
    global $zbp;
    $t = $zbp->table;

    // 每篇文章的评论数
    $rows = $zbp->db->Query('SELECT comm_LogID AS lid, COUNT(*) AS n FROM ' . $t['Comment']
        . ' WHERE comm_IsChecking = 0 GROUP BY comm_LogID');
    $map = array();
    if (is_array($rows)) {
        foreach ($rows as $r) {
            $map[(int) $r['lid']] = (int) $r['n'];
        }
    }
    $zbp->db->Query('UPDATE ' . $t['Post'] . ' SET log_CommNums = 0');
    foreach ($map as $lid => $n) {
        $zbp->db->Query('UPDATE ' . $t['Post'] . ' SET log_CommNums = ' . $n . ' WHERE log_ID = ' . $lid);
    }

    // 分类文章数
    $rows = $zbp->db->Query('SELECT log_CateID AS cid, COUNT(*) AS n FROM ' . $t['Post']
        . ' WHERE log_Type = 0 AND log_Status = 0 GROUP BY log_CateID');
    $cate = array();
    if (is_array($rows)) {
        foreach ($rows as $r) {
            $cate[(int) $r['cid']] = (int) $r['n'];
        }
    }
    $zbp->db->Query('UPDATE ' . $t['Category'] . ' SET cate_Count = 0');
    foreach ($cate as $cid => $n) {
        $zbp->db->Query('UPDATE ' . $t['Category'] . ' SET cate_Count = ' . $n . ' WHERE cate_ID = ' . $cid);
    }

    // 标签文章数（log_Tag 形如 {1}{5}，按完整花括号匹配，避免 {1} 误吞 {11}）
    $rows = $zbp->db->Query('SELECT log_Tag FROM ' . $t['Post'] . ' WHERE log_Type = 0 AND log_Status = 0');
    $tag = array();
    if (is_array($rows)) {
        foreach ($rows as $r) {
            if (preg_match_all('/\{(\d+)\}/', (string) $r['log_Tag'], $m)) {
                foreach ($m[1] as $tid) {
                    $tid = (int) $tid;
                    $tag[$tid] = isset($tag[$tid]) ? $tag[$tid] + 1 : 1;
                }
            }
        }
    }
    $zbp->db->Query('UPDATE ' . $t['Tag'] . ' SET tag_Count = 0');
    foreach ($tag as $tid => $n) {
        $zbp->db->Query('UPDATE ' . $t['Tag'] . ' SET tag_Count = ' . $n . ' WHERE tag_ID = ' . $tid);
    }
}

/** 单表计数 */
function np_db_count($table, $where)
{
    global $zbp;
    $sql = $zbp->db->sql->Count($zbp->table[$table], array(array('COUNT', '*', 'num')), $where);
    $r = $zbp->db->Query($sql);
    return (int) GetValueInArrayByCurrent($r, 'num');
}

/** 后台顶栏加「闪电主题设置」按钮（1.5.8 由左侧菜单移到顶栏） */
function np_admin_topmenu(&$topmenus)
{
    global $zbp;
    $theme = isset($zbp->option['ZC_BLOG_THEME']) ? $zbp->option['ZC_BLOG_THEME'] : $zbp->theme;
    $url = $zbp->host . 'zb_users/theme/' . $theme . '/main.php';
    $topmenus[] = MakeTopMenu('ThemeMng', '闪电主题设置', $url, '_self', 'topmenuLightning', 'icon-gear-fill');
}

/** 后台主题管理页加一个「主题设置」子入口 */
function np_theme_submenu()
{
    global $zbp;
    $theme = isset($zbp->option['ZC_BLOG_THEME']) ? $zbp->option['ZC_BLOG_THEME'] : $zbp->theme;
    $url = $zbp->host . 'zb_users/theme/' . $theme . '/main.php';
    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">闪电主题设置</a>';
}

/**
 * 上下篇：同一秒发布的文章按 ID 续接，避免 log_PostTime 严格比较断链。
 * 方向由设置 art_nav_dir 决定：
 *   time（默认，主流）= 上一篇更早、下一篇更新；
 *   list            = 上一篇更新、下一篇更早（与首页从左到右的阅读顺序一致）。
 */
function np_post_adjacent($post, $dir)
{
    global $zbp;
    static $cache = array();
    $mode = newspro_get('art_nav_dir') === 'list' ? 'list' : 'time';
    $key = $post->ID . '_' . $dir . '_' . $mode;
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }
    $table = isset($zbp->table['Post']) ? $zbp->table['Post'] : 'zbp_post';
    $pt = (int)$post->PostTime;
    $id = (int)$post->ID;
    $newer = ($dir === 'prev') ? ($mode === 'list') : ($mode !== 'list');
    if ($newer) {
        $cond = "(log_PostTime > $pt OR (log_PostTime = $pt AND log_ID > $id))";
        $ord = "log_PostTime ASC, log_ID ASC";
    } else {
        $cond = "(log_PostTime < $pt OR (log_PostTime = $pt AND log_ID < $id))";
        $ord = "log_PostTime DESC, log_ID DESC";
    }
    $res = null;
    $rows = $zbp->db->Query("SELECT log_ID FROM $table WHERE log_Type=0 AND log_Status=0 AND $cond ORDER BY $ord LIMIT 1");
    if (is_array($rows) && count($rows) > 0) {
        $row = $rows[0];
        $nid = is_array($row) ? $row['log_ID'] : $row->log_ID;
        $res = $zbp->GetPostByID($nid);
    }
    $cache[$key] = $res;
    return $res;
}

/** 兜底：编译模板丢失时自动重建，避免「主题模板的编译文件不存在」白屏 */
function np_template_guard()
{
    global $zbp;
    $theme = isset($zbp->theme) && $zbp->theme !== '' ? $zbp->theme : '';
    if ($theme === '') {
        return;
    }
    $f = $zbp->usersdir . 'cache/compiled/' . $theme . '/index.php';
    if (!is_file($f)) {
        if (method_exists($zbp, 'BuildTemplate')) {
            @$zbp->BuildTemplate();
        }
    }
}

/** 缓存目录统计：文件数与总字节 */
function np_cache_stat($dir)
{
    $n = 0;
    $size = 0;
    if (is_dir($dir)) {
        $list = @scandir($dir);
        if (is_array($list)) {
            foreach ($list as $f) {
                if ($f === '.' || $f === '..') {
                    continue;
                }
                $p = $dir . '/' . $f;
                if (is_file($p)) {
                    $n++;
                    $size += (int)@filesize($p);
                } elseif (is_dir($p)) {
                    $sub = @scandir($p);
                    if (is_array($sub)) {
                        foreach ($sub as $g) {
                            if ($g === '.' || $g === '..') {
                                continue;
                            }
                            $q = $p . '/' . $g;
                            if (is_file($q)) {
                                $n++;
                                $size += (int)@filesize($q);
                            }
                        }
                    }
                }
            }
        }
    }
    return array('n' => $n, 'size' => $size);
}

/** 清空缓存目录内的文件（保留目录本身），返回删除文件数 */
function np_cache_clear($dir)
{
    $n = 0;
    if (!is_dir($dir)) {
        return 0;
    }
    $list = @scandir($dir);
    if (!is_array($list)) {
        return 0;
    }
    foreach ($list as $f) {
        if ($f === '.' || $f === '..') {
            continue;
        }
        $p = $dir . '/' . $f;
        if (is_file($p)) {
            if (@unlink($p)) {
                $n++;
            }
        } elseif (is_dir($p)) {
            $sub = @scandir($p);
            if (is_array($sub)) {
                foreach ($sub as $g) {
                    if ($g === '.' || $g === '..') {
                        continue;
                    }
                    $q = $p . '/' . $g;
                    if (is_file($q) && @unlink($q)) {
                        $n++;
                    }
                }
            }
        }
    }
    return $n;
}

/** 主题缓存目录绝对路径：cover / thumb / compiled */
function np_cache_dir($type)
{
    global $zbp;
    if ($type === 'cover') {
        return $zbp->usersdir . 'cache/newspro_cover/';
    }
    if ($type === 'thumb') {
        return $zbp->usersdir . 'cache/newspro_thumb/';
    }
    return $zbp->usersdir . 'cache/compiled/';
}

/** 清图片缓存（封面 + 缩略图），换图、改版式后用 */
function np_cache_clear_images()
{
    return np_cache_clear(np_cache_dir('cover')) + np_cache_clear(np_cache_dir('thumb'));
}

function np_post_prev($post)
{
    return np_post_adjacent($post, 'prev');
}

function np_post_next($post)
{
    return np_post_adjacent($post, 'next');
}

function UninstallPlugin_Lightning()
{
    return;
}


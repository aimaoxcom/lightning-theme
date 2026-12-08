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
function lightning_defaults()
{
    return array(
        'logo_text'         => '闪电',
        'logo_img'          => '',
        'favicon'           => '',
        'foot_brand'        => '1',    // 页脚左侧显示与顶栏一致的 LOGO 与品牌文字
        'foot_logo_img'     => '',     // 页脚专用 LOGO，留空回退顶栏 LOGO
        'foot_logo_text'    => '',     // 已废弃：仅用于把旧配置并入 LOGO 列表第一行名称
        'foot_link'         => '',     // 页脚 LOGO 点击跳转地址，留空回首页
        'foot_logos'        => '',     // 页脚更多 LOGO，每行「图片|名称|链接」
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
        'intro_auto'        => '1',    // 发布时自动补摘要
        'intro_auto_len'    => '120',  // 自动摘要截取字数
        'lead_index'        => '1',    // 首页「最新更新」首篇放大
        'lead_sections'     => '1',    // 首页栏目区块首篇放大
        'lead_list'         => '1',    // 栏目页首条放大
        'lead_custom'       => '',     // 大卡自定义：区块|文章ID|封面|标题|链接
        'sep_style'         => 'dash', // 版块分隔线：none/line/dash
        'sep_gap'           => '48',   // 版块段间距（px）
        'today_on'          => '1',    // 今日速览条
        'today_num'         => '5',    // 今日速览条数
        'today_title'       => '今日速览',
        'today_title_alt'   => '近期速览',
        'today_urls'        => '',     // 今日速览手选文章（每行一个网址）；留空自动取最新
        'picks_row'         => '1',    // 精选区用横排卡（图左文右）
        'intro_on_index'    => '1',    // 站点介绍条：首页（默认开）
        'intro_on_cat'      => '1',    // 站点介绍条：栏目页（导航下方，默认开）
        'intro_on_single'   => '0',    // 站点介绍条：内容页（导航下方，默认关）
        'intro_title'       => '',     // 留空显示内置默认文案，见 lightning_intro_defaults()
        'intro_text'        => '',     // 留空显示内置默认文案
        'intro_btn1_t'      => '',     // 留空显示默认「主题介绍」
        'intro_btn1_u'      => '',     // 留空指向首页
        'intro_btn2_t'      => '',     // 留空显示默认「使用说明」
        'intro_btn2_u'      => '',     // 留空指向首页
        'view_toggle'       => '1',    // 列表页「卡片/列表」切换
        'art_aside'         => '1',    // 文章页右侧榜单栏（热门阅读 + 最新发布）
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
        'art_code_copy'     => '1',             // 正文代码块「复制」按钮
        'art_readmore'      => '1',             // 长文折叠
        'art_readmore_h'    => '2',             // 折叠阈值（屏），正文高度超过 N 屏才折叠
        'art_share'         => '1',             // 文末分享
        'art_statement'     => "本站部分资源内容为站内原创著作，也有部分基于互联网公开分享整理，版权归原作者所有。\n如侵犯到您的权益，请联系本站，我们会尽快处理，谢谢。转摘请注明出处",
        'art_like'          => '1',             // 文末点赞（不显示数字，只记访客本地）
        'art_reward'        => '0',             // 文末打赏，默认关
        'art_reward_wx'     => '',              // 微信收款码
        'art_reward_ali'    => '',              // 支付宝收款码
        'art_reward_qq'     => '',              // QQ 钱包收款码
        'art_reward_tip'    => '感谢您的支持',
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
function lightning_on($key)
{
    return lightning_get($key) === '1';
}

function lightning_get($key)
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    if (isset($cfg->$key) && $cfg->$key !== '') {
        return $cfg->$key;
    }
    $def = lightning_defaults();
    return isset($def[$key]) ? $def[$key] : '';
}

/** 从正文 HTML 里截一段纯文本，用作摘要：去脚本与样式、去标签、压空白、按字截断 */
function lightning_text_excerpt($html, $len = 120)
{
    $len = (int) $len;
    if ($len <= 0) {
        $len = 120;
    }
    $t = preg_replace('/<(script|style)\b[^>]*>(?:[^<]|<(?!/\1))*<\/\1>/is', ' ', (string) $html);
    $t = strip_tags((string) $t);
    $t = html_entity_decode((string) $t, ENT_QUOTES, 'UTF-8');
    $t = preg_replace('/[\s\x{00A0}]+/u', ' ', (string) $t);
    $t = trim((string) $t);
    if ($t === '') {
        return '';
    }
    $cut = false;
    if (function_exists('mb_strlen') ? mb_strlen($t, 'UTF-8') > $len : strlen($t) > $len) {
        $cut = true;
    }
    $t = function_exists('mb_substr') ? mb_substr($t, 0, $len, 'UTF-8') : substr($t, 0, $len);
    $t = preg_replace('/[\s,，、;；:：]+$/u', '', $t);
    return $cut && $t !== '' ? $t . '…' : $t;
}

/**
 * 发布 / 保存文章时补摘要：只处理摘要为空的，已有摘要一律不动
 * 挂在 Filter_Plugin_PostArticle_Core 上，在写库之前执行
 */
function lightning_auto_intro(&$article)
{
    if (!lightning_on('intro_auto')) {
        return;
    }
    if (!is_object($article) || !isset($article->Intro)) {
        return;
    }
    if (trim(strip_tags((string) $article->Intro)) !== '') {
        return;
    }
    $t = lightning_text_excerpt(isset($article->Content) ? $article->Content : '', (int) lightning_get('intro_auto_len'));
    if ($t !== '') {
        $article->Intro = $t;
    }
}

/**
 * SEO 模板占位符替换：把 {site} {sep} {cate} {title} {tags} 换掉
 * 模板为空时返回空串，调用方据此走默认逻辑
 */
function lightning_seo_tpl($tpl, $map)
{
    $tpl = trim((string) $tpl);
    if ($tpl === '') {
        return '';
    }
    $repl = array();
    foreach ((array) $map as $k => $v) {
        // sep 的值是「空格+符号+空格」，不能 trim，否则标题会贴成「栏目-站点」
        $repl['{' . $k . '}'] = ($k === 'sep') ? (string) $v : trim((string) $v);
    }
    $out = trim(strtr($tpl, $repl));
    return preg_replace('/\s{2,}/u', ' ', $out);
}

/**
 * 关键词收尾过滤：去空、去重、按字数跳过过长词、按数量上限截断
 */
function lightning_kw_final($kw)
{
    $kw = trim((string) $kw);
    if ($kw === '') {
        return '';
    }
    $max   = (int) lightning_get('seo_keys_max');
    $dedup = (string) lightning_get('seo_keys_dedup') === '1';
    $skip  = (int) lightning_get('seo_keys_skip_len');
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

function lightning_esc($s)
{    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function lightning_date($article)
{
    return date('Y-m-d', (int) $article->PostTime);
}

/**
 * 日期块（2.0.7）
 * 列表里把日期做成一个视觉块，比一行灰字更醒目，也更有节奏。
 * $style = 'a' 竖块（带边框，用于榜单/列表）；'c' 无框（用于窄侧栏）
 */
function lightning_dateblock($article, $style = 'a')
{
    if (!lightning_on('date_block')) {
        return '';
    }
    $t = (int) $article->PostTime;
    $day = (int) date('j', $t);
    $month = (int) date('n', $t);
    $year = date('Y', $t);
    $dstr = $day < 10 ? '0' . $day : (string) $day;
    if ($style === 'c') {
        $db_tpl = <<<'HTML'
<span class="np-db np-db-c"><b>%s</b><em>%d月</em></span>
HTML;

        return sprintf($db_tpl, $dstr, $month);
    }
    $extra = '';
    if ($year !== date('Y')) {
        $db_year_tpl = <<<'HTML'
<u>%s</u>
HTML;
        $extra = sprintf($db_year_tpl, $year);
    }
    $today = date('Y-m-d') === date('Y-m-d', $t) ? ' is-today' : '';
    $db_tpl = <<<'HTML'
<span class="np-db np-db-a%s"><b>%s</b><em>%d月</em>%s</span>
HTML;

    return sprintf($db_tpl, $today, $dstr, $month, $extra);
}

function lightning_cat_name($article)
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

/** nowdoc 模板填充：把 {key} 换成对应值，替代点号拼接 */
function lightning_mold($tpl, $data)
{
    $map = array();
    foreach ($data as $k => $v) {
        $map['{' . $k . '}'] = (string) $v;
    }
    return strtr($tpl, $map);
}

/** 首页顶部大图轮播：后台填图优先，否则取带封面的文章 */
function lightning_slider_html()
{
    if (!lightning_on('show_slider')) {
        return '';
    }
    $mold_custom = <<<'HTML'
<a class="np-slide{act}"{href} style="background-image:url({img})"><span class="np-slide-shade"></span><span class="np-slide-body"><span class="np-slide-title">{title}</span></span></a>
HTML;
    $mold_auto = <<<'HTML'
<a class="np-slide{act}" href="{url}" style="background-image:url({img})"><span class="np-slide-shade"></span><span class="np-slide-body">{tag}<span class="np-slide-title">{title}</span><span class="np-slide-meta">{meta}</span></span></a>
HTML;
    $mold_box = <<<'HTML'
<div class="np-slider" data-slider data-interval="{interval}">{items}</div>
HTML;
    $custom = trim((string) lightning_get('slider_images'));
    if ($custom !== '') {
        $items = array();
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
            $img = lightning_webp_swap($img);
            if (strpos($img, 'http') !== 0) {
                $img = $GLOBALS['zbp']->host . 'zb_users/theme/' . $GLOBALS['zbp']->theme . '/' . ltrim($img, '/');
            }
            $title = isset($parts[1]) ? $parts[1] : '';
            $link = isset($parts[2]) ? trim($parts[2]) : '';
            $i++;
            $items[] = trim(lightning_mold($mold_custom, array(
                'act' => $i === 1 ? ' is-active' : '',
                'href' => $link !== '' ? ' href="' . lightning_esc($link) . '"' : '',
                'img' => lightning_esc($img),
                'title' => lightning_esc($title),
            )));
        }
        if ($i > 0) {
            return trim(lightning_mold($mold_box, array(
                'interval' => (int) lightning_get('slider_interval'),
                'items' => implode('', $items),
            )));
        }
    }
    $count = (int) lightning_get('slider_count');
    if ($count <= 0) {
        return '';
    }
    $arts = lightning_cover_articles($count);
    if (empty($arts)) {
        return '';
    }
    $items = array();
    $i = 0;
    foreach ($arts as $a) {
        $img = lightning_thumb($a, 1200, 675);
        if ($img === '') {
            continue;
        }
        $i++;
        $np_cat = lightning_cat_name($a);
        $items[] = trim(lightning_mold($mold_auto, array(
            'act' => $i === 1 ? ' is-active' : '',
            'url' => lightning_esc($a->Url),
            'img' => lightning_esc($img),
            'tag' => $np_cat !== '' ? sprintf('<span class="np-slide-tag">%s</span>', lightning_esc($np_cat)) : '',
            'title' => lightning_esc($a->Title),
            'meta' => lightning_date($a) . ' · 阅读 ' . (int) $a->ViewNums,
        )));
    }
    if ($i === 0) {
        return '';
    }
    return trim(lightning_mold($mold_box, array(
        'interval' => (int) lightning_get('slider_interval'),
        'items' => implode('', $items),
    )));
}

/** 热点推荐：1 条主推 + N 条紧凑列表 */
function lightning_hot_html()
{
    global $zbp;
    if (!lightning_on('show_hot')) {
        return '';
    }
    $n = (int) lightning_get('hot_count');
    if ($n <= 0) {
        $n = 8;
    }
    // 后台指定了列表文章：按填写顺序输出，填几条显示几条（最多 20），留空则自动取热门
    $custom = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('hot_list_urls')) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $one = lightning_article_by_url($line);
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
    $lead_url = trim((string) lightning_get('hot_lead_url'));
    if ($lead_url === '') {
        $legacy = trim((string) lightning_get('hot_lead_id'));
        if ($legacy !== '' && (int) $legacy > 0) {
            $lead_url = (string) (int) $legacy;
        }
    }
    if ($lead_url !== '' && lightning_on('hot_lead')) {
        $found = lightning_article_by_url($lead_url);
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
    if ($lead === null && lightning_on('hot_lead')) {
        $lead = array_shift($arts);
    }

    $rows = array();
    $mold_row = <<<'HTML'
<li><a href="{url}">{tag}<span class="np-hot-t">{title}</span><span class="np-hot-d">{date}</span></a></li>
HTML;
    foreach ($arts as $a) {
        $np_cat = lightning_cat_name($a);
        $rows[] = trim(lightning_mold($mold_row, array(
            'url' => lightning_esc($a->Url),
            'tag' => $np_cat !== '' ? sprintf('<em class="np-tag">%s</em>', lightning_esc($np_cat)) : '',
            'title' => lightning_esc($a->Title),
            'date' => lightning_on('date_block') ? lightning_dateblock($a, 'c') : lightning_date($a),
        )));
    }

    $lead_html = '';
    $mold_lead = <<<'HTML'
<a class="np-hot-lead" href="{url}"><h3 class="np-lead-title">{title}</h3><p class="np-lead-desc">{desc}</p><span class="np-lead-meta">{meta}</span></a>
HTML;
    if ($lead) {
        $np_lead_cat = lightning_cat_name($lead);
        $lead_html = trim(lightning_mold($mold_lead, array(
            'url' => lightning_esc($lead->Url),
            'title' => lightning_esc($lead->Title),
            'desc' => lightning_esc($lead->Intro),
            'meta' => ($np_lead_cat !== '' ? lightning_esc($np_lead_cat) . ' · ' : '') . lightning_date($lead),
        )));
    }

    $np_hot_t = trim((string) lightning_get('hot_title'));
    if ($np_hot_t === '') {
        $np_hot_t = '热点推荐';
    }

    $mold_box = <<<'HTML'
<section class="np-hot"><header class="np-block-head"><h2 class="np-block-title">{title}</h2><span class="np-block-sub">HOT</span></header>{lead}{list}</section>
HTML;
    return trim(lightning_mold($mold_box, array(
        'title' => lightning_esc($np_hot_t),
        'lead' => $lead_html,
        'list' => $rows !== array() ? sprintf('<ul class="np-hot-list">%s</ul>', implode('', $rows)) : '',
    )));
}

/** 无配图时的备用封面（img/fallback-1..6.webp，按文章 ID 轮换） */
function lightning_fallback_img($article)
{
    global $zbp;
    $n = 6;
    $id = isset($article->ID) ? (int) $article->ID : 0;
    $idx = ($id % $n) + 1;
    return $zbp->host . 'zb_users/theme/' . $zbp->theme . '/img/fallback-' . $idx . '.webp';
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

function lightning_card_html($article, $tag = false, $ctx = 'index', $lead = false, $ov = null)
{
    global $zbp;
    if (is_array($ov)) {
        $ov_aid = (int) $ov['aid'];
        if ($ov_aid > 0) {
            $ov_art = $zbp->GetPostByID($ov_aid);
            if ($ov_art && (int) $ov_art->ID > 0) {
                $article = $ov_art;
            }
        }
    }
    $img = lightning_thumb($article, 480, 300);
    if ($img === '') {
        $img = lightning_fallback_img($article);
    }
    $raw_title = (string) $article->Title;
    $np_url = (string) $article->Url;
    if (is_array($ov)) {
        if (trim((string) $ov['cover']) !== '') {
            $img = lightning_lead_media($ov['cover']);
        }
        if (trim((string) $ov['title']) !== '') {
            $raw_title = trim((string) $ov['title']);
        }
        if (trim((string) $ov['url']) !== '') {
            $np_url = trim((string) $ov['url']);
        }
    }
    if (stripos($raw_title, '<strong>') !== false) {
        $title_html = lightning_esc(strip_tags($raw_title, '<strong>'));
        $title_html = str_replace(array('&lt;strong&gt;', '&lt;/strong&gt;'), array('<strong class="np-kw">', '</strong>'), $title_html);
    } else {
        $title_html = lightning_esc($raw_title);
    }
    $img_dim = '';
    $wh = lightning_img_wh($img);
    if ($wh) {
        $img_dim = sprintf(' width="%d" height="%d"', $wh[0], $wh[1]);
    }
    $tag_html = '';
    if ($tag && lightning_on('card_show_cat') && lightning_cat_name($article) !== '') {
        $tag_tpl = <<<'HTML'
<span class="np-card-tag">%s</span>
HTML;
        $tag_html = sprintf($tag_tpl, lightning_esc(lightning_cat_name($article)));
    }
    $thumb_tpl = <<<'HTML'
<span class="np-card-thumb"><img src="%s" alt="%s" loading="lazy" decoding="async"%s />%s</span>
HTML;
    $thumb = sprintf($thumb_tpl, lightning_esc($img), lightning_esc(strip_tags($raw_title)), $img_dim, $tag_html);

    $meta = array();
    if (!$tag && lightning_on('card_show_cat') && lightning_cat_name($article) !== '') {
        $m_tpl = <<<'HTML'
<em class="np-card-cat">%s</em>
HTML;
        $meta[] = sprintf($m_tpl, lightning_esc(lightning_cat_name($article)));
    }
    if (lightning_on('card_show_date')) {
        $m_tpl = <<<'HTML'
<time>%s</time>
HTML;
        $meta[] = sprintf($m_tpl, lightning_date($article));
    }
    if (lightning_on('card_show_views')) {
        $m_tpl = <<<'HTML'
<em class="np-card-views">阅读 %d</em>
HTML;
        $meta[] = sprintf($m_tpl, (int) $article->ViewNums);
    }
    $meta = $meta === array() ? '' : sprintf('<span class="np-card-meta">%s</span>', implode('', $meta));

    $intro = '';
    if (lightning_on('card_show_intro')) {
        $len = (int) lightning_get('card_excerpt_len');
        if ($len <= 0) {
            $len = 60;
        }
        /* 首位大卡：图片按 4:3 定高后正文区有固定余高，摘要取更长把这块填满，
           避免短摘要在一张大卡里留下大片空白；普通卡仍用配置值 */
        if ($lead) {
            $len = max($len * 2, 200);
        }
        $txt = trim(strip_tags((string) $article->Intro));
        if ($txt === '') {
            $txt = trim(strip_tags((string) $article->Content));
        }
        /* 大卡：导语太短时用正文开头补足；多数文章的导语就是正文首段，
           直接拼接会重复，所以先用导语开头做前缀探测，命中就整段改用正文 */
        if ($lead) {
            $txt_len = function_exists('mb_strlen') ? mb_strlen($txt, 'UTF-8') : strlen($txt);
            if ($txt_len < $len) {
                $more = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $article->Content)));
                if ($more !== '' && $more !== $txt) {
                    $probe = function_exists('mb_substr') ? mb_substr($txt, 0, 24, 'UTF-8') : substr($txt, 0, 24);
                    if ($txt === '' || ($probe !== '' && strpos($more, $probe) !== false)) {
                        $txt = $more;
                    } else {
                        $txt = $txt . ' ' . $more;
                    }
                }
            }
        }
        $txt = trim(preg_replace('/\s+/u', ' ', $txt));
        $full = $txt;
        if (function_exists('mb_substr')) {
            $txt = mb_substr($txt, 0, $len, 'UTF-8');
        } else {
            $txt = substr($txt, 0, $len);
        }
        if ($txt !== '' && $txt !== $full) {
            $txt = preg_replace('/[\s,，、;；:：。.]+$/u', '', $txt) . '…';
        }
        if ($txt !== '') {
            $intro_tpl = <<<'HTML'
<span class="np-card-intro">%s</span>
HTML;
            $intro = sprintf($intro_tpl, lightning_esc($txt));
        }
    }

    $card_tpl = <<<'HTML'
<article class="np-card%s"><a class="np-card-link" href="%s">%s<span class="np-card-body"><span class="np-card-title">%s</span>%s%s</span></a></article>
HTML;

    return sprintf($card_tpl, $lead ? ' np-card-lead' : '', lightning_esc($np_url), $thumb, $title_html, $intro, $meta);
}

/** 首页：分类栏目（后台可自由指定分类、顺序与自定义标题；留空按顶级分类自动取） */
function lightning_cat_sections_html()
{
    global $zbp;
    if (!lightning_on('show_cats')) {
        return '';
    }
    $num = (int) lightning_get('cat_section_num');
    if ($num <= 0) {
        $num = 4;
    }
    $raw = trim((string) lightning_get('cat_list'));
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
        $max = (int) lightning_get('cat_sections');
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

    // 栏目区块的首篇放大由独立开关 lead_sections 控制，与「最新更新」互不影响
    $np_lead_on = lightning_on('lead_sections');
    $np_cnt = lightning_fill_count($num, $np_lead_on);
    $mold_sec = <<<'HTML'
<section class="np-sec"><header class="np-block-head"><h2 class="np-block-title"><a href="{url}">{title}</a></h2><span class="np-block-sub">{count} 篇</span><a class="np-block-more np-more-or" href="{url}">MORE<i class="np-more-arw" aria-hidden="true"><svg viewBox="0 0 16 16" width="12" height="12" focusable="false"><path d="M2.5 8h10M8.8 4.2 12.6 8l-3.8 3.8" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg></i></a></header><div class="np-grid np-grid-4">{cards}</div></section>
HTML;
    $html = array();
    foreach ($rows as $r) {
        $cid = (int) $r['id'];
        if (!isset($zbp->categorys[$cid])) {
            continue;
        }
        $cate = $zbp->categorys[$cid];
        $arts = $zbp->GetArticleList('*', array(array('=', 'log_CateID', $cid)), array('log_PostTime' => 'DESC'), $np_cnt, null);
        if (empty($arts)) {
            continue;
        }
        $cards = array();
        $np_i = 0;
        foreach ($arts as $a) {
            $cards[] = lightning_card_html($a, true, 'index', $np_lead_on && $np_i === 0, ($np_lead_on && $np_i === 0) ? lightning_lead_ov('c' . $cid) : null);
            $np_i++;
        }
        $title = $r['title'] !== '' ? $r['title'] : $cate->Name;
        $html[] = trim(lightning_mold($mold_sec, array(
            'url' => lightning_esc($cate->Url),
            'title' => lightning_esc($title),
            'count' => (int) $cate->AllCount,
            'cards' => implode('', $cards),
        )));
    }

    return implode('', $html);
}

/** 榜单单列：首页三栏与文章页右栏共用 */
function lightning_rank_col($title, $sub, $items, $mode, $db = null, $show_view = true)
{
    if ($db === null) {
        $db = lightning_on('date_block');
    }
    $rows = array();
    $mold_db = <<<'HTML'
<li class="has-db">{no}{link}{date}{vw}</li>
HTML;
    $mold_sm = <<<'HTML'
<li>{no}{link}<span class="np-rank-tip">{tip}</span></li>
HTML;
    $rank_no_tpl = <<<'HTML'
<span class="np-rank-no%s">%d</span>
HTML;
    $rank_link_tpl = <<<'HTML'
<a href="%s">%s</a>
HTML;
    $i = 0;
    foreach ($items as $a) {
        $i++;
        $no = sprintf($rank_no_tpl, $i <= 3 ? ' is-top' : '', $i);
        $link = sprintf($rank_link_tpl, lightning_esc($a->Url), lightning_esc($a->Title));
        $vw = (int) $a->ViewNums;
        $vs = $vw >= 10000 ? (round($vw / 10000, 1) . '万') : (string) $vw;
        if ($db) {
            // 2.0.8：热门阅读也带日期块；阅读数做成和日期块同一套的小方块，数字下面写「阅」
            $vw_html = '';
            if ($mode === 'hot' && $show_view) {
                $rank_vw_tpl = <<<'HTML'
<span class="np-db np-db-a np-db-vw" title="阅读 %d"><b>%s</b><em>阅</em></span>
HTML;
                $vw_html = sprintf($rank_vw_tpl, $vw, $vs);
            }
            $rows[] = trim(lightning_mold($mold_db, array(
                'no' => $no,
                'link' => $link,
                'date' => lightning_dateblock($a, 'a'),
                'vw' => $vw_html,
            )));
        } else {
            $rows[] = trim(lightning_mold($mold_sm, array(
                'no' => $no,
                'link' => $link,
                'tip' => $mode === 'hot' ? $vs : lightning_date($a),
            )));
        }
    }
    $mold_box = <<<'HTML'
<div class="np-rank-col"><header class="np-block-head"><h2 class="np-block-title">{title}</h2><span class="np-block-sub">{sub}</span></header><ol class="np-rank-list">{rows}</ol></div>
HTML;
    return trim(lightning_mold($mold_box, array(
        'title' => $title,
        'sub' => $sub,
        'rows' => implode('', $rows),
    )));
}

/** 榜单：热门阅读 / 最新发布 / 栏目总览 */
function lightning_rank_html()
{
    global $zbp;
    if (!lightning_on('show_ranks')) {
        return '';
    }
    $n = (int) lightning_get('rank_count');
    if ($n <= 0) {
        $n = 10;
    }

    $hot = $zbp->GetArticleList('*', null, array('log_ViewNums' => 'DESC'), $n, null);
    $new = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n, null);

    $col = 'lightning_rank_col';

    $cate_rows = array();
    $mold_cate = <<<'HTML'
<li class="has-db">{no}<a href="{url}">{name}</a><span class="np-db np-db-a np-db-vw" title="{count} 条"><b>{count_s}</b><em>条</em></span></li>
HTML;
    $rank_no_tpl = <<<'HTML'
<span class="np-rank-no%s">%d</span>
HTML;
    $ci = 0;
    foreach ($zbp->categorys as $cate) {
        if ((int) $cate->ID <= 0) {
            continue;
        }
        $ci++;
        $cnt = (int) $cate->AllCount;
        $cnt_s = $cnt >= 10000 ? (round($cnt / 10000, 1) . '万') : (string) $cnt;
        $cate_rows[] = trim(lightning_mold($mold_cate, array(
            'no' => sprintf($rank_no_tpl, $ci <= 3 ? ' is-top' : '', $ci),
            'url' => lightning_esc($cate->Url),
            'name' => lightning_esc($cate->Name),
            'count' => $cnt,
            'count_s' => $cnt_s,
        )));
        if ($ci >= $n) {
            break;
        }
    }

    $mold_channel = <<<'HTML'
<div class="np-rank-col"><header class="np-block-head"><h2 class="np-block-title">栏目总览</h2><span class="np-block-sub">CHANNEL</span></header><ol class="np-rank-list">{rows}</ol></div>
HTML;
    $mold_box = <<<'HTML'
<section class="np-ranks">{cols}</section>
HTML;
    $cols = array(
        $col('热门阅读', 'VIEWS', $hot, 'hot', null, false),
        $col('最新发布', 'NEW', $new, 'new'),
        trim(lightning_mold($mold_channel, array('rows' => implode('', $cate_rows)))),
    );

    return trim(lightning_mold($mold_box, array('cols' => implode('', $cols))));
}

/** 文章页右栏：热门阅读 + 最新发布（上下两栏；条数默认 6，与首页排行榜同款日期/阅读块） */
function lightning_rank_side_html($n = 6)
{
    global $zbp;
    if (!lightning_on('show_ranks') || !lightning_on('art_aside')) {
        return '';
    }
    if ($n <= 0) {
        $n = 6;
    }
    $n = (int) $n;
    $hot = $zbp->GetArticleList('*', null, array('log_ViewNums' => 'DESC'), $n, null);
    $new = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $n, null);
    $mold_box = <<<'HTML'
<aside class="np-art-rank"><div class="np-rank-side">{cols}</div></aside>
HTML;
    $cols = array(
        lightning_rank_col('热门阅读', 'VIEWS', $hot, 'hot', null, false),
        lightning_rank_col('最新发布', 'NEW', $new, 'new'),
    );

    return trim(lightning_mold($mold_box, array('cols' => implode('', $cols))));
}

/**
 * 构建期缓存：只用于「内容不随访问变化」的区块（友链等纯配置输出）。
 * 输入签名进文件名，配置一改自然换文件；Z-Blog 清缓存时整目录删除即可重建。
 * 动态内容（留言本、热门榜、最新文章）仍走每次渲染，不进这里。
 *
 * @param array    $parts    参与签名的输入（配置原文、开关值等）
 * @param callable $render   真正生成 HTML 的回调
 * @return string
 */
function lightning_build_html($parts, $render)
{
    global $zbp;
    $dir = $zbp->usersdir . 'cache/lightning/';
    $file = $dir . 'build-' . md5(implode('|', array_map('strval', (array) $parts))) . '.html';
    if (is_file($file)) {
        $html = @file_get_contents($file);
        if ($html !== false) {
            return $html;
        }
    }
    $html = (string) call_user_func($render);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    @file_put_contents($file, $html, LOCK_EX);

    return $html;
}

/**
 * 友链图标（2.0.7 / 2.1.0 起默认关闭）
 * 默认不显示图标，需要时可在后台开启，并可指定图标接口；
 * 接口留空则直连对方站点，加载失败时按设置回退成「域名首字母」彩色方块，避免红叉。
 * 同一请求内按域名做进程内缓存，重复友链不重复解析。
 */
function lightning_favicon_html($url)
{
    static $memo = array();
    $ckey = (string) $url . '|' . (string) lightning_get('friend_icon') . '|'
        . (string) lightning_get('friend_icon_api') . '|' . (string) lightning_get('friend_icon_fb');
    if (isset($memo[$ckey])) {
        return $memo[$ckey];
    }
    if (!lightning_on('friend_icon')) {
        return $memo[$ckey] = '';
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
    $keep_letter = lightning_get('friend_icon_fb') !== 'none';

    $letter_html = '';
    if ($keep_letter) {
        $ic_letter_tpl = <<<'HTML'
<i>%s</i>
HTML;
        $letter_html = sprintf($ic_letter_tpl, lightning_esc($letter));
    }
    $api = trim((string) lightning_get('friend_icon_api'));
    $src = '';
    if ($api !== '') {
        $src = str_replace(array('{host}', '{domain}'), rawurlencode($host), $api);
    } else {
        $src = 'https://' . $host . '/favicon.ico';
    }
    $onerr = $keep_letter ? 'this.remove()' : 'this.parentNode.remove()';
    $ic_tpl = <<<'HTML'
<span class="np-flink-ic" style="--np-ic:%s">%s<img src="%s" alt="" width="16" height="16" loading="lazy" decoding="async" referrerpolicy="no-referrer" onerror="%s"></span>
HTML;

    return $memo[$ckey] = sprintf($ic_tpl, $color, $letter_html, lightning_esc($src), $onerr);
}

/**
 * 友情链接：每行「名称|链接」。
 * 纯配置输出，按「设置原文 + 相关开关」签名做构建期缓存；设置一改自动换缓存。
 */
function lightning_friend_html()
{
    $raw = trim((string) lightning_get('friend_links'));
    if ($raw === '') {
        return '';
    }
    $sig = array(
        $raw,
        (string) lightning_get('friend_title'),
        (string) lightning_get('friend_icon'),
        (string) lightning_get('friend_icon_api'),
        (string) lightning_get('friend_icon_fb'),
    );

    return lightning_build_html($sig, function () use ($raw) {
        $items = array();
        $lines = preg_split('/\r\n|\r|\n/', $raw);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (strpos($line, '|') !== false) {
                list($name, $url) = array_pad(explode('|', $line, 2), 2, '');
                $u = trim($url);
                $flink_tpl = <<<'HTML'
<a class="np-flink" href="%s" target="_blank" rel="nofollow noopener">%s<span class="np-flink-n">%s</span></a>
HTML;
                $items[] = sprintf($flink_tpl, lightning_esc($u), lightning_favicon_html($u), lightning_esc(trim($name)));
            } else {
                $flink_tpl = <<<'HTML'
<span class="np-flink">%s</span>
HTML;
                $items[] = sprintf($flink_tpl, lightning_esc($line));
            }
        }
        if ($items === array()) {
            return '';
        }
        $friends_tpl = <<<'HTML'
<section class="np-friends"><header class="np-block-head"><h2 class="np-block-title">%s</h2></header><div class="np-flinks">%s</div></section>
HTML;

        return sprintf($friends_tpl, lightning_esc(lightning_get('friend_title')), implode('', $items));
    });
}

/** 三个固定单页：标题 => 别名 */
function lightning_footer_page_defs()
{
    return array(
        '关于我们' => 'about',
        '联系我们' => 'contact',
        '免责声明' => 'disclaimer',
    );
}

/** 按别名或标题查找已发布的单页，找不到返回 null */
function lightning_footer_find_page($alias, $title)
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
function lightning_pageinfo_prepare($content)
{
    $toc = array();
    $html = preg_replace_callback('#<h2([^>]*)>([^<]*(?:<(?!/h2>)[^<]*)*)</h2>#is', function ($m) use (&$toc) {
        $text = trim(strip_tags($m[2]));
        if ($text === '') {
            return $m[0];
        }
        $id = 'sec-' . (count($toc) + 1);
        $toc[] = array('id' => $id, 'text' => $text);
        $attrs = $m[1];
        $h2_attr_tpl = <<<'HTML'
%s id="%s"
HTML;
        if (stripos($attrs, 'id=') === false) {
            $attrs = sprintf($h2_attr_tpl, $attrs, $id);
        }
        $h2_tpl = <<<'HTML'
<h2%s>%s</h2>
HTML;

        return sprintf($h2_tpl, $attrs, $m[2]);
    }, (string) $content);

    $sections = array();
    $lead = '';
    if (preg_match_all('#<h2([^>]*\bid="sec-\d+"[^>]*)>([^<]*(?:<(?!/h2>)[^<]*)*)</h2>#is', $html, $m, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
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
function lightning_footer_page_seed($title)
{
    global $zbp;
    $contact = trim((string) lightning_get('foot_contact'));
    $contact_line = $contact === '' ? '邮箱：请在此处填写联系邮箱' : $contact;
    $gb = lightning_site_host() . '2.html';
    foreach ($zbp->GetPageList() as $pg) {
        if ((string) $pg->Template === 'guestbook') { $gb = $pg->Url; break; }
    }
    $contact_pg = lightning_footer_find_page('contact', '联系我们');
    $contact_url = $contact_pg ? $contact_pg->Url : '#';
    switch ($title) {
        case '关于我们':
            $seed_tpl = <<<'HTML'
<h2>我们是谁</h2><p>本站是一个以内容分享为主的中文站点，按栏目分类整理，方便按主题浏览。</p><p>我们尽量把该说清楚的写清楚：每篇内容的来源与作者、失效的链接、过时的信息，都会持续回修。</p><h2>我们做什么</h2><ul><li>整理与发布公开内容，尽量标注来源与作者；</li><li>按栏目做聚合与归档，让同一主题的内容能一次看全；</li><li>维护标签体系，支持按标签、按栏目、按时间检索。</li></ul><h2>内容说明</h2><p>站内部分内容来自公开渠道，版权归原作者所有。若你是权利人且不希望内容被展示，可通过<a href="%s">「联系我们」</a>告知，我们会尽快处理。</p>
HTML;

            return sprintf($seed_tpl, lightning_esc($contact_url));
        case '联系我们':
            $seed_tpl = <<<'HTML'
<h2>联系渠道</h2><ul><li><strong>联系方式</strong>%s</li><li><strong>留言本</strong>有想法、有纠错，直接<a href="%s">在留言页说</a>，看到都会回</li><li><strong>版权与下架</strong>请附具体链接与权利证明，便于快速核实</li></ul><h2>回复时间</h2><p>一般 1~3 个工作日内回复。涉及版权下架请求，会在核实后立即删除或调整相关内容，并回信说明处理结果。</p>
HTML;

            return sprintf($seed_tpl, lightning_esc($contact_line), lightning_esc($gb));
        case '免责声明':
            $seed_tpl = <<<'HTML'
<h2>站点性质</h2><p>本站为非商业性质的内容分享站点，所载内容仅供浏览与交流参考，不构成任何形式的建议或承诺。</p><h2>内容来源与版权</h2><ul><li>站内内容部分来自公开渠道，转载时尽量注明来源与作者；</li><li>版权归原作者及原发布平台所有，本站不主张相关权利；</li><li>如权利人认为内容不宜展示，请通过「联系我们」告知，核实后立即删除或调整。</li></ul><h2>链接与外部内容</h2><p>站内可能包含指向第三方网站的链接，其内容与服务由该第三方负责，本站不对其准确性、合法性作担保。</p><h2>责任限制</h2><p>因使用或无法使用本站内容产生的任何直接或间接损失，本站不承担责任。继续浏览即视为接受本声明。</p>
HTML;

            return $seed_tpl;
    }
    $seed_tpl = <<<'HTML'
<p>%s</p>
HTML;

    return sprintf($seed_tpl, lightning_esc($title));
}

/** 页脚链接行：仅后台自定义链接（关于我们 / 联系我们 / 免责声明 / 网站地图 …），不再混入友情链接 */
function lightning_footer_links_html()
{
    $rows = array();
    $raw = trim((string) lightning_get('footer_links'));
    if ($raw === '-') {
        $raw = '';
    }
    if ($raw === '') {
        $raw = '网站地图|' . lightning_site_host() . 'sitemap.xml';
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
            $flink_tpl = <<<'HTML'
<span class="np-flink">%s</span>
HTML;
            $rows[] = sprintf($flink_tpl, lightning_esc($name));
        } else {
            $flink_tpl = <<<'HTML'
<a class="np-flink" href="%s">%s</a>
HTML;
            $rows[] = sprintf($flink_tpl, lightning_esc($url), lightning_esc($name));
        }
    }
    return implode('<span class="np-fl-sep">|</span>', $rows);
}

/** 页脚声明段落（每行一段） */
function lightning_footer_notice_html()
{
    $raw = trim((string) lightning_get('footer_notice'));
    if ($raw === '') {
        return '';
    }
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $notice_tpl = <<<'HTML'
<p>%s</p>
HTML;
            $out[] = sprintf($notice_tpl, lightning_esc($line));
        }
    }

    return implode('', $out);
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

/** 列表分页：每页文章数 + 页码按钮个数（后台可控） */function lightning_viewlist_core(&$type, &$page, &$category, &$author, &$datetime, &$tag, &$w, &$pagebar)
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

/** 头图下方两条小图文（后台可填网址，可追加「网址|图片」自定封面，留空取最新带封面的文章） */
function lightning_sub_html()
{
    if (!lightning_on('show_sub')) {
        return '';
    }
    $picked = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('sub_urls')) as $line) {
        $img = '';
        if (strpos($line, '|') !== false) {
            // 一行两条信息：网址|图片地址
            $kv = explode('|', $line, 2);
            $line = $kv[0];
            $img = lightning_sub_img_url(trim($kv[1]));
        }
        // 先按文章找，找不到再按独立页面找（信息单页也能填进来）
        $a = lightning_pick_by_url($line);
        if ($a) {
            $picked[] = array($a, $img);
        }
        if (count($picked) >= 2) {
            break;
        }
    }
    if (empty($picked)) {
        foreach (lightning_articles_by_ids(lightning_get('sub_ids'), 2) as $one) {
            $picked[] = array($one, '');
        }
    }
    if (empty($picked)) {
        foreach (lightning_cover_articles(2, null, (int) lightning_get('slider_count')) as $one) {
            $picked[] = array($one, '');
        }
    }
    if (count($picked) < 1) {
        return '';
    }
    $out = array();
    $i = 0;
    foreach ($picked as $it) {
        $i++;
        if ($i > 2) {
            break;
        }
        $a = $it[0];
        $img = $it[1] !== '' ? $it[1] : lightning_thumb($a, 360, 220);
        if ($img === '') {
            $img = lightning_fallback_img($a);
        }
        // 独立页面没有分类，标签位直接不输出，避免留一个空胶囊
        $cat = lightning_cat_name($a);
        $tag = $cat !== '' ? sprintf('<em class="np-tag">%s</em>', lightning_esc($cat)) : '';
        $sub_tpl = <<<'HTML'
<a class="np-sub" href="%s"><span class="np-sub-img"><img src="%s" alt="%s" loading="lazy" /></span><span class="np-sub-body">%s<strong class="np-sub-title">%s</strong><time class="np-sub-date">%s</time><span class="np-sub-more">查看详情</span></span></a>
HTML;
        $out[] = sprintf($sub_tpl, lightning_esc($a->Url), lightning_esc($img), lightning_esc($a->Title), $tag, lightning_esc($a->Title), lightning_date($a));
    }
    $subrow_tpl = <<<'HTML'
<div class="np-subrow">%s</div>
HTML;

    return sprintf($subrow_tpl, implode('', $out));
}

/** 小图文自定封面：补全成完整地址（支持 /zb_users/upload/x.jpg 与直接填文件名） */
function lightning_sub_img_url($u)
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
function lightning_pick_by_url($url)
{
    global $zbp;
    $url = trim((string) $url);
    if ($url === '') {
        return null;
    }
    $one = lightning_article_by_url($url);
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

/** 今日速览：今天发布/更新的文章，做成一条紧凑时间线；当天没更新则整块不输出 */
function lightning_today_html()
{
    global $zbp;
    if (!lightning_on('today_on')) {
        return '';
    }
    $num = (int) lightning_get('today_num');
    if ($num <= 0) {
        $num = 5;
    }
    $start = strtotime(date('Y-m-d'));
    // 后台手选了文章 → 按填写的顺序与条数走，不再看发布时间
    $np_picked = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('today_urls')) as $np_line) {
        $np_line = trim($np_line);
        if ($np_line === '') {
            continue;
        }
        $np_one = lightning_pick_by_url($np_line);
        if ($np_one) {
            $np_picked[] = $np_one;
        }
        if (count($np_picked) >= $num) {
            break;
        }
    }
    $is_today = true;
    if ($np_picked) {
        $arts = $np_picked;
    } else {
        // 今天有更新 → 今日速览；今天没更新 → 退成「近期速览」取最近几篇，避免整块永远不出现
        $arts = $zbp->GetArticleList(
            '*',
            array(array('>=', 'log_PostTime', $start)),
            array('log_PostTime' => 'DESC'),
            $num,
            null
        );
        if (!$arts) {
            $is_today = false;
            $arts = $zbp->GetArticleList('*', null, array('log_PostTime' => 'DESC'), $num, null);
        }
    }
    if (!$arts) {
        return '';
    }
    $li = array();
    $mold_card = <<<'HTML'
<a class="np-today-card" href="{url}"><span class="np-today-top">{cat}<time class="np-today-date"><svg viewBox="0 0 16 16" width="12" height="12" aria-hidden="true"><circle cx="8" cy="8" r="6.3" fill="none" stroke="currentColor" stroke-width="1.4"/><path d="M8 4.6V8l2.4 1.5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>{day}</time>{views}</span><span class="np-today-t">{title}</span>{intro}</a>
HTML;
    foreach ($arts as $a) {
        $url = htmlspecialchars((string) $a->Url, ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars((string) $a->Title, ENT_QUOTES, 'UTF-8');
        $day = date('Y-m-d', (int) $a->PostTime);
        $cname = lightning_cat_name($a);
        $cname = htmlspecialchars($cname, ENT_QUOTES, 'UTF-8');
        $txt = trim(strip_tags((string) $a->Intro));
        if ($txt === '') {
            $txt = trim(strip_tags((string) $a->Content));
        }
        $txt = trim(preg_replace('/\s+/u', ' ', $txt));
        $full = $txt;
        $txt = function_exists('mb_substr') ? mb_substr($txt, 0, 46, 'UTF-8') : substr($txt, 0, 46);
        if ($txt !== '' && $txt !== $full) {
            $txt = preg_replace('/[\s,，、;；:：。.]+$/u', '', $txt) . '…';
        }
        $li[] = trim(lightning_mold($mold_card, array(
            'url' => $url,
            'cat' => sprintf('<em class="np-today-cat">%s</em>', $cname !== '' ? $cname : ($is_today ? '今日' : '近期')),
            'day' => $day,
            'views' => lightning_on('card_show_views') ? sprintf('<em class="np-today-views">阅读 %d</em>', (int) $a->ViewNums) : '',
            'title' => $title,
            'intro' => $txt !== '' ? sprintf('<span class="np-today-intro">%s</span>', htmlspecialchars($txt, ENT_QUOTES, 'UTF-8')) : '',
        )));
    }
    $tt = trim((string) lightning_get('today_title'));
    if ($tt === '') {
        $tt = '今日速览';
    }
    $tt2 = trim((string) lightning_get('today_title_alt'));
    if ($tt2 === '') {
        $tt2 = '近期速览';
    }
    $tname = $is_today ? $tt : $tt2;
    $turl = trim((string) lightning_get('today_url'));
    $tname_html = htmlspecialchars($tname, ENT_QUOTES, 'UTF-8');
    if ($turl !== '') {
        $tname_tpl = <<<'HTML'
<a href="%s">%s</a>
HTML;
        $tname_html = sprintf($tname_tpl, htmlspecialchars($turl, ENT_QUOTES, 'UTF-8'), $tname_html);
    }
    $mold_box = <<<'HTML'
<section class="np-sec np-today"><header class="np-block-head"><h2 class="np-block-title">{title}</h2><span class="np-block-sub">{sub}</span></header><div class="np-today-grid">{cards}</div></section>
HTML;
    return trim(lightning_mold($mold_box, array(
        'title' => $tname_html,
        'sub' => sprintf('%s%d 篇', $is_today ? 'TODAY · ' : 'LATEST · ', count($arts)),
        'cards' => implode('', $li),
    )));
}

/** 首页「最新更新」上方的精选卡片（后台指定文章或页面，固定展示，空则不显示） */
function lightning_picks_html()
{
    if (!lightning_on('show_picks')) {
        return '';
    }
    $arts = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('picks_urls')) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $one = lightning_pick_by_url($line);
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
    $t = trim((string) lightning_get('picks_title'));
    if ($t === '') {
        $t = '编辑精选';
    }
    $cards = array();
    $row = lightning_on('picks_row');
    foreach ($arts as $a) {
        $cards[] = lightning_pick_card_html($a, $row, $t);
    }
    $n = count($arts);
    $gcls = 'np-grid np-grid-4';
    if ($row) {
        $gcls = 'np-picks-row' . ($n === 1 ? ' is-single' : '');
    } elseif ($n === 1) {
        $gcls = 'np-grid np-grid-single';
    } elseif ($n === 2) {
        $gcls = 'np-grid np-grid-2';
    } elseif ($n === 3) {
        $gcls = 'np-grid np-grid-3';
    }
    $picks_tpl = <<<'HTML'
<section class="np-sec np-picks"><header class="np-block-head"><h2 class="np-block-title">%s</h2><span class="np-block-sub">PICKS</span></header><div class="%s">%s</div></section>
HTML;

    return sprintf($picks_tpl, lightning_esc($t), $gcls, implode('', $cards));
}

/** 精选区的单张卡：横排（图左文右）或四列卡；$label 非空时在图片左上角打角标（文字＝精选区标题） */
function lightning_pick_card_html($article, $row = true, $label = '')
{
    $img = lightning_thumb($article, 480, 300);
    if ($img === '') {
        $img = lightning_fallback_img($article);
    }
    $title = lightning_esc((string) $article->Title);
    $txt = trim(strip_tags((string) $article->Intro));
    if ($txt === '') {
        $txt = trim(strip_tags((string) $article->Content));
    }
    $txt = trim(preg_replace('/\s+/u', ' ', $txt));
    if ($txt !== '') {
        $txt = function_exists('mb_substr') ? mb_substr($txt, 0, 68, 'UTF-8') : substr($txt, 0, 68);
        $txt = preg_replace('/[\s,，、;；:：。.]+$/u', '', $txt) . '…';
    }
    $label = trim((string) $label);
    $flag = $label !== '' ? sprintf('<span class="np-pick-flag">%s</span>', lightning_esc($label)) : '';
    $intro_html = $txt !== '' ? sprintf('<span class="np-card-intro">%s</span>', lightning_esc($txt)) : '';
    $views_html = lightning_on('card_show_views') ? sprintf('<em class="np-card-views">阅读 %d</em>', (int) $article->ViewNums) : '';
    $pick_tpl = <<<'HTML'
<article class="np-card np-pick%s"><a class="np-card-link" href="%s"><span class="np-card-thumb"><img src="%s" alt="%s" loading="lazy" decoding="async" />%s</span><span class="np-card-body"><span class="np-card-title">%s</span>%s<span class="np-card-meta"><time>%s</time>%s</span></span></a></article>
HTML;

    return sprintf(
        $pick_tpl,
        $row ? ' np-pick-row' : '',
        lightning_esc($article->Url),
        lightning_esc($img),
        lightning_esc(strip_tags((string) $article->Title)),
        $flag,
        $title,
        $intro_html,
        lightning_date($article),
        $views_html
    );
}

/** 站点介绍条的内置默认文案：后台对应输入框留空时使用 */
function lightning_intro_defaults()
{
    return array(
        'title' => '一款给认真写字的人做的 Z-Blog 主题',
        'text'  => 'Lightning 不靠堆动效取胜：头图、精选、分区、最新流四层信息按重要性往下排，零外部依赖，参数都在后台。装好即可用，想改也不用碰代码。',
        'btn1_t' => '主题介绍',
        'btn2_t' => '使用说明',
    );
}

/** 站点介绍条：一句定位 + 两个按钮（$on 为对应位置的开关键：首页 / 栏目页 / 内容页） */
function lightning_intro_html($on = 'intro_on_index')
{
    if (!lightning_on($on)) {
        return '';
    }
    $df = lightning_intro_defaults();
    $title = trim((string) lightning_get('intro_title'));
    $text = trim((string) lightning_get('intro_text'));
    if ($title === '') {
        $title = $df['title'];
    }
    if ($text === '') {
        $text = $df['text'];
    }
    $btns = array();
    $pairs = array(
        array(lightning_get('intro_btn1_t'), lightning_get('intro_btn1_u'), 'np-intro-btn is-main', $df['btn1_t']),
        array(lightning_get('intro_btn2_t'), lightning_get('intro_btn2_u'), 'np-intro-btn', $df['btn2_t']),
    );
    $btn_tpl = <<<'HTML'
<a class="%s" href="%s"><span class="np-ib-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" focusable="false"><path d="M13.6 1.8 4.9 13.4h4.9L8.4 22.2 19.1 9.6h-5.2z"/></svg></span><span class="np-ib-t">%s</span><span class="np-ib-arw" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="square" focusable="false"><path d="M7 17 17 7"/><path d="M9.5 7H17v7.5"/></svg></span></a>
HTML;
    foreach ($pairs as $p) {
        $t = trim((string) $p[0]);
        $u = trim((string) $p[1]);
        if ($t === '') {
            $t = $p[3];
        }
        if ($t === '') {
            continue;
        }
        // 链接留空统一指向首页根路径，换域名、换子目录都不用改设置
        $btns[] = sprintf($btn_tpl, $p[2], lightning_esc($u !== '' ? $u : '/'), lightning_esc($t));
    }
    $intro_title_html = $title !== '' ? sprintf('<h2 class="np-intro-title">%s</h2>', lightning_esc($title)) : '';
    $intro_text_html = $text !== '' ? sprintf('<p class="np-intro-text">%s</p>', lightning_esc($text)) : '';
    $intro_btns_html = $btns !== array() ? sprintf('<div class="np-intro-btns">%s</div>', implode('', $btns)) : '';
    $intro_tpl = <<<'HTML'
<section class="np-sec np-intro"><div class="np-intro-box">%s%s%s</div></section>
HTML;

    return sprintf($intro_tpl, $intro_title_html, $intro_text_html, $intro_btns_html);
}

/** 文章页右侧栏：本文目录（JS 生成）+ 同栏目热门 */
function lightning_aside_html($article)
{
    global $zbp;
    if (!lightning_on('art_aside')) {
        return '';
    }
    $aside_toc_tpl = <<<'HTML'
<div class="np-aside-sticky"><section class="np-aside-box"><h3 class="np-aside-t">本文目录</h3><ul class="np-toc" id="npToc"><li class="np-toc-empty">正文里的二级标题会自动列在这里</li></ul></section>%s</div>
HTML;
    $arts = array();
    if (is_object($article)) {
        $arts = $zbp->GetArticleList(
            '*',
            array(array('=', 'log_CateID', (int) $article->CateID)),
            array('log_PostTime' => 'DESC'),
            8,
            null
        );
    }
    $li = array();
    $k = 0;
    $aside_li_tpl = <<<'HTML'
<li><a href="%s">%s</a></li>
HTML;
    foreach ($arts as $a) {
        if (is_object($article) && (int) $a->ID === (int) $article->ID) {
            continue;
        }
        $k++;
        $li[] = sprintf($aside_li_tpl, lightning_esc($a->Url), lightning_esc((string) $a->Title));
        if ($k >= 5) {
            break;
        }
    }
    $list_html = '';
    if ($li !== array()) {
        $aside_list_tpl = <<<'HTML'
<section class="np-aside-box"><h3 class="np-aside-t">同栏目文章</h3><ul class="np-aside-list">%s</ul></section>
HTML;
        $list_html = sprintf($aside_list_tpl, implode('', $li));
    }
    $aside_tpl = <<<'HTML'
<aside class="np-art-side">%s</aside>
HTML;

    return sprintf($aside_tpl, sprintf($aside_toc_tpl, $list_html));
}

/** 文章页：相关阅读（同分类、排除当前篇，最多 3 篇） */
function lightning_related_html($article)
{
    global $zbp;
    if (!is_object($article)) {
        return '';
    }
    $cate = (int) $article->CateID;
    $arts = $zbp->GetArticleList('*', array(array('=', 'log_CateID', $cate)), array('log_PostTime' => 'DESC'), 6, null);
    $cards = array();
    $n = 0;
    foreach ($arts as $a) {
        if ((int) $a->ID === (int) $article->ID) {
            continue;
        }
        $cards[] = lightning_card_html($a, true, 'content');
        $n++;
        if ($n >= 3) {
            break;
        }
    }
    if ($cards === array()) {
        return '';
    }
    $related_tpl = <<<'HTML'
<section class="np-sec np-related"><header class="np-block-head"><h2 class="np-block-title">相关阅读</h2><span class="np-block-sub">RELATED</span></header><div class="np-grid np-grid-3">%s</div></section>
HTML;

    return sprintf($related_tpl, implode('', $cards));
}

/** 站点根地址（优先真实访问域名，避免缓存成 localhost） */
function lightning_site_host()
{
    global $zbp;
    $own = trim((string) lightning_get('site_host'));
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
    $file = dirname(__FILE__) . '/' . ltrim(str_replace('\\', '/', $rel), '/');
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

/** 生成广告位 HTML：支持「手机端隐藏」与「移动端独立代码」两种窄屏策略 */
function lightning_ad_box($key, $cls = '')
{
    if (lightning_get($key . '_on') !== '1') {
        return '';
    }
    $desk = trim((string) lightning_get($key));
    // 手机端隐藏：加 np-ad-desk，窄屏（≤768px）CSS 会把这一块隐藏
    $moff = (lightning_get($key . '_moff') === '1');
    $ad_tpl = <<<'HTML'
<div class="%s">%s</div>
HTML;

    return sprintf($ad_tpl, trim(sprintf('np-ad %s%s', $cls, $moff ? ' np-ad-desk' : '')), $desk);
}

/** 页脚 LOGO 列表：解析成 [{img,name,url}]，跳过没图的空行 */
function lightning_foot_logo_rows()
{
    $rows = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) lightning_get('foot_logos')) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $p = explode('|', $line);
        $img = isset($p[0]) ? trim($p[0]) : '';
        $nm = isset($p[1]) ? trim($p[1]) : '';
        $lk = isset($p[2]) ? trim($p[2]) : '';
        if ($img === '' && $nm === '' && $lk === '') {
            continue;
        }
        $rows[] = array(
            'img' => $img,
            'name' => $nm,
            'url' => $lk,
        );
    }

    return $rows;
}

/** 页脚 LOGO 区：第一行是本站（大图 + 品牌文字），其余横排为友情站 LOGO */
function lightning_foot_logos_html()
{
    global $zbp;
    $rows = lightning_foot_logo_rows();
    $esc = function ($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    };
    if (!$rows) {
        return '';
    }
    $parts = array();
    $head = array_shift($rows);
    $brand = trim((string) $head['name']);
    $head_title = $brand !== '' ? $brand : $zbp->name;
    $head_link = $head['url'] !== '' ? $head['url'] : $zbp->host;
    $brand_tpl = <<<'HTML'
<span class="np-footer-name">%s</span>
HTML;
    $head_name = $brand !== '' ? sprintf($brand_tpl, $esc($brand)) : '';
    if ($head['img'] === '') {
        if ($brand !== '') {
            $text_tpl = <<<'HTML'
<a class="np-footer-logo" href="%s" title="%s">%s</a>
HTML;
            $parts[] = sprintf($text_tpl, $esc($head_link), $esc($head_title), $esc($brand));
        }
    } else {
        $head_tpl = <<<'HTML'
<a class="np-footer-logo" href="%s" title="%s"><img class="np-brand-img" src="%s" alt="%s" loading="lazy" />%s</a>
HTML;
        $parts[] = sprintf(
            $head_tpl,
            $esc($head_link),
            $esc($head_title),
            $esc(lightning_img_url($head['img'])),
            $esc($head_title),
            $head_name
        );
    }
    if ($rows) {
        $item_tpl = <<<'HTML'
<a class="np-foot-logo" href="%s" target="_blank" rel="noopener" title="%s"><img src="%s" alt="%s" loading="lazy" />%s</a>
HTML;
        $name_tpl = <<<'HTML'
<span class="np-foot-name">%s</span>
HTML;
        $items = array();
        foreach ($rows as $r) {
            $img = trim((string) $r['img']);
            if ($img === '') {
                continue;
            }
            $name = trim((string) $r['name']);
            $items[] = sprintf(
                $item_tpl,
                $esc($r['url'] !== '' ? $r['url'] : $zbp->host),
                $esc($name),
                $esc(lightning_img_url($img)),
                $esc($name),
                $name !== '' ? sprintf($name_tpl, $esc($name)) : ''
            );
        }
        if ($items) {
            $wrap_tpl = <<<'HTML'
<div class="np-foot-logos">%s</div>
HTML;
            $parts[] = sprintf($wrap_tpl, implode('', $items));
        }
    }

    return implode('', $parts);
}

/** 老配置迁移（幂等）：独立站点 LOGO / 品牌文字并入 LOGO 列表第一行 */
function lightning_logo_migrate()
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    $dirty = false;
    $img = trim((string) $cfg->foot_logo_img);
    if ($img !== '' && trim((string) $cfg->foot_logos) === '') {
        $cfg->foot_logos = $img . '||' . trim((string) $cfg->foot_link);
        $cfg->foot_logo_img = '';
        $cfg->foot_link = '';
        $dirty = true;
    }
    $txt = trim((string) $cfg->foot_logo_text);
    if ($txt !== '') {
        $lines = array();
        foreach (preg_split('/\r\n|\r|\n/', (string) $cfg->foot_logos) as $line) {
            $line = trim($line);
            if ($line !== '') {
                $lines[] = $line;
            }
        }
        if ($lines) {
            $p = explode('|', $lines[0]);
            $p[0] = isset($p[0]) ? trim($p[0]) : '';
            $p[1] = isset($p[1]) ? trim($p[1]) : '';
            $p[2] = isset($p[2]) ? trim($p[2]) : '';
            if ($p[1] === '') {
                $p[1] = $txt;
                $lines[0] = implode('|', $p);
                $cfg->foot_logos = implode("\n", $lines);
            }
        }
        $cfg->foot_logo_text = '';
        $dirty = true;
    }
    if ($dirty) {
        $zbp->SaveConfig('Lightning');
    }
}

/** 收集一行配置里引用的 img/custom 文件，返回 [相对路径 => 1] */
function lightning_logo_paths($raw)
{
    $set = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) $raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $p = explode('|', $line);
        $img = trim((string) $p[0]);
        if ($img !== '') {
            $set[$img] = 1;
        }
    }

    return $set;
}

/** 该文件是否还被主题配置里任意字段引用 */
function lightning_rel_in_use($rel)
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    foreach (lightning_defaults() as $k => $v) {
        $val = $cfg->$k;
        if (is_string($val) && $val !== '' && strpos($val, $rel) !== false) {
            return true;
        }
    }

    return false;
}

/** 保存 LOGO 列表后清理文件：删掉已移除的引用，以及上传后从未保存的孤儿 */
function lightning_logo_gc($oldRaw, $newRaw)
{
    global $zbp;
    $base = $zbp->usersdir . 'theme/' . $zbp->theme . '/';
    $dir = $base . 'img/custom';
    $old = lightning_logo_paths($oldRaw);
    $new = lightning_logo_paths($newRaw);
    foreach ($old as $rel => $one) {
        if (isset($new[$rel]) || lightning_rel_in_use($rel)) {
            continue;
        }
        if (strpos($rel, 'img/custom/') !== 0) {
            continue;
        }
        $abs = $base . $rel;
        if (is_file($abs)) {
            @unlink($abs);
        }
    }
    // 上传了但没点保存就被刷新的：文件名带 logo_new- 前缀，半小时前上传的才算孤儿
    if (is_dir($dir)) {
        $dh = @opendir($dir);
        if ($dh) {
            while (($f = readdir($dh)) !== false) {
                if ($f === '.' || $f === '..' || strpos($f, 'logo_new-') !== 0) {
                    continue;
                }
                $abs = $dir . '/' . $f;
                if (!is_file($abs) || time() - @filemtime($abs) < 86400) {
                    continue;
                }
                $rel = 'img/custom/' . $f;
                if (isset($new[$rel]) || lightning_rel_in_use($rel)) {
                    continue;
                }
                @unlink($abs);
            }
            closedir($dh);
        }
    }
}

/**
 * 模板重建钩子：固定内容注入为独立模板，编译期生成一次。
 *
 * 只放「完全由后台配置决定、不随访问变化」的内容——目前是友情链接（含图标）。
 * 页脚链接包含站点域名（lightning_site_host），换域名后需要重建才正确，
 * 因此仍保留在运行期注入，避免编译期固化。
 * 配置保存后由 main.php 触发 $zbp->BuildTemplate() 重建，前台刷新即生效。
 *
 * @param array $templates 模板名 => 未编译源码
 */
function lightning_build_fixed_templates(&$templates)
{
    $templates['lightning_fixed_friends'] = lightning_friend_html();
}

/** 把配置与各区块注入模板变量 */
function lightning_template_display(&$template, &$entryPage)
{
    global $zbp;
    lightning_logo_migrate();
    $img_keys = array('logo_img', 'favicon', 'hero_bg', 'foot_logo_img');
    foreach (lightning_defaults() as $k => $v) {
        // 标签云的 tags_* 配置由 np_tags_* 单独注入，这里跳过，避免空值覆盖模板标签
        if (strpos($k, 'tags_') === 0) {
            continue;
        }
        $val = lightning_get($k);
        if (in_array($k, $img_keys, true)) {
            $val = lightning_img_url($val);
        }
        $template->SetTags('np_' . $k, $val);
    }
    $template->SetTags('np_foot_logos_html', lightning_foot_logos_html());
    $template->SetTags('np_slider', lightning_slider_html());
    $template->SetTags('np_sub', lightning_sub_html());
    $template->SetTags('np_picks', lightning_picks_html());
    $template->SetTags('np_today', lightning_today_html());
    $template->SetTags('np_intro', lightning_intro_html());
    $template->SetTags('np_intro_index', lightning_intro_html('intro_on_index'));
    $template->SetTags('np_intro_cat', lightning_intro_html('intro_on_cat'));
    $template->SetTags('np_intro_single', lightning_intro_html('intro_on_single'));
    // 广告位：桌面/移动分流后的完整 HTML
    $template->SetTags('np_ad_head_box', lightning_ad_box('ad_head', 'np-ad-head'));
    $template->SetTags('np_ad_hero_box', lightning_ad_box('ad_hero', 'np-ad-wide'));
    $template->SetTags('np_ad_list_box', lightning_ad_box('ad_list', 'np-ad-wide'));
    $template->SetTags('np_ad_art_top_box', lightning_ad_box('ad_art_top', ''));
    $template->SetTags('np_ad_art_bottom_box', lightning_ad_box('ad_art_bottom', ''));
    $template->SetTags('np_ad_foot_box', lightning_ad_box('ad_foot', 'np-ad-foot'));
    $template->SetTags('np_hot', lightning_hot_html());
    $template->SetTags('np_cat_sections', lightning_cat_sections_html());
    $template->SetTags('np_ranks', lightning_rank_html());
    $template->SetTags('np_friends', lightning_friend_html());
    // 友链显示范围：all=全站每页 / index=仅首页
    $template->SetTags('np_friends_all', lightning_get('friend_scope') === 'all');
    // 悬浮组「去留言本」按钮（2.0.7）
    $template->SetTags('np_dock_chat', lightning_on('dock_chat') && lightning_guestbook_url() !== '');
    $template->SetTags('np_gb_url', lightning_guestbook_url());
    $template->SetTags('np_backtop_down', lightning_on('backtop_down'));
    $template->SetTags('np_footer_links', lightning_footer_links_html());
    $template->SetTags('np_footer_notice', lightning_footer_notice_html());
    $template->SetTags('np_footer_stat', trim((string) lightning_get('footer_stat')));
    // 版权文字：留空则自动输出「© 年份 站点名 保留所有权利」（主题包已含 ©，PHP 内不做拼接以避开 Intellisense 误报）
    $np_copy = trim((string) lightning_get('copyright'));
    if ($np_copy === '') {
        $np_copy = '© ' . date('Y') . ' ' . $zbp->name . ' 保留所有权利';
    }
    $template->SetTags('np_copyright', $np_copy);
    // 联系方式：纯文本输出，统一转义，避免粘贴的代码破坏页脚
    $template->SetTags('np_foot_contact', htmlspecialchars(trim((string) lightning_get('foot_contact')), ENT_QUOTES, 'UTF-8'));
    // 标签云入口：装好即用，不需要后台建页面
    $template->SetTags('lightning_tags_url', lightning_tags_url());
    $template->SetTags('np_tags_nav', lightning_on('tags_nav') && lightning_on('tags_on'));
}

/* ================= 标签云独立页面 =================
 * 访问 /tags.html（或 /tags、/tagcloud.html）直接出标签云，
 * 不依赖后台建页面、不依赖选模板、不额外加伪静态规则。
 * 依赖的只是 Z-Blog 通用伪静态：未命中的路径转发给 index.php。
 */

function lightning_tags_paths()
{
    return array('/tags.html', '/tags', '/tagcloud.html', '/tag-cloud.html', '/tags/index.html');
}

/** 当前请求路径：去掉站点子目录，统一成 /xxx 形式 */
function lightning_tags_clean_path()
{
    $path = parse_url(isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    $path = '/' . ltrim((string) $path, '/');
    $base = rtrim((string) parse_url(lightning_site_host(), PHP_URL_PATH), '/');
    if ($base !== '' && strpos($path, $base . '/') === 0) {
        $path = substr($path, strlen($base));
    }
    return $path === '' ? '/' : $path;
}

/** 标签云地址（可带 p / q / s 参数） */
function lightning_tags_url($args = array())
{
    $base = lightning_site_host() . 'tags.html';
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
function lightning_tags_payload()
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

    $min = (int) lightning_get('tags_min');
    if ($min < 1) {
        $min = 1;
    }
    $title = trim((string) lightning_get('tags_title'));
    if ($title === '') {
        $title = '标签云';
    }
    $desc = trim((string) lightning_get('tags_desc'));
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
    $list_html = array();
    $chip_tpl = <<<'HTML'
<a class="np-chip" href="%s" title="%s · %d 篇">%s<span class="np-chip-n">%d</span></a>
HTML;
    foreach ($list as $t) {
        $n = (int) $t->Count;
        $list_html[] = sprintf($chip_tpl, $esc($t->Url), $esc($t->Name), $n, $esc($t->Name), $n);
    }

    /* 热门标签云：只有没搜索时才出，取前 120 个，按排名分 5 档字号 */
    $cloud_html = array();
    if ($q === '') {
        $hot = $zbp->GetTagList('*', array(array('>=', 'tag_Count', $min)), array('tag_Count' => 'DESC'), array(0, 120), null);
        $cloud_tpl = <<<'HTML'
<a class="np-cloud-a np-w%d" href="%s" title="%s · %d 篇">%s</a>
HTML;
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
            $cloud_html[] = sprintf($cloud_tpl, $w, $esc($t->Url), $esc($t->Name), (int) $t->Count, $esc($t->Name));
            $i++;
        }
    }

    /* 分页条 */
    $pager_html = '';
    if ($page_all > 1) {
        $pg_prev_tpl = <<<'HTML'
<a class="np-pg-btn" href="%s">上一页</a>
HTML;
        $pg_next_tpl = <<<'HTML'
<a class="np-pg-btn" href="%s">下一页</a>
HTML;
        $pg_num_tpl = <<<'HTML'
<a class="np-pg-btn" href="%s">%d</a>
HTML;
        $pg_now_tpl = <<<'HTML'
<span class="np-pg-now">%d</span>
HTML;
        $pg_dot_tpl = <<<'HTML'
<span class="np-pg-dot">…</span>
HTML;
        $pager_rows = array();
        $span = 4;
        $start = max(1, $page - $span);
        $end = min($page_all, $page + $span);
        if ($page > 1) {
            $pager_rows[] = sprintf($pg_prev_tpl, $esc(lightning_tags_url(array('p' => $page - 1, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))));
        }
        if ($start > 1) {
            $pager_rows[] = sprintf($pg_num_tpl, $esc(lightning_tags_url(array('q' => $q, 's' => $sort === 'hot' ? '' : $sort))), 1);
            if ($start > 2) {
                $pager_rows[] = $pg_dot_tpl;
            }
        }
        for ($i = $start; $i <= $end; $i++) {
            if ($i === $page) {
                $pager_rows[] = sprintf($pg_now_tpl, $i);
            } else {
                $pager_rows[] = sprintf($pg_num_tpl, $esc(lightning_tags_url(array('p' => $i, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))), $i);
            }
        }
        if ($end < $page_all) {
            if ($end < $page_all - 1) {
                $pager_rows[] = $pg_dot_tpl;
            }
            $pager_rows[] = sprintf($pg_num_tpl, $esc(lightning_tags_url(array('p' => $page_all, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))), $page_all);
        }
        if ($page < $page_all) {
            $pager_rows[] = sprintf($pg_next_tpl, $esc(lightning_tags_url(array('p' => $page + 1, 'q' => $q, 's' => $sort === 'hot' ? '' : $sort))));
        }
        $pager_tpl = <<<'HTML'
<nav class="np-pagebar np-tags-pager" aria-label="标签分页">%s</nav>
HTML;
        $pager_html = sprintf($pager_tpl, implode('', $pager_rows));
    }

    /* 统计行 */
    $stat = sprintf('共 %d 个标签', $total);
    if ($min > 1) {
        $stat = sprintf('%s（仅列出被 %d 篇以上文章使用的）', $stat, $min);
    }
    if ($q !== '') {
        $stat = sprintf('「%s」匹配到 %d 个标签', $q, $total);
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
        'url'          => lightning_tags_url(),
        'list'         => implode('', $list_html),
        'cloud'        => implode('', $cloud_html),
        'pager'        => $pager_html,
        'sub'          => $q !== '' ? 'SEARCH' : ($sort === 'name' ? 'A-Z' : 'ALL'),
        'canonical'    => lightning_tags_url($page > 1 ? array('p' => $page) : array()),
        'sort_hot'     => lightning_tags_url(array('q' => $q)),
        'sort_name'    => lightning_tags_url(array('q' => $q, 's' => 'name')),
    );
}

/* ---------------- 标签库清理 ---------------- */

/** 标签名里常见的乱码字符池（GBK/UTF-8 错位解码产物） */
function lightning_tags_noise_pool()
{
    return array('銆', '锛', '鏂', '鐨', '鍗', '閬', '冨', '鑰', '枃', '鐗', '婕', '斿', '笁', '鏄', '熷', '涓', '夋', '槦', '鍫', '鈥', '鐢', '靛', '彜', '氱', '墿', '棣', '楀', '潃', '憳', '鑺', '傜', '洰', '鍖', '椾', '鍙', '戠', '幇', '淇', '濇', '姢', '闊', '充', '箰', '勫', '闃', '囩', '鑻', '鐣', '闀', '屽', '屾', '屼', '屩', '囧', '囪', '囬', '囷', '囹', '寲', '鎬', '鏈', '鏃', '鍜', '鍚', '鑳', '鍏', '鍏', '閮', '闀', '鍦', '鍐', '鍙', '鐭', '鐮', '鎴', '鐐', '鑸', '鑹', '鏉', '鏋', '瑗', '钘', '鎶', '鎯', '獲', '銇', '锜', '缁', '绮', '缇', '缂', '缃', '缄', '缑', '缒', '缙', '缚', '缛', '缜', '缝', '缞', '缟', '勬', '垜', '粬', '絾', '捣', '娓', '垶', '歌', '鍏', '鏂', '鍙', '璇', '鎴', '鎬', '鐭', '鐨');
}

/** 名称中至少两个乱码字符，或整名由乱码字符拼成，判为疑似乱码标签 */
function lightning_tags_is_noise($name)
{
    $pool = lightning_tags_noise_pool();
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
function lightning_tags_audit()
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
        if (lightning_tags_is_noise($name)) {
            $r['garbled']++;
            if (count($r['sample_garbled']) < 12) {
                $r['sample_garbled'][] = $name . '（' . $c . ' 篇）';
            }
        }
    }
    return $r;
}

/** 分批删除匹配的标签，返回本批删除数与剩余匹配数 */
function lightning_tags_clean_batch($modes, $limit = 300)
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
        if (in_array('garbled', $modes, true) && lightning_tags_is_noise((string) $row['tag_Name'])) {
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
function lightning_gb_palette()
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

/** 昵称首字牌头像 HTML（同一请求内按 昵称|seed|尺寸 复用） */
function lightning_gb_avatar_html($name, $seed = 0, $size = '')
{
    static $memo = array();
    $name = trim((string) $name);
    $ckey = $name . '|' . $seed . '|' . $size;
    if (isset($memo[$ckey])) {
        return $memo[$ckey];
    }
    $initial = $name === '' ? '客' : mb_substr($name, 0, 1, 'UTF-8');
    $initial = strtoupper($initial);
    $pal = lightning_gb_palette();
    $i = (int) (abs(crc32($name . '|' . $seed)) % count($pal));
    $c = $pal[$i];
    $cls = 'np-gb-avatar' . ($size === 'sm' ? ' np-gb-avatar-sm' : '');
    $avatar_tpl = <<<'HTML'
<span class="%s" style="background:linear-gradient(135deg,%s,%s)" aria-hidden="true">%s</span>
HTML;

    return $memo[$ckey] = sprintf($avatar_tpl, $cls, $c[0], $c[1], htmlspecialchars($initial, ENT_QUOTES, 'UTF-8'));
}

/** 相对时间：刚刚 / N 分钟前 / N 小时前 / N 天前 / 年月日 */
function lightning_gb_ago($ts)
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
function lightning_gb_comment_guard(&$cmt)
{
    global $zbp;
    if (!lightning_on('gb_no_external')) {
        return;
    }
    $text = (string) $cmt->Content;
    if ($text === '') {
        return;
    }
    $host = strtolower((string) parse_url(lightning_site_host(), PHP_URL_HOST));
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
function lightning_gb_linkify($text)
{
    $text = (string) $text;
    if (stripos($text, 'http') === false && strpos($text, '.html') === false) {
        return $text;
    }
    $host = strtolower((string) parse_url(lightning_site_host(), PHP_URL_HOST));
    $base = rtrim((string) parse_url(lightning_site_host(), PHP_URL_PATH), '/');

    // 1) 带本站域名的绝对链接
    if ($host !== '') {
        $text = preg_replace_callback(
            '~https?://' . preg_quote($host, '~') . '([^\s<>"\']*)~i',
            function ($m) {
                $path = $m[1] === '' ? '/' : $m[1];
                $url = htmlspecialchars($path, ENT_QUOTES, 'UTF-8');
                $gb_link_tpl = <<<'HTML'
<a class="np-gb-link" href="%s">%s</a>
HTML;

                return sprintf($gb_link_tpl, $url, htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8'));
            },
            $text
        );
    }

    // 2) 站内相对链接（/123.html、/post/123.html、/category-8.html、/tags.html）
    $text = preg_replace_callback(
        '~(?<![\w/">])(/(?:post/)?[0-9]{1,12}\.html|/(?:category|tags|tagcloud)[-a-z0-9_/]*\.html)~i',
        function ($m) use ($base) {
            $url = htmlspecialchars($base . $m[1], ENT_QUOTES, 'UTF-8');
            $gb_link_tpl = <<<'HTML'
<a class="np-gb-link" href="%s">%s</a>
HTML;

            return sprintf($gb_link_tpl, $url, htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8'));
        },
        $text
    );
    return $text;
}

function lightning_gb_wall($article)
{
    global $zbp;
    $per = (int) lightning_get('gb_per');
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

    $nick_mode = (string) lightning_get('gb_nick_mode');
    $nick_def = trim((string) lightning_get('gb_nick_default'));
    if ($nick_def === '') {
        $nick_def = '路过的朋友';
    }
    $avatar = (string) lightning_get('gb_avatar');
    $like_on = lightning_on('gb_like');
    $max = (int) lightning_get('gb_max');
    $max = $max < 20 ? 500 : $max;

    $avatar_html = function ($c, $name, $size) use ($avatar) {
        if ($avatar === 'builtin') {
            $avatar_builtin_tpl = <<<'HTML'
<span class="np-gb-avatar np-gb-avatar-img%s" aria-hidden="true">✎</span>
HTML;

            return sprintf($avatar_builtin_tpl, $size === 'sm' ? ' np-gb-avatar-sm' : '');
        }
        return lightning_gb_avatar_html($name, 0, $size === 'sm' ? 'sm' : '');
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
    $gb_empty_tpl = <<<'HTML'
<div class="np-gb-empty"><div class="np-gb-empty-ico">☕</div><p class="np-gb-empty-t">还没有人留言，来占个沙发</p><p class="np-gb-empty-s">说说你的想法、建议，或者只是打个招呼。</p><a class="np-btn-primary" href="#gbform">我要留言</a></div>
HTML;
    $gb_card_tpl = <<<'HTML'
<article class="np-gb-card" id="gb%d"><header class="np-gb-head">%s<div class="np-gb-who"><b>%s</b><span>%s</span></div><span class="np-gb-no">#%d</span></header><div class="np-gb-body">%s</div>%s<footer class="np-gb-foot">%s</footer></article>
HTML;
    $gb_replies_tpl = <<<'HTML'
<div class="np-gb-replies">%s</div>
HTML;
    $gb_reply_tpl = <<<'HTML'
<div class="np-gb-reply" id="gb%d"><header class="np-gb-reply-head">%s<b>%s</b><span class="np-gb-reply-tag">回复</span><span class="np-gb-reply-time">%s</span></header><div class="np-gb-reply-body">%s</div></div>
HTML;
    $gb_reply_btn_tpl = <<<'HTML'
<button type="button" class="np-gb-act np-gb-reply-btn" data-id="%d" data-name="%s" aria-label="回复这条留言"><span class="np-gb-act-ico">↩</span>回复</button>
HTML;
    $gb_like_btn_tpl = <<<'HTML'
<button type="button" class="np-gb-like" data-id="%d" aria-label="点赞"><span class="np-gb-like-ico">♥</span><span class="np-gb-like-num">0</span></button>
HTML;
    if (!$list) {
        $html = $gb_empty_tpl;
    } else {
        $cards = array();
        $i = 0;
        foreach ($list as $c) {
            $name = $name_of($c);
            $name_html = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            $no = $top_total - (($page - 1) * $per) - $i;
            $reply_html = '';
            if (!empty($kids[(int) $c->ID])) {
                $reply_rows = array();
                foreach ($kids[(int) $c->ID] as $r) {
                    $rn = $name_of($r);
                    $rnh = htmlspecialchars($rn, ENT_QUOTES, 'UTF-8');
                    $reply_rows[] = sprintf(
                        $gb_reply_tpl,
                        (int) $r->ID,
                        $avatar_html($r, $rn, 'sm'),
                        $rnh,
                        lightning_gb_ago($r->PostTime),
                        lightning_gb_linkify($r->Content)
                    );
                }
                $reply_html = sprintf($gb_replies_tpl, implode('', $reply_rows));
            }
            $foot_rows = array(sprintf($gb_reply_btn_tpl, (int) $c->ID, $name_html));
            if ($like_on) {
                $foot_rows[] = sprintf($gb_like_btn_tpl, (int) $c->ID);
            }
            $foot_html = implode('', $foot_rows);
            $cards[] = sprintf(
                $gb_card_tpl,
                (int) $c->ID,
                $avatar_html($c, $name, 'lg'),
                $name_html,
                lightning_gb_ago($c->PostTime),
                $no,
                lightning_gb_linkify($c->Content),
                $reply_html,
                $foot_html
            );
            $i++;
        }
        $gb_grid_tpl = <<<'HTML'
<div class="np-gb-grid">%s</div>
HTML;
        $html_parts = array(sprintf($gb_grid_tpl, implode('', $cards)));

        if ($pages > 1) {
            $base = $article->Url;
            $qs = strpos($base, '?') === false ? '?' : '&';
            $url = function ($p) use ($base, $qs) {
                return $p <= 1 ? $base : $base . $qs . 'np_gbpage=' . $p;
            };
            $gb_pg_prev_tpl = <<<'HTML'
<a class="np-pg-btn" href="%s">上一页</a>
HTML;
            $gb_pg_next_tpl = <<<'HTML'
<a class="np-pg-btn" href="%s">下一页</a>
HTML;
            $gb_pg_num_tpl = <<<'HTML'
<a class="np-pg-num" href="%s">%d</a>
HTML;
            $gb_pg_now_tpl = <<<'HTML'
<span class="np-pg-now">%d</span>
HTML;
            $pager_rows = array();
            $start = max(1, $page - 3);
            $end = min($pages, $start + 6);
            if ($page > 1) {
                $pager_rows[] = sprintf($gb_pg_prev_tpl, htmlspecialchars($url($page - 1), ENT_QUOTES, 'UTF-8'));
            }
            for ($p = $start; $p <= $end; $p++) {
                if ($p === $page) {
                    $pager_rows[] = sprintf($gb_pg_now_tpl, $p);
                } else {
                    $pager_rows[] = sprintf($gb_pg_num_tpl, htmlspecialchars($url($p), ENT_QUOTES, 'UTF-8'), $p);
                }
            }
            if ($page < $pages) {
                $pager_rows[] = sprintf($gb_pg_next_tpl, htmlspecialchars($url($page + 1), ENT_QUOTES, 'UTF-8'));
            }
            $gb_pager_tpl = <<<'HTML'
<nav class="np-pagebar np-gb-pager" aria-label="留言分页">%s</nav>
HTML;
            $html_parts[] = sprintf($gb_pager_tpl, implode('', $pager_rows));
        }
        $html = implode('', $html_parts);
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
        'mail_mode' => (string) lightning_get('gb_mail_mode'),
        'like_on' => $like_on,
        'avatar' => $avatar,
        'verify_off' => (lightning_get('gb_verify') === 'off'),
    );
}

/** 留言须知：后台留空则给一份通用文案 */
function lightning_gb_notice_html()
{
    $txt = trim((string) lightning_get('gb_notice'));
    if ($txt === '') {
        $txt = "1. 请文明留言，广告、政治敏感与人身攻击会被删除。\n2. 留言审核通过后才会显示，通常几小时内处理。\n3. 邮箱不会公开，只用于必要时回信。";
        if (lightning_on('gb_no_external')) {
            $txt = sprintf("%s\n4. 只允许站内链接（本站地址或 /123.html 这类路径），外链会被拦截。", $txt);
        }
    }
    $lines = preg_split('/\r\n|\r|\n/', $txt);
    $rows = array();
    $notice_p_tpl = <<<'HTML'
<p>%s</p>
HTML;
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $rows[] = sprintf($notice_p_tpl, htmlspecialchars($line, ENT_QUOTES, 'UTF-8'));
    }

    return implode('', $rows);
}

/** 命中标签云路径时直接渲染，不再走 Z-Blog 默认路由 */
function lightning_tags_route()
{
    if (PHP_SAPI === 'cli' || empty($_SERVER['REQUEST_URI'])) {
        return;
    }
    if (!in_array(lightning_tags_clean_path(), lightning_tags_paths(), true)) {
        return;
    }
    global $zbp;
    if (!lightning_on('tags_on')) {
        return;
    }

    $d = lightning_tags_payload();
    $zbp->title = $d['title'];

    $template = &$zbp->GetTemplate();
    $template->SetTags('type', 'tags');
    $template->SetTags('title', $d['title']);
    $template->SetTags('page', $d['page']);
    $template->SetTags('np_tags_title', htmlspecialchars($d['title'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_desc', htmlspecialchars($d['desc'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_stat', htmlspecialchars($d['stat'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('np_tags_q', htmlspecialchars($d['q'], ENT_QUOTES, 'UTF-8'));
    $template->SetTags('lightning_tags_url', $d['url']);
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
    lightning_css_guard();
    Add_Filter_Plugin('Filter_Plugin_ViewList_Core', 'lightning_viewlist_core');
    Add_Filter_Plugin('Filter_Plugin_Template_Display', 'lightning_template_display');
    Add_Filter_Plugin('Filter_Plugin_Admin_ThemeMng_SubMenu', 'lightning_theme_submenu');
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'lightning_admin_topmenu');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_tags_route');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_template_guard');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_stat_guard');
    Add_Filter_Plugin('Filter_Plugin_ViewPost_Template', 'lightning_page_template_guard');
    Add_Filter_Plugin('Filter_Plugin_PostComment_Core', 'lightning_gb_comment_guard');
    Add_Filter_Plugin('Filter_Plugin_Cmd_Begin', 'lightning_gb_verify_bypass');
    Add_Filter_Plugin('Filter_Plugin_Post_Prev', 'lightning_post_prev');
    Add_Filter_Plugin('Filter_Plugin_Post_Next', 'lightning_post_next');
    Add_Filter_Plugin('Filter_Plugin_PostArticle_Core', 'lightning_auto_intro');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_config_heal');
    Add_Filter_Plugin('Filter_Plugin_Admin_Begin', 'lightning_config_heal');
    /* 固定内容在建模板时注入一次，前台不再每次重算（配置改动由保存处触发重建） */
    Add_Filter_Plugin('Filter_Plugin_Zbp_BuildTemplate', 'lightning_build_fixed_templates');
    /* 评论验证接管：只在提交评论的请求里注册，登录验证码不受影响 */
    $np_cmt_act = isset($_GET['act']) ? (string) $_GET['act'] : '';
    if ($np_cmt_act === '' && isset($zbp->action)) {
        $np_cmt_act = (string) $zbp->action;
    }
    if ($np_cmt_act === 'cmt' && (string) lightning_get('cmt_verify') !== 'core') {
        Add_Filter_Plugin('Filter_Plugin_Zbp_CheckValidCode', 'lightning_check_captcha');
    }
}

/**
 * 配置自愈：新版新增的配置项若库里还没有，按默认值补写一次。
 * 避免「后台显示开启、一保存却变关闭」——开关的默认值和实际存值必须一致。
 */
function lightning_config_heal()
{
    global $zbp;
    $cfg = $zbp->Config('Lightning');
    $def = lightning_defaults();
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
function lightning_gb_verify_token($logid)
{
    global $zbp;
    return md5('np_gb_verify|' . $zbp->guid . '|' . (int) $logid);
}

function lightning_gb_verify_bypass()
{
    global $zbp;
    if (lightning_get('gb_verify') !== 'off') {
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
    if ($logid <= 0 || !hash_equals(lightning_gb_verify_token($logid), $token)) {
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
function lightning_cmt_token()
{
    global $zbp;
    $ts = time();
    $sig = substr(hash_hmac('sha256', $ts . '|' . GetGuestIP() . '|cmt', (string) $zbp->guid . '|np'), 0, 24);
    return $ts . '-' . $sig;
}

/** 校验口令：30 分钟内有效、至少 1 秒后提交、签名对得上 */
function lightning_cmt_token_ok($code)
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
function lightning_cmt_rate_ok()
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
function lightning_check_captcha($code, $id = '', $timecompare = 'hour')
{
    global $zbp;
    if ((string) $id !== 'cmt') {
        return false;
    }
    $mode = (string) lightning_get('cmt_verify');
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
    if (!lightning_cmt_token_ok($code)) {
        return false;
    }
    return lightning_cmt_rate_ok();
}

/** 留言本地址：优先取后台填写，其次自动找模板为 guestbook 的页面 */
function lightning_guestbook_url()
{
    global $zbp;
    $u = trim((string) lightning_get('dock_chat_url'));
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
function lightning_css_guard()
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
function lightning_page_template_guard($template)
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
function lightning_stat_guard()
{
    global $zbp;

    $real_art = lightning_db_count('Post', array(array('=', 'log_Type', 0), array('=', 'log_IsTop', 0), array('=', 'log_Status', 0)));
    $real_cmt = lightning_db_count('Comment', array(array('=', 'comm_IsChecking', 0)));

    if ((int) $zbp->cache->normal_article_nums === $real_art && (int) $zbp->cache->all_comment_nums === $real_cmt) {
        return;
    }

    $zbp->cache->normal_article_nums = $real_art;
    $zbp->cache->all_article_nums = lightning_db_count('Post', array(array('=', 'log_Type', 0)));
    $zbp->cache->all_page_nums = lightning_db_count('Post', array(array('=', 'log_Type', 1)));
    $zbp->cache->all_comment_nums = $real_cmt;
    $zbp->cache->check_comment_nums = lightning_db_count('Comment', array(array('=', 'comm_IsChecking', 1)));
    $zbp->cache->all_member_nums = lightning_db_count('Member', null);
    $zbp->SaveCache();

    lightning_stat_repair_relations();
}

/** 重算分类 / 标签 / 每篇文章的评论数（只在统计兜底被触发时跑） */
function lightning_stat_repair_relations()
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
function lightning_db_count($table, $where)
{
    global $zbp;
    $sql = $zbp->db->sql->Count($zbp->table[$table], array(array('COUNT', '*', 'num')), $where);
    $r = $zbp->db->Query($sql);
    return (int) GetValueInArrayByCurrent($r, 'num');
}

/** 后台顶栏加「闪电主题设置」按钮（1.5.8 由左侧菜单移到顶栏） */
function lightning_admin_topmenu(&$topmenus)
{
    global $zbp;
    $theme = isset($zbp->option['ZC_BLOG_THEME']) ? $zbp->option['ZC_BLOG_THEME'] : $zbp->theme;
    $url = $zbp->host . 'zb_users/theme/' . $theme . '/main.php';
    $topmenus[] = MakeTopMenu('ThemeMng', '闪电主题设置', $url, '_self', 'topmenuLightning', 'icon-gear-fill');
}

/** 后台主题管理页加一个「主题设置」子入口 */
function lightning_theme_submenu()
{
    global $zbp;
    $theme = isset($zbp->option['ZC_BLOG_THEME']) ? $zbp->option['ZC_BLOG_THEME'] : $zbp->theme;
    $url = $zbp->host . 'zb_users/theme/' . $theme . '/main.php';
    $submenu_tpl = <<<'HTML'
<a href="%s">闪电主题设置</a>
HTML;
    echo sprintf($submenu_tpl, htmlspecialchars($url, ENT_QUOTES, 'UTF-8'));
}

/**
 * 上下篇：同一秒发布的文章按 ID 续接，避免 log_PostTime 严格比较断链。
 * 方向由设置 art_nav_dir 决定：
 *   time（默认，主流）= 上一篇更早、下一篇更新；
 *   list            = 上一篇更新、下一篇更早（与首页从左到右的阅读顺序一致）。
 */
function lightning_post_adjacent($post, $dir)
{
    global $zbp;
    static $cache = array();
    $mode = lightning_get('art_nav_dir') === 'list' ? 'list' : 'time';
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
function lightning_template_guard()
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
function lightning_cache_stat($dir)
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
function lightning_cache_clear($dir)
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
function lightning_cache_dir($type)
{
    global $zbp;
    if ($type === 'cover') {
        return $zbp->usersdir . 'cache/lightning_cover/';
    }
    if ($type === 'thumb') {
        return $zbp->usersdir . 'cache/lightning_thumb/';
    }
    return $zbp->usersdir . 'cache/compiled/';
}

/** 清图片缓存（封面 + 缩略图），换图、改版式后用 */
function lightning_cache_clear_images()
{
    return lightning_cache_clear(lightning_cache_dir('cover')) + lightning_cache_clear(lightning_cache_dir('thumb'));
}

function lightning_post_prev($post)
{
    return lightning_post_adjacent($post, 'prev');
}

function lightning_post_next($post)
{
    return lightning_post_adjacent($post, 'next');
}

function UninstallPlugin_Lightning()
{
    return;
}

<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · common
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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
    $t = preg_replace('/<(script|style)\b[^>]*>(?:[^<]|<(?!\/\1))*<\/\1>/is', ' ', (string) $html);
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
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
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

/** nowdoc 模板填充：把 {key} 换成对应值，替代点号拼接 */
function lightning_mold($tpl, $data)
{
    $map = array();
    foreach ($data as $k => $v) {
        $map['{' . $k . '}'] = (string) $v;
    }
    return strtr($tpl, $map);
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

/** 单表计数 */
function lightning_db_count($table, $where)
{
    global $zbp;
    $sql = $zbp->db->sql->Count($zbp->table[$table], array(array('COUNT', '*', 'num')), $where);
    $r = $zbp->db->Query($sql);
    return (int) GetValueInArrayByCurrent($r, 'num');
}

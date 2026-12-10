<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · home
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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

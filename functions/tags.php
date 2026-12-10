<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · tags
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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

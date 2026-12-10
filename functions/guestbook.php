<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · guestbook
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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

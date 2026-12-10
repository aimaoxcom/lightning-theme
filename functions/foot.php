<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · foot
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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
        if ((string) $pg->Template === 'guestbook') {
            $gb = $pg->Url;
            break;
        }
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

<?php

/**
 * Lightning 后台设置 · 数据准备
 * 只准备数组数据（不含 HTML），由 template/admin-settings.php 模板统一输出。
 */

if (!defined('ZBP_PATH')) {
    exit;
}

/** 字符串安全输出（模板内调用） */
function lightning_h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** 取值：配置优先，其次默认值 */
function lightning_v($cfg, $def, $k)
{
    if (isset($cfg->$k) && $cfg->$k !== '') {
        return (string) $cfg->$k;
    }
    return isset($def[$k]) ? (string) $def[$k] : '';
}

/** 多行文本按行拆开 */
function lightning_admin_split_lines($raw)
{
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) $raw) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out[] = $line;
        }
    }
    return $out;
}

/** 后台图片预览地址：相对路径 / upload / 主题内文件都能预览 */
function lightning_admin_prev_url($p, $theme_url)
{
    $p = trim((string) $p);
    if ($p === '') {
        return '';
    }
    if (strpos($p, '//') === 0) {
        return 'http:' . $p;
    }
    if (strpos($p, 'http') === 0) {
        return $p;
    }
    if (strpos($p, '/zb_users/') === 0 || strpos($p, 'zb_users/') === 0) {
        return lightning_site_host() . ltrim($p, '/');
    }
    return $theme_url . ltrim(lightning_webp_swap($p), '/');
}

/** 编辑行：友情链接 / 页脚链接 / 页脚 LOGO / 幻灯 / 栏目区块 / 大卡 / 手选网址 */
function lightning_admin_rows($cfg)
{
    $rows = array();

    $rows['friend'] = array();
    foreach (lightning_admin_split_lines(lightning_get('friend_links')) as $line) {
        $p = explode('|', $line, 2);
        $rows['friend'][] = array('name' => $p[0], 'link' => isset($p[1]) ? $p[1] : '');
    }
    if (empty($rows['friend'])) {
        $rows['friend'][] = array('name' => '', 'link' => '');
    }

    $rows['foot'] = array();
    foreach (lightning_admin_split_lines(lightning_get('footer_links')) as $line) {
        $p = explode('|', $line, 2);
        $rows['foot'][] = array('name' => $p[0], 'url' => isset($p[1]) ? $p[1] : '');
    }
    if (empty($rows['foot'])) {
        $rows['foot'] = array(
            array('name' => '关于我们', 'url' => ''),
            array('name' => '联系我们', 'url' => ''),
            array('name' => '免责声明', 'url' => ''),
            array('name' => '网站地图', 'url' => ''),
        );
    }

    $rows['logo'] = array();
    foreach (lightning_admin_split_lines(lightning_get('foot_logos')) as $line) {
        $p = array_pad(explode('|', $line), 3, '');
        $rows['logo'][] = array('img' => $p[0], 'name' => $p[1], 'url' => $p[2]);
    }

    $rows['slider'] = array();
    foreach (lightning_admin_split_lines(lightning_get('slider_images')) as $line) {
        $p = array_pad(explode('|', $line), 3, '');
        $rows['slider'][] = array('path' => $p[0], 'title' => $p[1], 'link' => $p[2]);
    }

    $rows['lead'] = array();
    foreach (lightning_admin_split_lines(lightning_get('lead_custom')) as $line) {
        $p = array_pad(explode('|', $line), 5, '');
        $rows['lead'][] = array(
            'zone' => trim($p[0]),
            'aid' => (int) trim($p[1]),
            'cover' => trim($p[2]),
            'title' => trim($p[3]),
            'url' => trim($p[4]),
        );
    }

    $rows['cat'] = array();
    $cat_raw = trim((string) lightning_get('cat_list'));
    if ($cat_raw !== '-' && $cat_raw !== '') {
        foreach (lightning_admin_split_lines($cat_raw) as $line) {
            $p = array_pad(explode('|', $line, 2), 2, '');
            $rows['cat'][] = array('id' => (int) trim($p[0]), 'title' => trim($p[1]));
        }
    }

    $rows['today'] = lightning_admin_split_lines(lightning_get('today_urls'));
    if (empty($rows['today'])) {
        $rows['today'] = array('');
    }
    $rows['pick'] = lightning_admin_split_lines(lightning_get('picks_urls'));
    if (empty($rows['pick'])) {
        $rows['pick'] = array('');
    }
    $rows['hot'] = lightning_admin_split_lines(lightning_get('hot_list_urls'));
    if (empty($rows['hot'])) {
        $rows['hot'] = array('');
    }

    return $rows;
}

/** 联想选项 */
function lightning_admin_opts(&$zbp, $theme_url)
{
    $opts = array();

    $opts['cate'] = array();
    foreach ($zbp->categorys as $c) {
        if ((int) $c->ID <= 0) {
            continue;
        }
        $opts['cate'][(int) $c->ID] = (string) $c->Name . '（' . (int) $c->Count . ' 篇）';
    }

    $opts['lead_zone'] = array('home' => '最新更新');
    foreach ($zbp->categorys as $c) {
        if ((int) $c->ID > 0) {
            $opts['lead_zone']['c' . (int) $c->ID] = '栏目：' . (string) $c->Name;
        }
    }

    $opts['submit'] = array(
        array('n' => '百度搜索资源平台', 'u' => 'https://ziyuan.baidu.com/', 'd' => '提交 sitemap、抓取诊断、普通收录'),
        array('n' => '百度 sitemap 提交', 'u' => 'https://ziyuan.baidu.com/sitemap/index', 'd' => '直接提交 sitemap 地址'),
        array('n' => '必应 Webmaster', 'u' => 'https://www.bing.com/webmasters/sitemaps', 'd' => '提交 sitemap'),
        array('n' => 'Google Search Console', 'u' => 'https://search.google.com/search-console/sitemaps', 'd' => '提交 sitemap'),
        array('n' => '搜狗站长平台', 'u' => 'https://zhanzhang.sogou.com/', 'd' => '提交 sitemap / 验证站点'),
        array('n' => '360 站长平台', 'u' => 'https://zhanzhang.so.com/', 'd' => '提交 sitemap / 验证站点'),
        array('n' => '神马站长平台', 'u' => 'https://zhanzhang.sm.cn/', 'd' => '移动端收录提交'),
        array('n' => 'Yandex Webmaster', 'u' => 'https://webmaster.yandex.com/', 'd' => '提交 sitemap'),
    );

    $opts['verify'] = array(
        array('name' => 'np_verify_baidu', 'label' => '百度验证码', 'help' => '① 打开 ziyuan.baidu.com 用百度账号登录 → ② 用户中心 → 站点管理 → 添加网站，填完整网址（要带 http:// 或 https://）→ ③ 验证方式选「HTML 标签验证」→ ④ 弹窗里会给出 content 值（形如 codeva-xxxxxx），复制引号中间那一串 → ⑤ 粘到上面，保存设置，回百度点「完成验证」。'),
        array('name' => 'np_verify_google', 'label' => 'Google 验证码', 'help' => '① 打开 search.google.com/search-console 登录 Google 账号 → ② 添加资源时选「网址前缀」，不要选「网域」（网域验证要改 DNS 记录，主题帮不上）→ ③ 输入完整网址 → ④ 验证方式展开「HTML 标记」，复制 content 值（一长串字母数字）→ ⑤ 粘到上面，保存设置，回 Search Console 点「验证」。'),
        array('name' => 'np_verify_bing', 'label' => 'Bing 验证码', 'help' => '① 打开 bing.com/webmasters 登录（微软账号或 Google 账号都行）→ ② 添加站点，填完整网址 → ③ 验证方式选「HTML Meta 标记」，复制 content 值（形如 msvalidate.01 后面那串 32 位字符）→ ④ 粘到上面，保存设置，回 Bing 点「验证」。如果站点已经在 Google Search Console 验证过，Bing 支持一键导入，可以连验证带站点一起搬过来，省掉这步。'),
        array('name' => 'np_verify_sogou', 'label' => '搜狗验证码', 'help' => '① 打开 zhanzhang.sogou.com 登录（QQ / 微信 / 邮箱都行）→ ② 网站管理 → 添加网站，填完整网址 → ③ 验证方式选「HTML 标签」，复制 content 值 → ④ 粘到上面，保存设置，回搜狗点「验证」。搜狗对原创内容权重给得比较足，值得花两分钟验一下。'),
        array('name' => 'np_verify_360', 'label' => '360 验证码', 'help' => '① 打开 zhanzhang.so.com 登录 → ② 站点管理 → 添加站点，填完整网址 → ③ 验证方式选「HTML 标签验证」，复制 content 值 → ④ 粘到上面，保存设置，回 360 点「验证」。360 搜索份额不高，优先级可以排在百度和必应之后。'),
    );

    return $opts;
}

/** 广告位示例色块 */
function lightning_admin_ad_demo()
{
    return array(
        'ad_head' => array('c' => '#ff6a00', 'bg' => '#fff1e8', 'h' => 90, 'name' => '顶部横幅 · 全站', 'size' => '1200×90'),
        'ad_hero' => array('c' => '#1677ff', 'bg' => '#eaf2ff', 'h' => 90, 'name' => '首页头图下方 · 首页第1页', 'size' => '1168×90'),
        'ad_list' => array('c' => '#00a870', 'bg' => '#e8f7f0', 'h' => 90, 'name' => '列表页插入 · 首页第2页起/栏目页', 'size' => '1168×90'),
        'ad_art_top' => array('c' => '#722ed1', 'bg' => '#f3edff', 'h' => 250, 'name' => '文章顶部 · 文章页', 'size' => '800×250'),
        'ad_art_bottom' => array('c' => '#eb2f96', 'bg' => '#ffeaf5', 'h' => 250, 'name' => '文章底部 · 文章页', 'size' => '800×250'),
        'ad_foot' => array('c' => '#d48806', 'bg' => '#fff8e6', 'h' => 90, 'name' => '页脚上方 · 全站', 'size' => '1200×90'),
    );
}

/** 广告位示例代码（点「一键填充」时写进文本框，替换成真实广告代码即可） */
function lightning_admin_ad_code()
{
    $code = array();
    foreach (lightning_admin_ad_demo() as $k => $d) {
        $code[$k] = '<div class="ad-slot ad-' . substr($k, 3) . '">' . $d['name'] . ' · ' . $d['size'] . '</div>';
    }
    return $code;
}

/** 后台 JS 需要的少量运行时配置（供 window.NP_CFG 一次性输出） */
function lightning_admin_js_cfg(array $view, $cfg, $def)
{
    $zones = array();
    foreach ($view['opts']['lead_zone'] as $k => $v) {
        $zones[] = array('v' => (string) $k, 'label' => (string) $v);
    }
    $cates = array();
    foreach ($view['opts']['cate'] as $k => $v) {
        $cates[] = array('v' => (string) $k, 'label' => (string) $v);
    }
    $sep = trim((string) lightning_v($cfg, $def, 'seo_sep'));

    return array(
        'adDemo' => lightning_admin_ad_code(),
        'leadZones' => $zones,
        'cateOptions' => $cates,
        'siteName' => (string) $GLOBALS['zbp']->name,
        'siteHost' => lightning_site_host(),
        'seoSep' => ' ' . ($sep === '' ? '-' : $sep) . ' ',
    );
}

function lightning_admin_cache_stat()
{
    $hsize = array();
    foreach (array('cover', 'thumb', 'compiled') as $t) {
        $s = lightning_cache_stat(lightning_cache_dir($t));
        $b = (float) $s['size'];
        if ($b >= 1048576) {
            $txt = round($b / 1048576, 1) . ' MB';
        } elseif ($b >= 1024) {
            $txt = round($b / 1024, 1) . ' KB';
        } else {
            $txt = (int) $b . ' B';
        }
        $hsize[$t] = array('n' => (int) $s['n'], 'size' => $txt);
    }
    return $hsize;
}

/** 站点地图当前文件清单 */
function lightning_admin_sitemap_links()
{
    $shards = array();
    foreach (glob(ZBP_PATH . 'sitemap-*.xml') as $f) {
        if (basename($f) !== 'sitemap.xml') {
            $shards[] = $f;
        }
    }
    natsort($shards);

    $entry = null;
    if ($shards) {
        $entry = lightning_site_host() . 'sitemap.xml';
    } elseif (is_file(ZBP_PATH . 'sitemap.xml')) {
        $c = (string) @file_get_contents(ZBP_PATH . 'sitemap.xml');
        if (strpos($c, '<urlset') !== false) {
            $shards = array(ZBP_PATH . 'sitemap.xml');
        }
    }

    $list = array();
    foreach ($shards as $sf) {
        $list[] = lightning_site_host() . basename($sf);
    }

    return array('entry' => $entry, 'list' => $list, 'has' => empty($list) ? 0 : 1);
}

/** 三个信息页的生成状态 */
function lightning_admin_pages()
{
    $out = array();
    foreach (lightning_footer_page_defs() as $name => $alias) {
        $pg = lightning_footer_find_page($alias, $name);
        $out[] = array(
            'name' => $name,
            'exists' => $pg ? 1 : 0,
            'url' => $pg ? (string) $pg->Url : '',
        );
    }
    return $out;
}

/**
 * 把字段定义切成「分组 / 单行 / 进阶折叠」块
 *
 * @param array  $fields  字段定义
 * @param string $sub     子页签 key，空表示基础区
 * @param array  $ctx     取值上下文
 */
function lightning_admin_blocks(array $fields, $sub, array $ctx)
{
    $blocks = array();
    $open = null;
    $adv = isset($ctx['adv']) ? (array) $ctx['adv'] : array();
    $adv_open = false;
    $adv_closed = false;

    foreach ($fields as $k => $f) {
        if (!empty($sub) && (!isset($f['g']) || $f['g'] !== $sub)) {
            continue;
        }
        if (empty($sub) && isset($f['g']) && $f['g'] !== '') {
            continue;
        }
        $t = $f['t'];

        if ($t === 'group_begin') {
            $open = array(
                'kind' => 'group',
                'label' => $f['label'],
                'help' => isset($f['help']) ? $f['help'] : '',
                'tone' => !empty($f['tone']) ? ' np-grp-' . preg_replace('/[^a-z]/', '', (string) $f['tone']) : '',
                'rows' => array(),
            );
            continue;
        }
        if ($t === 'group_end') {
            if ($open !== null) {
                $blocks[] = $open;
                $open = null;
            }
            continue;
        }

        $is_adv = in_array($k, $adv, true);
        if ($is_adv && !$adv_open) {
            $blocks[] = array('kind' => 'adv_open', 'n' => count($adv));
            $adv_open = true;
        }
        if (!$is_adv && $adv_open && !$adv_closed) {
            $blocks[] = array('kind' => 'adv_close');
            $adv_closed = true;
        }

        $row = lightning_admin_row($k, $f, $ctx);
        if ($open !== null) {
            $open['rows'][] = $row;
        } else {
            $blocks[] = array('kind' => 'row', 'row' => $row);
        }
    }

    if ($open !== null) {
        $blocks[] = $open;
    }
    if ($adv_open && !$adv_closed) {
        $blocks[] = array('kind' => 'adv_close');
    }

    return $blocks;
}

/** 单个字段 → 行数据 */
function lightning_admin_row($k, array $f, array $ctx)
{
    $cfg = $ctx['cfg'];
    $def = $ctx['def'];
    $theme_url = $ctx['theme_url'];
    $rows = $ctx['rows'];
    $opts = $ctx['opts'];
    $val = lightning_v($cfg, $def, $k);

    $row = array(
        'key' => $k,
        'type' => $f['t'],
        'name' => 'np_' . $k,
        'label' => $f['label'],
        'help' => isset($f['help']) ? $f['help'] : '',
        'help_show' => (isset($f['help']) && $f['help'] !== '' && $f['t'] !== 'seed') ? 1 : 0,
        'input_type' => $f['t'] === 'number' ? 'number' : 'text',
        'is_num' => $f['t'] === 'number' ? 1 : 0,
        'value' => $val,
    );
    $t = $f['t'];

    if ($t === 'switch') {
        $row['checked'] = $val === '1' ? 1 : 0;
    } elseif ($t === 'select') {
        $list = array();
        foreach ($f['options'] as $ov => $ol) {
            $list[] = array('v' => (string) $ov, 'label' => (string) $ol, 'sel' => ((string) $val === (string) $ov) ? 1 : 0);
        }
        $row['options'] = $list;
    } elseif ($t === 'image') {
        $row['prev'] = $val === '' ? '' : (strpos($val, 'http') === 0 ? $val : $theme_url . ltrim($val, '/'));
    } elseif ($t === 'code') {
        $demo = lightning_admin_ad_demo();
        $row['ad_demo'] = isset($demo[$k]) ? $demo[$k] : null;
    } elseif ($t === 'urls') {
        $cur = preg_split('/\r\n|\r|\n/', (string) $val);
        $list = array();
        for ($i = 0; $i < 2; $i++) {
            $cu = isset($cur[$i]) ? trim($cur[$i]) : '';
            $cp = '';
            if (strpos($cu, '|') !== false) {
                $kv = explode('|', $cu, 2);
                $cu = $kv[0];
                $cp = $kv[1];
            }
            $list[] = array(
                'i' => $i,
                'no' => $i + 1,
                'url' => $cu,
                'img' => $cp,
                'prev' => $cp === '' ? '' : lightning_admin_prev_url($cp, $theme_url),
            );
        }
        $row['rows'] = $list;
    } elseif ($t === 'catrows') {
        $list = array();
        foreach ($rows['cat'] as $r) {
            $list[] = array('id' => (int) $r['id'], 'title' => $r['title']);
        }
        $row['rows'] = $list;
        $o = array();
        foreach ($opts['cate'] as $cid => $clabel) {
            $o[] = array('v' => (string) $cid, 'label' => (string) $clabel);
        }
        $row['cate_options'] = $o;
    } elseif ($t === 'links') {
        $row['rows'] = $rows['foot'];
    } elseif ($t === 'hoturls') {
        $row['rows'] = $rows['hot'];
        $row['count'] = count(array_filter($rows['hot'], 'strlen'));
        $row['max'] = 0;
    } elseif ($t === 'todayrows') {
        $row['rows'] = $rows['today'];
        $row['count'] = count(array_filter($rows['today'], 'strlen'));
        $row['max'] = 9;
    } elseif ($t === 'pickrows') {
        $row['rows'] = $rows['pick'];
        $row['count'] = count(array_filter($rows['pick'], 'strlen'));
        $row['max'] = 8;
    } elseif ($t === 'leadrows') {
        $list = array();
        foreach ($rows['lead'] as $r) {
            $cover_url = '';
            if ($r['cover'] !== '') {
                $cover_url = preg_match('#^(https?:)?//#i', $r['cover']) ? $r['cover'] : $theme_url . ltrim($r['cover'], '/');
            }
            $list[] = array(
                'zone' => $r['zone'],
                'aid' => $r['aid'] > 0 ? $r['aid'] : '',
                'cover' => $r['cover'],
                'cover_url' => $cover_url,
                'title' => $r['title'],
                'url' => $r['url'],
            );
        }
        $row['rows'] = $list;
        $z = array();
        foreach ($opts['lead_zone'] as $zk => $zl) {
            $z[] = array('v' => (string) $zk, 'label' => (string) $zl);
        }
        $row['zone_options'] = $z;
    } elseif ($t === 'logorows') {
        $list = array();
        foreach ($rows['logo'] as $r) {
            $img_url = $r['img'] === '' ? '' : (strpos($r['img'], 'http') === 0 ? $r['img'] : $theme_url . ltrim($r['img'], '/'));
            $list[] = array('img' => $r['img'], 'img_url' => $img_url, 'name' => $r['name'], 'url' => $r['url']);
        }
        $row['rows'] = $list;
    } elseif ($t === 'pages') {
        $row['rows'] = lightning_admin_pages();
    }

    return $row;
}

/**
 * 组装整页数据
 *
 * @param array $ctx tabs / tab_keys / tab_names / version / msg / cfg / def / theme_url
 */
function lightning_admin_view(array $ctx)
{
    global $zbp;

    $tabs = $ctx['tabs'];
    $keys = $ctx['tab_keys'];
    $names = $ctx['tab_names'];
    $theme_url = $ctx['theme_url'];

    $rows = lightning_admin_rows($ctx['cfg']);
    $opts = lightning_admin_opts($zbp, $theme_url);
    foreach ($opts['verify'] as &$v) {
        $v['value'] = lightning_v($ctx['cfg'], $ctx['def'], substr($v['name'], 3));
    }
    unset($v);

    $base = array(
        'cfg' => $ctx['cfg'],
        'def' => $ctx['def'],
        'theme_url' => $theme_url,
        'rows' => $rows,
        'opts' => $opts,
    );

    $special = array('overview' => 1, 'friends' => 1, 'sitemap' => 1);
    $panes = array();

    foreach ($keys as $k) {
        $pane = array(
            'key' => $k,
            'title' => isset($names[$k]) ? $names[$k] : $k,
            'special' => isset($special[$k]) ? $k : '',
            'desc' => '',
            'blocks' => array(),
            'base_blocks' => array(),
            'subs' => array(),
            'slider_rows' => array(),
            'tag_tools' => 0,
            'seo_preview' => 0,
            'cache' => array(),
        );

        if ($pane['special'] !== '') {
            $panes[$k] = $pane;
            continue;
        }

        $tab = $tabs[$k];
        $pane['desc'] = isset($tab['desc']) ? $tab['desc'] : '';
        $pane['blocks'] = lightning_admin_blocks($tab['fields'], '', array_merge($base, array('adv' => isset($tab['adv']) ? $tab['adv'] : array())));

        if (!empty($tab['sub'])) {
            $subs = array();
            $first = '';
            foreach ($tab['sub'] as $sk => $sv) {
                if ($first === '') {
                    $first = $sk;
                }
                $subs[] = array(
                    'key' => $sk,
                    'title' => $sv['title'],
                    'tip' => isset($sv['tip']) ? $sv['tip'] : '',
                    'tip_show' => (!empty($sv['tip']) && $sk !== 'base') ? 1 : 0,
                    'blocks' => lightning_admin_blocks($tab['fields'], $sk, array_merge($base, array('adv' => isset($tab['adv']) ? $tab['adv'] : array()))),
                );
            }
            $pane['subs'] = $subs;
            $pane['base_blocks'] = $pane['blocks'];
            $pane['blocks'] = array();
        }

        // 页签专属附加块
        if ($k === 'hero') {
            $pane['slider_rows'] = array();
            foreach ($rows['slider'] as $i => $r) {
                $img = '';
                if ($r['path'] !== '') {
                    $img = strpos($r['path'], 'http') === 0 ? $r['path'] : $theme_url . ltrim(lightning_webp_swap($r['path']), '/');
                }
                $pane['slider_rows'][] = array(
                    'i' => $i,
                    'path' => $r['path'],
                    'title' => $r['title'],
                    'link' => $r['link'],
                    'prev' => $img,
                );
            }
        }
        if ($k === 'tags') {
            $pane['tag_tools'] = 1;
        }
        if ($k === 'seo') {
            $sep = trim((string) lightning_v($ctx['cfg'], $ctx['def'], 'seo_sep'));
            $pane['seo_preview'] = 1;
            $pane['seo_sep'] = ' ' . ($sep === '' ? '-' : $sep) . ' ';
        }
        if ($k === 'maint') {
            $pane['cache'] = lightning_admin_cache_stat();
        }
        if ($k === 'sitemap') {
            $pane['sitemap'] = 1;
        }

        $panes[$k] = $pane;
    }

    $nav = array();
    $first = $keys[0];
    foreach ($keys as $k) {
        $nav[] = array(
            'key' => $k,
            'title' => isset($names[$k]) ? $names[$k] : $k,
            'cls' => $k === $first ? 'current default-tab' : '',
        );
    }

    return array(
        'version' => $ctx['version'],
        'msg' => $ctx['msg'],
        'csrf' => $zbp->GetCSRFToken(),
        'nav' => $nav,
        'panes' => $panes,
        'first' => $first,
        'opts' => $opts,
        'friend' => array(
            'title' => lightning_v($ctx['cfg'], $ctx['def'], 'friend_title'),
            'scope' => lightning_v($ctx['cfg'], $ctx['def'], 'friend_scope'),
            'icon' => lightning_v($ctx['cfg'], $ctx['def'], 'friend_icon') === '1' ? 1 : 0,
            'icon_api' => lightning_v($ctx['cfg'], $ctx['def'], 'friend_icon_api'),
            'fb' => lightning_v($ctx['cfg'], $ctx['def'], 'friend_icon_fb'),
            'rows' => $rows['friend'],
        ),
        'sitemap_links' => lightning_admin_sitemap_links(),
        'sm_span' => lightning_v($ctx['cfg'], $ctx['def'], 'sm_span'),
        'site_host' => trim((string) lightning_v($ctx['cfg'], $ctx['def'], 'site_host')) === '0' ? '' : trim((string) lightning_v($ctx['cfg'], $ctx['def'], 'site_host')),
        'baidu_token' => lightning_v($ctx['cfg'], $ctx['def'], 'baidu_token'),
        'cache' => lightning_admin_cache_stat(),
    );
}

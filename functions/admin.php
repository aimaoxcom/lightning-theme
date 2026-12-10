<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · admin
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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

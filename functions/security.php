<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · security
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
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

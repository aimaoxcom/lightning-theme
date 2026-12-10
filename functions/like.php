<?php

/**
 * Lightning 主题：文末点赞计数接口（2.2.6 从根目录移入 functions/，满足拆分要求）
 *
 * POST 参数：
 *   id   文章 ID
 *   act  like（点赞，默认）| cancel（取消）
 *
 * 返回：{"code":0,"n":12,"on":true}
 *   code 0 成功 / 1 参数错误 / 2 文章不存在 / 3 非文章类型
 *
 * 计数存放在文章自定义字段：likes（整数）、like_ips（近 24 小时记录，防刷）
 */

require dirname(__DIR__, 4) . '/zb_system/function/c_system_base.php';

$zbp->Load();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (!function_exists('lightning_like_out')) {
    /**
     * 输出 JSON 并结束。
     *
     * @param int    $code 状态码
     * @param int    $n    当前点赞数
     * @param bool   $on   当前是否已计入
     * @param string $msg  说明
     */
    function lightning_like_out($code, $n, $on, $msg = '')
    {
        echo json_encode(array(
            'code' => (int) $code,
            'n'    => (int) $n,
            'on'   => (bool) $on,
            'msg'  => (string) $msg,
        ));
        exit;
    }
}

$np_id  = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$np_act = isset($_POST['act']) ? (string) $_POST['act'] : 'like';

if ($np_id <= 0) {
    lightning_like_out(1, 0, false, 'bad id');
}

$np_art = $zbp->GetPostByID($np_id);
if (!is_object($np_art) || (int) $np_art->ID === 0) {
    lightning_like_out(2, 0, false, 'not found');
}
if ((string) $np_art->Type === 'page') {
    lightning_like_out(3, 0, false, 'not post');
}

$np_now   = time();
$np_likes = (int) $np_art->Metas->likes;
if ($np_likes < 0) {
    $np_likes = 0;
}

/* 近 24 小时 IP 记录，用于防重复计数 */
$np_ttl = 86400;
$np_ips = array();
$np_raw = (string) $np_art->Metas->like_ips;
if ($np_raw !== '') {
    $np_tmp = json_decode($np_raw, true);
    if (is_array($np_tmp)) {
        $np_ips = $np_tmp;
    }
}
foreach ($np_ips as $np_k => $np_ts) {
    if (!is_numeric($np_ts) || ($np_now - (int) $np_ts) > $np_ttl) {
        unset($np_ips[$np_k]);
    }
}

$np_ip   = function_exists('GetGuestIP') ? GetGuestIP() : (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');
$np_salt = isset($zbp->Guid) && $zbp->Guid !== '' ? $zbp->Guid : 'lightning';
$np_hash = substr(md5($np_ip . '|' . $np_salt), 0, 16);
$np_had  = isset($np_ips[$np_hash]);

if ($np_act === 'cancel') {
    if ($np_had) {
        unset($np_ips[$np_hash]);
        if ($np_likes > 0) {
            $np_likes--;
        }
        $np_art->Metas->likes    = $np_likes;
        $np_art->Metas->like_ips = json_encode($np_ips);
        $np_art->Save();
    }
    lightning_like_out(0, $np_likes, false);
}

if (!$np_had) {
    $np_likes++;
    $np_ips[$np_hash] = $np_now;
    if (count($np_ips) > 200) {
        $np_ips = array_slice($np_ips, -200, 200, true);
    }
    $np_art->Metas->likes    = $np_likes;
    $np_art->Metas->like_ips = json_encode($np_ips);
    $np_art->Save();
}

lightning_like_out(0, $np_likes, true);

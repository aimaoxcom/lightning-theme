<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning 函数入口：只负责按顺序引入 functions/*.php
 * 同时定义主题根目录常量，供 functions/ 下各文件定位主题内资源（拆分后 __FILE__ 不再指向根目录）
 */
if (!defined('LIGHTNING_PATH')) {
    define('LIGHTNING_PATH', dirname(__FILE__) . '/');
}
require_once LIGHTNING_PATH . 'functions/common.php';
require_once dirname(__FILE__) . '/functions/article.php';
require_once dirname(__FILE__) . '/functions/home.php';
require_once dirname(__FILE__) . '/functions/foot.php';
require_once dirname(__FILE__) . '/functions/seo.php';
require_once dirname(__FILE__) . '/functions/tags.php';
require_once dirname(__FILE__) . '/functions/guestbook.php';
require_once dirname(__FILE__) . '/functions/security.php';
require_once dirname(__FILE__) . '/functions/admin.php';
require_once dirname(__FILE__) . '/functions/template.php';

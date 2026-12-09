<?php
/**
 * Lightning 函数入口：只负责按顺序引入 functions/*.php
 */
require_once dirname(__FILE__) . '/functions/common.php';
require_once dirname(__FILE__) . '/functions/article.php';
require_once dirname(__FILE__) . '/functions/home.php';
require_once dirname(__FILE__) . '/functions/foot.php';
require_once dirname(__FILE__) . '/functions/seo.php';
require_once dirname(__FILE__) . '/functions/tags.php';
require_once dirname(__FILE__) . '/functions/guestbook.php';
require_once dirname(__FILE__) . '/functions/security.php';
require_once dirname(__FILE__) . '/functions/admin.php';
require_once dirname(__FILE__) . '/functions/template.php';

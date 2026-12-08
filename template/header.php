{* Template Name:公共头部 *}
<meta charset="utf-8" />
<meta http-equiv="X-UA-Compatible" content="ie=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<meta name="generator" content="{$zblogphp}" />
<meta name="renderer" content="webkit" />
<meta name="theme-color" content="#ff6a00" />
<meta name="robots" content="{php}$np_robots_out = (string) $np_seo_robots; if ($type == 'search' && (string) lightning_get('seo_search_noindex') === '1') { $np_robots_out = 'noindex,follow'; } if ($type == 'tag' && isset($tag) && isset($tag->Count) && (int) $tag->Count < 2) { $np_robots_out = 'noindex,follow'; } echo htmlspecialchars($np_robots_out, ENT_QUOTES, 'UTF-8');{/php}" />
{if $np_favicon}{php}$np_fav_url = strpos($np_favicon, 'http') === 0 ? $np_favicon : $zbp->host . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($np_favicon, '/');{/php}<link rel="icon" href="{$np_fav_url}" />{/if}
{if $np_verify_baidu}<meta name="baidu-site-verification" content="{$np_verify_baidu}" />{/if}
{if $np_verify_google}<meta name="google-site-verification" content="{$np_verify_google}" />{/if}
{if $np_verify_bing}<meta name="msvalidate.01" content="{$np_verify_bing}" />{/if}
{if $np_verify_sogou}<meta name="sogou_site_verification" content="{$np_verify_sogou}" />{/if}
{if $np_verify_360}<meta name="360-site-verification" content="{$np_verify_360}" />{/if}
{php}
// 先解一次实体再转义：Z-Blog 的搜索页等 $title 自带 &nbsp;/&quot;，直接转义会变成 &amp;nbsp;
$np_raw_title = html_entity_decode((string) $title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
$np_raw_title = str_replace("\xC2\xA0", ' ', $np_raw_title);
$np_seo_clean_title = preg_replace('/\s*第\s*[0-9]+\s*页/u', '', $np_raw_title);
// 分隔符容错：去掉首尾空白后统一两侧各补一个空格，避免「标题-站点」贴在一起
$np_sep = trim((string) $np_seo_sep);
if ($np_sep === '') {
    $np_sep = '-';
}
$np_sep = ' ' . $np_sep . ' ';
$np_title_o = '';
$np_seo_map = array('site' => $name, 'sep' => $np_sep);
// 搜索词：Z-Blog 用 q，个别模板用 search
$np_q = '';
if (isset($_GET['q'])) {
    $np_q = trim(strip_tags((string) $_GET['q']));
}
if ($np_q === '' && isset($_GET['search'])) {
    $np_q = trim(strip_tags((string) $_GET['search']));
}
$np_seo_map['q'] = $np_q;
// 作者名 / 日期文本：不同 Z-Blog 版本变量名不一致，防御式取
$np_author_name = '';
if (isset($author) && is_object($author) && isset($author->Name)) {
    $np_author_name = trim((string) $author->Name);
}
if ($np_author_name === '' && isset($user) && is_object($user) && isset($user->Name)) {
    $np_author_name = trim((string) $user->Name);
}
$np_date_txt = '';
if (isset($datetime) && !is_object($datetime)) {
    $np_date_txt = trim((string) $datetime);
}
// 日期页变量名在不同版本不一致，取不到就用页面标题兜底
if ($type == 'date' && $np_date_txt === '' && $np_seo_clean_title !== $name) {
    $np_date_txt = $np_seo_clean_title;
}
$np_seo_map['author'] = $np_author_name;
$np_seo_map['date'] = $np_date_txt;
// 当前页条数，供 {count} 使用
$np_count = 0;
if ($type == 'category' && is_object($category) && isset($category->AllCount)) {
    $np_count = (int) $category->AllCount;
} elseif ($type == 'tag' && is_object($tag) && isset($tag->Count)) {
    $np_count = (int) $tag->Count;
}
$np_seo_map['count'] = (string) $np_count;
if ($type == 'category' && is_object($category)) {
    $np_seo_map['cate'] = $category->Name;
    $np_title_o = lightning_seo_tpl(lightning_get('seo_cat_title'), $np_seo_map);
} elseif (($type == 'article' || $type == 'page') && is_object($article)) {
    $np_seo_map['title'] = $article->Title;
    $np_seo_map['cate'] = lightning_cat_name($article);
    $np_title_o = lightning_seo_tpl(lightning_get('seo_art_title'), $np_seo_map);
} elseif ($type == 'tag' && is_object($tag)) {
    $np_seo_map['tag'] = $tag->Name;
    $np_title_o = lightning_seo_tpl(lightning_get('seo_tag_title'), $np_seo_map);
} elseif ($type == 'search') {
    $np_title_o = lightning_seo_tpl(lightning_get('seo_search_title'), $np_seo_map);
} elseif ($type == 'author' && $np_author_name !== '') {
    $np_title_o = lightning_seo_tpl(lightning_get('seo_author_title'), $np_seo_map);
} elseif ($type == 'date' && $np_date_txt !== '') {
    $np_title_o = lightning_seo_tpl(lightning_get('seo_date_title'), $np_seo_map);
}
// 分页后缀：可自定义模板，含 {n}
if ($np_title_o !== '' && !empty($page) && $page != '1') {
    $np_pager = lightning_seo_tpl(lightning_get('seo_pager_title'), array('n' => $page, 'site' => $name, 'sep' => $np_sep));
    if ($np_pager === '') {
        $np_pager = '第' . $page . '页';
    }
    $np_title_o .= ' ' . $np_pager;
}
// 非文章页描述统一截断长度
$np_desc_len = (int) lightning_get('seo_desc_len');
if ($np_desc_len <= 0) {
    $np_desc_len = 160;
}
// 分页描述后缀（留空则不追加）
$np_pager_desc_t = '';
if (!empty($page) && $page != '1') {
    $np_pager_desc_t = lightning_seo_tpl(lightning_get('seo_pager_desc'), array('n' => $page, 'site' => $name));
}
// 标签页 / 搜索页 / 作者页 / 日期页描述
$np_tag_desc_e = '';
$np_search_desc_e = '';
$np_author_desc_e = '';
$np_date_desc_e = '';
if ($type == 'tag' && is_object($tag)) {
    $np_tag_desc = lightning_seo_tpl(lightning_get('seo_tag_desc'), $np_seo_map);
    if ($np_tag_desc === '') {
        $np_tag_desc = $tag->Name . '标签下的最新内容与更新。';
    }
    $np_tag_desc_e = htmlspecialchars(mb_substr($np_tag_desc . $np_pager_desc_t, 0, $np_desc_len, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}
if ($type == 'search') {
    $np_search_desc = lightning_seo_tpl(lightning_get('seo_search_desc'), $np_seo_map);
    if ($np_search_desc === '') {
        $np_search_desc = $np_q !== '' ? '关于「' . $np_q . '」的搜索结果。' : '站内搜索结果。';
    }
    $np_search_desc_e = htmlspecialchars(mb_substr($np_search_desc . $np_pager_desc_t, 0, $np_desc_len, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}
if ($type == 'author' && $np_author_name !== '') {
    $np_author_desc = lightning_seo_tpl(lightning_get('seo_author_desc'), $np_seo_map);
    if ($np_author_desc === '') {
        $np_author_desc = $np_author_name . '发布的全部内容。';
    }
    $np_author_desc_e = htmlspecialchars(mb_substr($np_author_desc . $np_pager_desc_t, 0, $np_desc_len, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}
if ($type == 'date' && $np_date_txt !== '') {
    $np_date_desc = lightning_seo_tpl(lightning_get('seo_date_desc'), $np_seo_map);
    if ($np_date_desc === '') {
        $np_date_desc = $np_date_txt . '归档的内容列表。';
    }
    $np_date_desc_e = htmlspecialchars(mb_substr($np_date_desc . $np_pager_desc_t, 0, $np_desc_len, 'UTF-8'), ENT_QUOTES, 'UTF-8');
}
{/php}
<title>{if $np_title_o}{php}echo htmlspecialchars($np_title_o, ENT_QUOTES, 'UTF-8');{/php}{else}{if $type=='index'&&$page!='1'}最新更新{$np_sep}{$name}{else}{if $type=='index'&&$page=='1'&&$np_seo_home_title}{$np_seo_home_title}{else}{if $np_seo_clean_title&&$np_seo_clean_title!=$name}{php}echo htmlspecialchars($np_seo_clean_title, ENT_QUOTES, 'UTF-8');{/php}{$np_sep}{$name}{else}{$name}{if $subname}{$np_sep}{$subname}{/if}{/if}{/if}{/if}{/if}</title>
{php}
$np_kw = $np_seo_home_keys;
if ($type == 'category' && is_object($category)) {
    $np_kw = lightning_seo_tpl(lightning_get('seo_cat_keys'), array('cate' => $category->Name, 'site' => $name));
    if ($np_kw === '') {
        $np_kw = $category->Name . ',' . $category->Name . '最新内容';
    }
} elseif ($type == 'tag' && is_object($tag)) {
    $np_kw = lightning_seo_tpl(lightning_get('seo_tag_keys'), array('tag' => $tag->Name, 'site' => $name));
    if ($np_kw === '') {
        $np_kw = $tag->Name . ',' . $tag->Name . '相关内容';
    }
} elseif ($type == 'search') {
    $np_kw = lightning_seo_tpl(lightning_get('seo_search_keys'), $np_seo_map);
    if ($np_kw === '') {
        $np_kw = $np_q;
    }
} elseif ($type == 'author' && $np_author_name !== '') {
    $np_kw = lightning_seo_tpl(lightning_get('seo_author_keys'), $np_seo_map);
    if ($np_kw === '') {
        $np_kw = $np_author_name;
    }
} elseif ($type == 'date' && $np_date_txt !== '') {
    $np_kw = lightning_seo_tpl(lightning_get('seo_date_keys'), $np_seo_map);
    if ($np_kw === '') {
        $np_kw = $np_date_txt;
    }
} elseif ($type == 'tags') {
    $np_kw = $np_tags_title . ',标签云,全站标签,' . $name;
} elseif (($type == 'article' || $type == 'page') && is_object($article)) {
    $np_kw_list = array();
    foreach ($article->Tags as $np_t) {
        if (trim((string) $np_t->Name) !== '') { $np_kw_list[] = trim($np_t->Name); }
    }
    if (isset($article->Category) && is_object($article->Category)) { $np_kw_list[] = $article->Category->Name; }
    $np_kw_list[] = trim((string) $article->Title);
    $np_kw_list = array_values(array_unique($np_kw_list));
    $np_kw = mb_substr(implode(',', $np_kw_list), 0, 180, 'UTF-8');
    $np_kw_tags = implode(',', array_slice($np_kw_list, 0, max(0, count($np_kw_list) - 2)));
    $np_kw_tpl = lightning_seo_tpl(lightning_get('seo_art_keys'), array(
        'tags' => $np_kw_tags,
        'cate' => lightning_cat_name($article),
        'title' => $article->Title,
        'site' => $name,
    ));
    if ($np_kw_tpl !== '') {
        $np_kw = mb_substr($np_kw_tpl, 0, 180, 'UTF-8');
    }
}
$np_kw = lightning_kw_final($np_kw);
{/php}
{if $np_kw}<meta name="keywords" content="{php}echo htmlspecialchars($np_kw, ENT_QUOTES, 'UTF-8');{/php}" />{/if}
{if $type=='index'&&$page=='1'}
<meta name="description" content="{if $np_seo_home_desc}{$np_seo_home_desc}{else}{$subname}{/if}" />
{php}$np_home_img = $np_logo_img !== '' ? (strpos($np_logo_img, 'http') === 0 ? $np_logo_img : $zbp->host . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($np_logo_img, '/')) : $zbp->host . 'zb_users/theme/' . $zbp->theme . '/img/fallback-1.webp';{/php}
{if $np_seo_og}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:title" content="{if $np_seo_home_title}{$np_seo_home_title}{else}{$name}{/if}" />
<meta property="og:url" content="{$host}" />
<meta property="og:description" content="{if $np_seo_home_desc}{$np_seo_home_desc}{else}{$subname}{/if}" />
<meta property="og:image" content="{$np_home_img}" />
{/if}
{if $np_seo_twitter}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:image" content="{$np_home_img}" />
{/if}
{if $np_seo_canonical}<link rel="canonical" href="{$host}" />{/if}
{/if}
{if $type=='article'||$type=='page'}
{php}
$np_art_desc = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $article->Intro)));
$np_len = (int) lightning_get('seo_art_desc_len');
if ($np_len <= 0) {
    $np_len = 120;
}
$np_mode = (string) lightning_get('seo_art_desc_mode');
if ($np_mode === '') {
    $np_mode = 'auto';
}
$np_txt = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $article->Content)));
if ($np_mode === 'content') {
    $np_art_desc = mb_substr($np_txt, 0, $np_len, 'UTF-8');
} elseif ($np_mode === 'intro') {
    if ($np_art_desc === '') {
        $np_art_desc = mb_substr($np_txt, 0, $np_len, 'UTF-8');
    }
} else {
    if ($np_art_desc === '' || mb_strlen($np_art_desc, 'UTF-8') < 10) {
        $np_art_desc = mb_substr($np_txt, 0, $np_len, 'UTF-8');
    }
}
$np_art_desc_e = htmlspecialchars($np_art_desc, ENT_QUOTES, 'UTF-8');
$np_art_img = lightning_cover_img($article);
{/php}
<meta name="description" content="{$np_art_desc_e}" />
{if $np_seo_og}
<meta property="og:type" content="article" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:title" content="{$article.Title}" />
<meta property="og:url" content="{$article.Url}" />
<meta property="og:description" content="{$np_art_desc_e}" />
{if $np_art_img}<meta property="og:image" content="{$np_art_img}" />{/if}
{/if}
{if $np_seo_twitter && $np_art_img}<meta name="twitter:card" content="summary_large_image" /><meta name="twitter:image" content="{$np_art_img}" />{/if}
{if $np_seo_canonical}<link rel="canonical" href="{$article.Url}" />{/if}
{/if}
{if $type=='category'}
{php}
$np_cat_desc = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $category->Intro)));
if ($np_cat_desc === '') {
    $np_cat_desc = $category->Name . '栏目的最新内容与更新。';
}
$np_cat_desc_t = lightning_seo_tpl(lightning_get('seo_cat_desc'), array('cate' => $category->Name, 'site' => $name, 'count' => (string) $np_count));
if ($np_cat_desc_t !== '') {
    $np_cat_desc = $np_cat_desc_t;
}
$np_cat_desc_e = htmlspecialchars(mb_substr($np_cat_desc . $np_pager_desc_t, 0, $np_desc_len, 'UTF-8'), ENT_QUOTES, 'UTF-8');
$np_cat_img = $np_logo_img !== '' ? (strpos($np_logo_img, 'http') === 0 ? $np_logo_img : $zbp->host . 'zb_users/theme/' . $zbp->theme . '/' . ltrim($np_logo_img, '/')) : $zbp->host . 'zb_users/theme/' . $zbp->theme . '/img/fallback-1.webp';
{/php}
<meta name="description" content="{$np_cat_desc_e}" />
{if $np_seo_og}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:title" content="{$category.Name}" />
<meta property="og:url" content="{$category.Url}" />
<meta property="og:description" content="{$np_cat_desc_e}" />
<meta property="og:image" content="{$np_cat_img}" />
{/if}
{if $np_seo_twitter}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:image" content="{$np_cat_img}" />
{/if}
{if $np_seo_canonical}<link rel="canonical" href="{$category.Url}" />{/if}
{/if}
{if $type=='tag'}
{if $np_tag_desc_e}<meta name="description" content="{$np_tag_desc_e}" />
{/if}
{if $np_seo_og && $np_tag_desc_e}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:title" content="{$tag.Name}" />
<meta property="og:url" content="{$tag.Url}" />
<meta property="og:description" content="{$np_tag_desc_e}" />
{/if}
{if $np_seo_canonical}<link rel="canonical" href="{$tag.Url}" />{/if}
{/if}
{if $type=='search'}
{if $np_search_desc_e}<meta name="description" content="{$np_search_desc_e}" />
{/if}
{if $np_seo_og && $np_search_desc_e}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:description" content="{$np_search_desc_e}" />
{/if}
{/if}
{if ($type=='author' && $np_author_name) || ($type=='date' && $np_date_txt)}
{if $np_author_desc_e}<meta name="description" content="{$np_author_desc_e}" />
{/if}
{if $np_date_desc_e}<meta name="description" content="{$np_date_desc_e}" />
{/if}
{if $np_seo_og}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
{if $np_author_desc_e}<meta property="og:description" content="{$np_author_desc_e}" />{/if}
{if $np_date_desc_e}<meta property="og:description" content="{$np_date_desc_e}" />{/if}
{/if}
{/if}
{if $type=='tags'}
<meta name="description" content="{$np_tags_desc}" />
{if $np_seo_og}
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{$name}" />
<meta property="og:title" content="{$np_tags_title}" />
<meta property="og:url" content="{$np_tags_canonical}" />
<meta property="og:description" content="{$np_tags_desc}" />
{/if}
{if $np_seo_canonical}<link rel="canonical" href="{$np_tags_canonical}" />{/if}
{/if}
{if $np_seo_jsonld}
<script type="application/ld+json">{php}
$np_ld = array();
if (isset($type) && $type == 'article') {
    $np_ld['@type'] = 'NewsArticle';
    $np_ld['headline'] = $article->Title;
    $np_ld['datePublished'] = date('c', (int) $article->PostTime);
    $np_ld['dateModified'] = date('c', (int) $article->PostTime);
    $np_ld['mainEntityOfPage'] = $article->Url;
    $np_ld['author'] = array('@type' => 'Person', 'name' => $article->Author->Name);
    $np_ld['publisher'] = array('@type' => 'Organization', 'name' => $zbp->name);
    $np_ld['description'] = $np_art_desc;
} elseif (isset($type) && $type == 'page') {
    $np_alias = strtolower(trim((string) $article->Alias));
    if ($np_alias === 'about') {
        $np_ld['@type'] = 'AboutPage';
    } elseif ($np_alias === 'contact') {
        $np_ld['@type'] = 'ContactPage';
    } else {
        $np_ld['@type'] = 'WebPage';
    }
    $np_ld['name'] = $article->Title;
    $np_ld['url'] = $article->Url;
    $np_ld['mainEntityOfPage'] = $article->Url;
    if ($np_art_desc !== '') {
        $np_ld['description'] = $np_art_desc;
    }
    $np_ld['isPartOf'] = array('@type' => 'WebSite', 'name' => $zbp->name, 'url' => $zbp->host);
} elseif (isset($type) && $type == 'tags') {
    $np_ld['@type'] = 'CollectionPage';
    $np_ld['name'] = $np_tags_title;
    $np_ld['url'] = $np_tags_canonical;
    $np_ld['description'] = $np_tags_desc;
    $np_ld['isPartOf'] = array('@type' => 'WebSite', 'name' => $zbp->name, 'url' => $zbp->host);
} else {
    $np_ld['@type'] = 'WebSite';
    $np_ld['name'] = $zbp->name;
    $np_ld['url'] = $zbp->host;
}
if (isset($article) && $article) {
    $np_cover = lightning_cover_img($article);
    if ($np_cover !== '') {
        $np_ld['image'] = $np_cover;
    }
}

$np_graph = array($np_ld);

// 面包屑：首页 → 分类 → 文章，输出 BreadcrumbList
$np_crumbs = array();
$np_crumbs[] = array('@type' => 'ListItem', 'position' => 1, 'name' => '首页', 'item' => $zbp->host);
if (isset($type) && $type == 'article' && isset($article) && is_object($article) && is_object($article->Category)) {
    $np_cat = $article->Category;
    $np_cat_id = (int) $np_cat->ID;
    $np_cat_name = trim((string) $np_cat->Name);
    $np_cat_url = (string) $np_cat->Url;
    if ($np_cat_id > 0 && ($np_cat_name === '' || $np_cat_url === '')) {
        $np_cat_full = $zbp->GetCategoryByID($np_cat_id);
        if (is_object($np_cat_full)) {
            $np_cat_name = trim((string) $np_cat_full->Name);
            $np_cat_url = (string) $np_cat_full->Url;
        }
    }
    if ($np_cat_id > 0 && $np_cat_name !== '') {
        $np_parent = null;
        if ((int) $np_cat->ParentID > 0) {
            $np_parent = $zbp->GetCategoryByID((int) $np_cat->ParentID);
        }
        if (is_object($np_parent) && (int) $np_parent->ID > 0) {
            $np_crumbs[] = array('@type' => 'ListItem', 'name' => $np_parent->Name, 'item' => $np_parent->Url);
        }
        $np_crumbs[] = array('@type' => 'ListItem', 'name' => $np_cat_name, 'item' => $np_cat_url);
    }
}
if (isset($type) && $type == 'category' && is_object($category)) {
    if ((int) $category->ParentID > 0) {
        $np_cat_parent = $zbp->GetCategoryByID((int) $category->ParentID);
        if (is_object($np_cat_parent) && (int) $np_cat_parent->ID > 0) {
            $np_crumbs[] = array('@type' => 'ListItem', 'name' => $np_cat_parent->Name, 'item' => $np_cat_parent->Url);
        }
    }
    $np_crumbs[] = array('@type' => 'ListItem', 'name' => $category->Name, 'item' => $category->Url);
} elseif (isset($type) && $type == 'tag' && is_object($tag)) {
    $np_crumbs[] = array('@type' => 'ListItem', 'position' => 2, 'name' => $tag->Name, 'item' => $tag->Url);
} elseif (isset($type) && $type == 'tags') {
    $np_crumbs[] = array('@type' => 'ListItem', 'position' => 2, 'name' => $np_tags_title, 'item' => $np_tags_canonical);
} elseif (isset($type) && ($type == 'article' || $type == 'page') && is_object($article)) {
    $np_crumbs[] = array('@type' => 'ListItem', 'position' => count($np_crumbs) + 1, 'name' => $article->Title, 'item' => $article->Url);
}
if (count($np_crumbs) > 1 && (string) lightning_get('seo_breadcrumb') === '1') {
    $np_i = 0;
    foreach ($np_crumbs as &$np_c) {
        $np_i++;
        $np_c['position'] = $np_i;
    }
    unset($np_c);
    $np_graph[] = array('@type' => 'BreadcrumbList', 'itemListElement' => $np_crumbs);
}

echo json_encode(array('@context' => 'https://schema.org', '@graph' => $np_graph), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
{/php}</script>
{/if}
<script>(function(){try{var d=("{$np_dark_default}"==="1");var s=localStorage.getItem("np-theme");var dark=s?s==="dark":d;if(dark){document.documentElement.classList.add("np-dark");}}catch(e){}})();</script>
{php}
/* 1.4.38 样式文件兜底：配置的样式名若没有对应 css，自动退回实际存在的文件 */
$np_css = (isset($style) && $style !== '') ? $style : 'style';
$np_css_dir = $zbp->usersdir . 'theme/' . $theme . '/style/';
if (!is_file($np_css_dir . $np_css . '.css')) {
    if (is_file($np_css_dir . 'style.css')) {
        $np_css = 'style';
    } elseif (is_file($np_css_dir . 'default.css')) {
        $np_css = 'default';
    }
}
/* 静态资源版本号跟随文件改动时间，改完无需手动改版本号也能刷掉浏览器缓存 */
$np_asset_css = @filemtime($np_css_dir . $np_css . '.css');
$np_asset_js = @filemtime($zbp->usersdir . 'theme/' . $theme . '/script/main.js');
if (!$np_asset_css) {
    $np_asset_css = isset($themeinfo['modified']) ? $themeinfo['modified'] : '1';
}
if (!$np_asset_js) {
    $np_asset_js = isset($themeinfo['modified']) ? $themeinfo['modified'] : '1';
}
{/php}
<link rel="stylesheet" href="{$host}zb_users/theme/{$theme}/style/{$np_css}.css?{$np_asset_css}" />
{php}
$np_sep_style = (string) lightning_get('sep_style');
$np_sep_gap = (int) lightning_get('sep_gap');
if ($np_sep_gap <= 0) {
    $np_sep_gap = 48;
}
$np_sep_pad = (int) round($np_sep_gap * 0.62);
$np_sep_border = 'border-top:2px dashed var(--line);';
if ($np_sep_style === 'none') {
    $np_sep_border = 'border-top:0;';
} elseif ($np_sep_style === 'line') {
    $np_sep_border = 'border-top:1px solid var(--line);';
}
$np_sep_css = <<<'NPSEP'
<style>.np-sec+.np-sec{margin-top:%dpx;padding-top:%dpx;%s}@media (max-width:760px){.np-sec+.np-sec{margin-top:%dpx;padding-top:%dpx}}</style>
NPSEP;
echo sprintf(
    $np_sep_css,
    $np_sep_gap,
    $np_sep_pad,
    $np_sep_border,
    (int) round($np_sep_gap * 0.72),
    (int) round($np_sep_pad * 0.72)
);
{/php}
<script src="{$host}zb_system/script/jquery-latest.min.js?v={$version}"></script>
<script src="{$host}zb_system/script/zblogphp.js?v={$version}"></script>
<script src="{$host}zb_system/script/c_html_js_add.php?{if isset($html_js_hash)}hash={$html_js_hash}&{/if}v={$version}"></script>
<script src="{$host}zb_users/theme/{$theme}/script/main.js?v={$np_asset_js}"></script>
{$header}
